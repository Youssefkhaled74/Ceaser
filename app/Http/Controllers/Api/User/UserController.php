<?php

namespace App\Http\Controllers\Api\User;

use Carbon\Carbon;
use App\Models\User;
use Ichtrojan\Otp\Otp;
use App\Models\Voucher;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Services\API\UserService;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Artisan;
use App\Http\Resources\API\UserResource;
use App\Mail\VerificationEmailUpdateMail;
use Illuminate\Support\Facades\Validator;
use App\Notifications\ResetPasswordNotification;
use App\Notifications\VerificationEmailNotification;
use App\Services\VodafoneSmsService;
use Illuminate\Support\Facades\Http;

class UserController extends Controller
{
    use ApiResponse;

    protected $userService;

    // Inject UserService to handle the business logic
    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    // Register new user
	public function register(Request $request, \App\Services\OtpSenderService $otpSender)
	{
		$validator = Validator::make($request->all(), [
			'name' => 'required|string|max:255',
			'phone' => 'required|string|max:15|unique:users,phone|min:8',
			'email' => 'required|email|max:255|unique:users,email',
			'password' => 'required|string|min:8|confirmed',
			'profile_picture' => 'nullable|file|max:2048',
			'otp_type' => 'nullable|in:sms,whatsapp',
		]);

		if ($validator->fails()) {
			return $this->errorResponse(422, __('words.bad_request'), $validator->errors());
		}

		$validatedData = $validator->validated();

		

		$user = $this->userService->registerUser($validatedData);

		// Generate OTP
		$otp = (new Otp)->generate($user->phone, 'numeric', 4, 10);
		Artisan::call('otp:clean');

		$otpType ='whatsapp';
		$otpSender->sendOtp($user, $otp->token, 'whatsapp');

		return $this->successResponse(200, __('words.check_your_phone'), UserResource::make($user));
	}




    // Login user and return JWT token
    public function login(Request $request)
    {
        // Validate login data
        $validator = Validator::make($request->all(), [
            'phone' => 'required|string',
            'password' => 'required|string|min:6',
        ]);
        // Return error if validation fails
        if ($validator->fails()) {
            return $this->errorResponse(422, __('words.bad_request'), $validator->errors());
        }
        // Get user based on phone number
        $user = User::where('phone', $request->phone)->first();
        if (!$user) {
            return $this->errorResponse(404, __('words.user_not_found'));
        }
        if (!Hash::check($request->password, $user->password)) {
            return $this->errorResponse(401, __('words.invalid_credentials'));
        }
        // Check if the phone is verified
        if ($user->phone_verified_at == null) {
            try {
                (new Otp)->generate($user->phone, 'numeric', 4, 10);
                Artisan::call('otp:clean');
                return $this->errorResponse(200, __('words.check_your_phone'), $user->phone);
            } catch (\Exception $e) {
                return $this->errorResponse(500, __('words.otp_generation_failed'));
            }
        }
        // Generate JWT token for the authenticated user
        $token = JWTAuth::claims(['exp' => Carbon::now()->addYears(69)->timestamp])->fromUser($user);
        $user->token = $token;
        return $this->successResponse(200, __('words.login_successful'), UserResource::make($user));
    }

    public function logout()
    {
        try {
            // Invalidate token
            JWTAuth::invalidate(JWTAuth::parseToken());
            return $this->successResponse(200, __('words.user_logged_out_successfully'));
        } catch (\Tymon\JWTAuth\Exceptions\TokenInvalidException $e) {
            return $this->errorResponse(401, __('words.token_is_already_invalid'));
        } catch (\Tymon\JWTAuth\Exceptions\JWTException $e) {
            return $this->errorResponse(500, __('words.an_error_occurred_while_trying_to_log_out'));
        }
    }



    // Verify OTP sent for phone number or email
    public function otpCheck(Request $request)
    {
        $isEmail = filter_var($request->email_or_phone, FILTER_VALIDATE_EMAIL);

        $validator = Validator::make($request->all(), [
            'email_or_phone' => ['required', $isEmail ? 'email' : 'string', $isEmail ? 'exists:users,email' : 'exists:users,phone'],
            'otp' => 'required|string|min:4',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse(422, __('words.validation.bad_request'), $validator->errors());
        }

        $user = User::where($isEmail ? 'email' : 'phone', $request->email_or_phone)->first();
        $otp = new Otp();
        $vali = $otp->validate($request->email_or_phone, $request->otp);
        // Check if OTP is valid
        if (!$vali->status) {
            return $this->errorResponse(400, __('words.otp.invalid'));
        }
        // Update user's phone verification status
        $user->phone_verified_at = now();
        $user->save();
        Artisan::call('otp:clean');
        $token = JWTAuth::claims(['exp' => Carbon::now()->addYears(69)->timestamp])->fromUser($user);
        $user->token = $token;
        return $this->successResponse(200, __('otp.phone_verified'), UserResource::make($user));
    }

    // Handle forgot password OTP verification
    public function otpForgotPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'required|string',
            'otp' => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse(422, __('words.validation.bad_request'), $validator->errors());
        }

        // Find user by phone number
        $user = User::where('phone', $request->phone)->first();
        if (!$user) {
            return $this->errorResponse(404, __('words.user.not_found'));
        }

        // Validate OTP
        $otp = new Otp();
        $vali = $otp->validate($user->phone, $request->otp);

        if (!$vali->status) {
            return $this->errorResponse(400, __('words.otp.invalid'));
        }
        Artisan::call('otp:clean');
        return $this->successResponse(200, __('words.otp.verified'));
    }

    // Verify phone number with OTP
    public function verifyPhone(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'required|string|exists:users,phone',
            'otp' => 'required|numeric'
        ]);

        if ($validator->fails()) {
            return $this->errorResponse(422, __('words.validation.bad_request'), $validator->errors());
        }

        // Validate OTP for phone number
        $otp = new Otp();
        $vali = $otp->validate($request->phone, $request->otp);

        if (!$vali->status) {
            return $this->errorResponse(400, __('words.otp.invalid'));
        }

        // Update phone verification status
        $user = User::where('phone', $request->phone)->first();
        $user->verifed_phone = now();
        $user->save();
        Artisan::call('otp:clean');
        // Generate JWT token for authenticated user
        $token = JWTAuth::claims(['exp' => Carbon::now()->addYears(69)->timestamp])->fromUser($user);
        return $this->successResponse(200, 'Phone Verified', $token);
    }

    // Reset user password
    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'required|string|exists:users,phone',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse(422, __('words.validation.bad_request'), $validator->errors());
        }

        // Find user by phone number
        $user = User::where('phone', $request->phone)->first();

        if (!$user) {
            return $this->errorResponse(404, __('words.user.not_found'));
        }

        // Update password
        $user->update([
            'password' => Hash::make($request->password)
        ]);

        return $this->successResponse(200, __('words.password.reset_successful'));
    }

    // Send OTP for forgot password
    public function forgotPassword(Request $request,\App\Services\OtpSenderService $otpSender)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'required|string|exists:users,phone',
			'otp_type' => 'nullable|in:sms,whatsapp',  
        ]);
        if ($validator->fails()) {
            return $this->errorResponse(422, __('words.validation.bad_request'), $validator->errors());
        }

        $user = User::where('phone', $request->phone)->first();
        if ($user) {
			$otp = (new Otp)->generate($user->phone, 'numeric', 4, 10);
            Artisan::call('otp:clean');
			$result = $otpSender->sendOtp($user, $otp->token,'whatsapp');
            return $this->successResponse(201, __('words.otp.check_your_phone'));
        }

        return $this->errorResponse(404, __('words.user.not_found'));
    }

	public function resendOtp(Request $request, \App\Services\OtpSenderService $otpSender)
	{
		$validator = Validator::make($request->all(), [
			'phone' => 'required|string|exists:users,phone',
			'otp_type' => 'nullable|in:sms,whatsapp',  
		]);

		if ($validator->fails()) {
			return $this->errorResponse(422, __('words.validation.bad_request'), $validator->errors());
		}
		$user = User::where('phone', $request->phone)->first();
		$otp = (new Otp)->generate($user->phone, 'numeric', 4, 10);
		Artisan::call('otp:clean');
		$result = $otpSender->sendOtp($user, $otp->token, 'whatsapp');
		return $this->successResponse(200, __('words.otp.check_your_phone'), $result);
	}


    public function getUserPoints()
    {
        // Retrieve the user from the 'user' guard
        $user = auth()->guard('user')->user();

        if (!$user) {
            return $this->errorResponse(401, __('words.auth.unauthorized'));
        }

        // Fetch vouchers for the user with status 0
        $vouchers = Voucher::where('status', 0)
            ->where('user_id', $user->id)
            ->get();
        return $this->successResponse(200, __('words.user.data_retrieved_successfully'), [
            'points' => $user->point,
            'vouchers' => $vouchers,
        ]);
    }

    public function changeEmail(Request $request)
	{
		$validator = Validator::make($request->all(), [
			'email' => 'required|email|unique:users,email',
		]);

		if ($validator->fails()) {
			return $this->errorResponse(422, __('words.bad_request'), $validator->errors());
		}

		$newEmail = $request->email;

		$otpService = new Otp();
		$otp = $otpService->generate($newEmail, 'numeric', 4, 60);

		$emailPayload = [
			"to" => $newEmail,
			"subject" => "Verify Your New Email",
			"body" => "<p>Use the code below to verify your new email address:</p><br><strong>Code: {$otp->token}</strong>",
			"from_name" => "Ceaser"
		];

		try {
			$response = Http::post('https://mailapi.evyx.net/api/send-email', $emailPayload);

			if ($response->successful()) {
				return $this->successResponse(201, __('words.check_your_email'));
			} else {
				Log::error('Email API failed: ' . $response->body());
				return response()->json(['message' => 'Failed to send email. Try again later.'], 500);
			}
		} catch (\Exception $e) {
			Log::error('Exception while sending email: ' . $e->getMessage());
			return response()->json(['message' => 'Failed to send email. Try again later.'], 500);
		}
	}


    public function verifyChangeEmail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'otp' => 'required|string',
            'email' => 'required|email'
        ]);
        if ($validator->fails()) {
            return $this->errorResponse(422, __('words.validation.bad_request'), $validator->errors());
        }
        $user = User::where('email', Auth::user()->email)->first();
        $otp = new Otp();
        $vali = $otp->validate($request->email, $request->otp);
        if (! $vali->status) {
            return $this->errorResponse(400, __('words.otp.invalid'));
        }
        Artisan::call('otp:clean');
        $user->email = $request->email;
        $user->verifed_email = now();
        $user->save();

        return $this->successResponse(200, __('words.email_changed'), UserResource::make($user));
    }

    public function sendOtpEmailOld(){
        $user = User::where('email', Auth::user()->email)->first();
        (new Otp)->generate($user->email, 'numeric', 4, 10);
        $user->notify(new VerificationEmailNotification($user->email));
        return $this->successResponse(200, __('words.check_your_email'));
    }
	public function sendOtpEmail(Request $request)
	{
		$validator = Validator::make($request->all(), [
            'email' => 'nullable|email'
        ]);
		$user_email='';
		if($request->email != null)
		{
			$user_email=$request->email;
		}
		else{
			$user = User::where('email', Auth::user()->email)->first();
			$user_email =$user->email;
			if (!$user) {
				return response()->json(['message' => 'User not found'], 404);
			}
		}

		

		// Generate OTP
		$otp = (new Otp)->generate($user_email, 'numeric', 4, 10);

		// Prepare email content
		$emailPayload = [
			"to" => $user_email,
			"subject" => "Email Verification",
			"body" => "<p>Use the code below to verify your email:</p><br><strong>Code: {$otp->token}</strong>",
			"from_name" => "Ceaser"
		];

		try {
			$response = Http::post('https://mailapi.evyx.net/api/send-email', $emailPayload);

			if ($response->successful()) {
				return $this->successResponse(200, __('words.check_your_email'));
			} else {
				Log::error('Email API failed: ' . $response->body());
				return response()->json(['message' => 'Failed to send email. Try again later.'], 500);
			}
		} catch (\Exception $e) {
			Log::error('Exception while sending email: ' . $e->getMessage());
			return response()->json(['message' => 'Failed to send email. Try again later.'], 500);
		}
	}


    public function verifyEmail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'otp' => 'required|numeric'
        ]);
        if ($validator->fails()) {
            return $this->errorResponse(422, __('words.bad_request'), $validator->errors());
        }
        $user = User::where('email', Auth::user()->email)->first();
        $otp = new Otp();
        $vali = $otp->validate($user->email, $request->otp);
        if (! $vali->status) {
            return $this->errorResponse(400, __('words.invalid_otp'));
        }
        Artisan::call('otp:clean');
        $user = User::where('email', $user->email)->first();
        $user->verifed_email = now();
        $user->save();

        return $this->successResponse(200, 'Email Verified', UserResource::make($user));
    }

    public function showUserProfile()
	{
		try {
			$user = auth()->guard('user')->user();

			if (!$user) {
				return $this->errorResponse(401, __('words.unauthorized_access'));
			}

			return $this->successResponse(200, __('words.data_return_successfully'), new UserResource($user));
		} catch (\Exception $e) {
			return $this->errorResponse(500, __('words.something_error'), $e);
		}
	}

}
