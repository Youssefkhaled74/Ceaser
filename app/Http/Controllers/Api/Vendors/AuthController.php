<?php

namespace App\Http\Controllers\Api\Vendors;

use Carbon\Carbon;
use App\Models\Admin;
use App\Models\Vendor;
use Ichtrojan\Otp\Otp;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Mail\VerificationEmailMail;
use App\Services\API\VendorService;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Artisan;
use App\Mail\VerificationEmailUpdateMail;
use Illuminate\Support\Facades\Validator;
use App\Http\Requests\UpdateVendorRequest;
use App\Http\Resources\API\VendorResource;
use App\Notifications\ResetPasswordNotification;
use Laravel\Nova\Notifications\NovaNotification;
use App\Notifications\VerificationEmailNotification;


class AuthController extends Controller
{
    use ApiResponse;
    protected VendorService $vendorService;

    public function __construct(VendorService $vendorService)
    {
        $this->vendorService = $vendorService;
    }
    public function registerOld(Request $request)
    {
        $validator = Validator::make($request->all(), [
            // Vendor
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:vendors,email',
            'phone' => 'required|string|max:255|unique:vendors,phone',
            'password' => 'required|string|max:255|confirmed|min:6',
            'type' => 'required|in:1,2',
            'image' => 'nullable|file|mimes:png,jpg,jpeg,gif,svg',
            // Branch
            'branch_name' => 'required|string|max:255',
            'phone_one' => 'required|string|max:255',
            'phone_two' => 'nullable|string|max:255',
            'address' => 'required|string|max:255',
            'lon' => 'required|string|max:255',
            'lat' => 'required|string|max:255',
            'facebook' => 'nullable|url',
            'whatsapp' => 'nullable',
            'twitter' => 'nullable||url',
            'instagram' => 'nullable||url',
            'linkedin' => 'nullable||url',
            'tiktok' => 'nullable||url',
            'website' => 'nullable||url',
            'avaliable_time' => 'required|json',
            'trade_register_image' => 'nullable|file|mimes:png,jpg,jpeg,gif,svg|max:2048',
            'tax_card_image' => 'nullable|file|mimes:png,jpg,jpeg,gif,svg|max:2048',
            'place_image' => 'nullable|file|mimes:png,jpg,jpeg,gif,svg|max:2048',
            'card_image' => 'nullable|file|mimes:png,jpg,jpeg,gif,svg|max:2048',
            'is_tofekeya'=>'nullable',
            'is_shown'=>'nullable',
        ]);
        if ($validator->fails()) {
            return $this->errorResponse(422, __('words.bad_request'), $validator->errors());
        }
        $data = $request->except('trade_register_image', 'tax_card_image', 'image', 'place_image', 'card_image', 'password_confirmation');
        $data['is_tofekeya'] = isset($request->is_tofekeya) ? filter_var($request->is_tofekeya, FILTER_VALIDATE_BOOLEAN) ? 1 : 0 : 0;
		$data['is_shown'] = isset($request->is_shown) ? filter_var($request->is_shown, FILTER_VALIDATE_BOOLEAN) ? 1 : 0 : 0;

		if ($request->fcm_token) {
			$data['fcm_token'] = $request->fcm_token;
		}
		
        $media = $request->only('trade_register_image', 'tax_card_image', 'image', 'place_image', 'card_image');
        $vendor = $this->vendorService->createVendor($data, $media);
		if (!empty($request->phone)) {
			(new Otp)->generate($request->phone, 'numeric', 4, 10);
			Artisan::call('otp:clean');
		} else {
			return $this->errorResponse(400, __('words.phone_not_provided'));
		}

        Artisan::call('otp:clean');
        $notification = NovaNotification::make()
            ->message('تم تسجيل بائع جديد: ' . $vendor->name)
            ->icon('user-plus')
            ->type('success')
            ->action('عرض البائع', "/resources/vendors/{$vendor->id}");

        Admin::all()->each(function ($user) use ($notification) {
            $user->notify($notification);
        });
        return $this->successResponse(201, __('words.check_your_phone'), VendorResource::make($vendor));
    }

	
	public function register(Request $request, \App\Services\OtpSenderService $otpSender)
	{
		$validator = Validator::make($request->all(), [
			// Vendor
			'name' => 'required|string|max:255',
			'email' => 'required|email|max:255|unique:vendors,email',
			'phone' => 'required|string|max:255|unique:vendors,phone',
			'password' => 'required|string|max:255|confirmed|min:6',
			'type' => 'required|in:1,2',
			'image' => 'nullable|file|mimes:png,jpg,jpeg,gif,svg',
			// Branch
			'branch_name' => 'required|string|max:255',
			'phone_one' => 'required|string|max:255',
			'phone_two' => 'nullable|string|max:255',
			'address' => 'required|string|max:255',
			'lon' => 'required|string|max:255',
			'lat' => 'required|string|max:255',
			'facebook' => 'nullable|url',
			'whatsapp' => 'nullable',
			'twitter' => 'nullable|url',
			'instagram' => 'nullable|url',
			'linkedin' => 'nullable|url',
			'tiktok' => 'nullable|url',
			'website' => 'nullable|url',
			'avaliable_time' => 'required|json',
			'trade_register_image' => 'nullable|file|mimes:png,jpg,jpeg,gif,svg|max:2048',
			'tax_card_image' => 'nullable|file|mimes:png,jpg,jpeg,gif,svg|max:2048',
			'place_image' => 'nullable|file|mimes:png,jpg,jpeg,gif,svg|max:2048',
			'card_image' => 'nullable|file|mimes:png,jpg,jpeg,gif,svg|max:2048',
			'is_tofekeya'=>'nullable',
			'is_shown'=>'nullable',
			'otp_type' => 'nullable|in:sms,whatsapp',
		]);
		if ($validator->fails()) {
			return $this->errorResponse(422, __('words.bad_request'), $validator->errors());
		}

		$data = $request->except('trade_register_image', 'tax_card_image', 'image', 'place_image', 'card_image', 'password_confirmation');
		$data['is_tofekeya'] = isset($request->is_tofekeya) ? filter_var($request->is_tofekeya, FILTER_VALIDATE_BOOLEAN) ? 1 : 0 : 0;
		$data['is_shown'] = isset($request->is_shown) ? filter_var($request->is_shown, FILTER_VALIDATE_BOOLEAN) ? 1 : 0 : 0;

		if ($request->fcm_token) {
			$data['fcm_token'] = $request->fcm_token;
		}

		$media = $request->only('trade_register_image', 'tax_card_image', 'image', 'place_image', 'card_image');
		$vendor = $this->vendorService->createVendor($data, $media);

		if (!empty($request->phone)) {
			$otp = (new Otp)->generate($request->phone, 'numeric', 4, 10);
			Artisan::call('otp:clean');

			$otpSender->sendOtp($vendor, $otp->token,'whatsapp');
		} else {
			return $this->errorResponse(400, __('words.phone_not_provided'));
		}

		$notification = NovaNotification::make()
			->message('تم تسجيل بائع جديد: ' . $vendor->name)
			->icon('user-plus')
			->type('success')
			->action('عرض البائع', "/resources/vendors/{$vendor->id}");

		Admin::all()->each(function ($user) use ($notification) {
			$user->notify($notification);
		});

		return $this->successResponse(201, __('words.check_your_phone'), VendorResource::make($vendor));
	}

    public function verifyPhone(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'required|string|exists:vendors,phone',
            'otp' => 'required|numeric'
        ]);
        if ($validator->fails()) {
            return $this->errorResponse(422, __('words.bad_request'), $validator->errors());
        }
        $otp = new Otp();
        $vali = $otp->validate($request->phone, $request->otp);

        if (!$vali->status) {
            return $this->errorResponse(400, __('words.invalid_otp'));
        }
        $vendor = Vendor::where('phone', $request->phone)->first();
        $vendor->verifed_phone = now();
        $vendor->save();
        // DB::table('otps')->where('identifier', $request->phone)
        // ->where('token', $request->otp)
        // ->delete();
        // php artisan otp:clean
        Artisan::call('otp:clean');
        if ($vendor->is_active == 0) {
            return $this->successResponse(200, __('words.wait_to_accept_your_request'));
        }
        $token = JWTAuth::claims(['exp' => Carbon::now()->addYears(69)->timestamp])->fromUser($vendor);
        $vendor->token = $token;
        return $this->successResponse(200, __('words.phone_verified'), VendorResource::make($vendor));
    }

    public function changePhoneUpdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'required|string|unique:vendors,phone',
        ]);
        if ($validator->fails()) {
            return $this->errorResponse(422, __('words.bad_request'), $validator->errors());
        }
        (new Otp)->generate($request->phone, 'numeric', 4, 10);
        Artisan::call('otp:clean');
        return $this->successResponse(201, __('words.check_your_phone'));
    }

    public function verifyPhoneUpdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'required|string',
            'otp' => 'required|numeric'
        ]);
        if ($validator->fails()) {
            return $this->errorResponse(422, __('words.bad_request'), $validator->errors());
        }

        $otp = new Otp();
        $vali = $otp->validate($request->phone, $request->otp);
        if (! $vali->status) {
            return $this->errorResponse(400, __('words.invalid_otp'));
        }
        $vendor = Vendor::find(Auth::guard('vendor')->user()->id);
        $vendor->phone = $request->phone;
        $vendor->verifed_phone = now();
        $vendor->save();
        Artisan::call('otp:clean');
        return $this->successResponse(200, __('words.phone_verified'), VendorResource::make($vendor));
    }

    public function update(Request $request): JsonResponse
    {
        $id = Auth::guard('vendor')->user()->id;
        $validator = Validator::make($request->all(), [
            'name' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255|unique:vendors,email,' . $id,
            'phone' => 'nullable|string|max:255',
            'type' => 'nullable|in:1,2',
            'image' => 'nullable|file|mimes:png,jpg,jpeg,gif,svg',
        ]);
        $phone = $request->phone ?? Auth::guard('vendor')->user()->phone;
        if ($validator->fails()) {
            return $this->errorResponse(422, __('words.bad_request'), $validator->errors());
        }
        try {
            $media = $request->only('image');
            $data = $request->except('image');
            $vendor = $this->vendorService->updateVendor($data, $id, $media);
            $vendor->phone = $phone;
            $notification = NovaNotification::make()
                ->message('تم تحديث بيانات البائع: ' . $vendor->name)
                ->icon('pencil')
                ->type('info')
                ->action('عرض البائع', "/resources/vendor-updates/{$vendor->id}");

            Admin::all()->each(function ($user) use ($notification) {
                $user->notify($notification);
            });
            return $this->successResponse(201 ,__('words.data_return_successfully'), VendorResource::make($vendor) );
        } catch (\Exception $e) {
            return $this->errorResponse(500, __('words.something_error'), $e);
        }
    }

    public function login(Request $request)
    {
        $isEmail = filter_var($request->email_or_phone, FILTER_VALIDATE_EMAIL);

        $validator = Validator::make($request->all(), [
            'email_or_phone' => ['required', $isEmail ? 'email' : 'string', $isEmail ? 'exists:vendors,email' : 'exists:vendors,phone'],
            'password' => 'required|string',
        ]);
        // dd($validator);

        if ($validator->fails()) {
            return $this->errorResponse(422, __('words.bad_request'), $validator->errors());
        }
        $vendor = Vendor::where($isEmail ? 'email' : 'phone', $request->email_or_phone)->first();

        if (!$vendor || !Hash::check($request->password, $vendor->password)) {
            return $this->errorResponse(401, __('words.invalid_credentials'));
        }

        if ($vendor->verifed_phone == null) {
            (new Otp)->generate($vendor->phone, 'numeric', 4, 10);
            Artisan::call('otp:clean');
            return $this->errorResponse(200, __('words.check_your_phone'));
        }

        if ($vendor->is_active == 0) {
            return $this->successResponse(200, __('words.wait_to_accept_your_request'));
        }

        $token = JWTAuth::claims(['exp' => Carbon::now()->addYears(69)->timestamp])->fromUser($vendor);
        $vendor->token = $token;
        return $this->successResponse(200, __('words.vendor_logged_in'), VendorResource::make($vendor));
    }
    public function logout(Request $request)
    {
        try {
            JWTAuth::invalidate(JWTAuth::parseToken());
            return $this->successResponse(200, __('words.vendor_logged_out_successfully'));
        } catch (\Tymon\JWTAuth\Exceptions\TokenInvalidException $e) {
            return $this->errorResponse(401, __('words.token_already_invalid'));
        } catch (\Exception $e) {
            return $this->errorResponse(500, __('words.logout_error'));
        }
    }

    public function changePassword(Request $request)
    {
        $user = Vendor::find(Auth::guard('vendor')->user()->id);
        if (!Hash::check($request->current_password, $user->password)) {
            return $this->errorResponse(400, __('words.current_password_incorrect'));
        }
        $user->password = Hash::make($request->new_password);
        $user->save();
        return $this->successResponse(200, __('words.password_changed'), VendorResource::make($user));
    }

    public function forgotPassword(Request $request)
    {
        $vendor = Vendor::where('phone', $request->phone)->first();
        if ($vendor) {
            (new Otp)->generate($vendor->phone, 'numeric', 4, 10);
            Artisan::call('otp:clean');
            return $this->successResponse(201, __('words.check_your_phone'));
        }
        return $this->errorResponse(404, __('words.vendor_not_found'));
    }

    public function otpForgotPassword(Request $request)
    {
        $otp = new Otp();
        $vali = $otp->validate($request->phone, $request->otp);
        if (! $vali->status) {
            return $this->errorResponse(400, __('words.invalid_otp'));
        }
        Artisan::call('otp:clean');
        return $this->successResponse(200, __('words.otp_verified'));
    }

    public function resetPassword(Request $request)
    {
        $vendor = Vendor::where('phone', $request->phone)->first();
        if (! $vendor) {
            return $this->errorResponse(404, __('words.vendor_not_found'));
        }
        $vendor->update([
            'password' => Hash::make($request->password)
        ]);
        return $this->successResponse(200, __('words.password_reset_successful'), VendorResource::make($vendor));
    }

  	public function sendOtpEmail()
	{
		$vendor = Vendor::where('email', Auth::guard('vendor')->user()->email)->first();

		if (!$vendor) {
			return response()->json(['message' => 'Vendor not found'], 404);
		}

		$otp = (new Otp)->generate($vendor->email, 'numeric', 4, 10);

		$emailPayload = [
			"to" => $vendor->email,
			"subject" => "Email Verification",
			"body" => "<p>Use the code below to verify your email:</p><br><strong>Code: {$otp->token}</strong>",
			"from_name" => "Ceaser"
		];

		try {
			$response = Http::post('https://19hnincl8j1m.manus.space/api/send-email', $emailPayload);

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


    public function resendOtpOld(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'required|string|exists:vendors,phone',
			'otp_type' => 'nullable|in:sms,whatsapp',
        ]);
        if ($validator->fails()) {
            return $this->errorResponse(422, __('words.bad_request'), $validator->errors());
        }
        $user = Vendor::where('phone', $request->phone)->first();
        (new Otp)->generate($user->phone, 'numeric', 4, 10);
        Artisan::call('otp:clean');
        return $this->successResponse(200, __('words.check_your_phone'));
    }
	
	public function resendOtp(Request $request, \App\Services\OtpSenderService $otpSender)
	{
		$validator = Validator::make($request->all(), [
			'phone' => 'required|string|exists:vendors,phone',
			'otp_type' => 'nullable|in:sms,whatsapp', 
		]);
		if ($validator->fails()) {
			return $this->errorResponse(422, __('words.bad_request'), $validator->errors());
		}

		$user = Vendor::where('phone', $request->phone)->first();
		$otp = (new Otp)->generate($user->phone, 'numeric', 4, 10);
		Artisan::call('otp:clean');

		$result = $otpSender->sendOtp($user, $otp->token, 'whatsapp');

		return $this->successResponse(200, __('words.check_your_phone'), $result);
	}


    public function verifyEmail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'otp' => 'required|numeric'
        ]);
        if ($validator->fails()) {
            return $this->errorResponse(422, __('words.bad_request'), $validator->errors());
        }
        $vendor = Vendor::where('email', Auth::guard('vendor')->user()->email)->first();
        $otp = new Otp();
        $vali = $otp->validate($vendor->email, $request->otp);
        if (! $vali->status) {
            return $this->errorResponse(400, __('words.invalid_otp'));
        }
        Artisan::call('otp:clean');
        $user = Vendor::where(__('email'), $vendor->email)->first();
        $user->verifed_email = now();
        $user->save();

        return $this->successResponse(200, 'Email Verified', VendorResource::make($user));
    }

    public function changeEmail(Request $request)
    {
        $id = Auth::guard('vendor')->user()->id;
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|unique:vendors,email',
        ]);
        if ($validator->fails()) {
            return $this->errorResponse(422, __('words.bad_request'), $validator->errors());
        }
        // $vendor = Vendor::where('id',$id)->first();
        // $request->email->notify(new VerificationEmailNotification());
        $newEmail = $request->email;
        $otpService = new Otp();
        $otp = $otpService->generate($newEmail, 'numeric', 4, 60);
        Mail::to($newEmail)->send(new VerificationEmailUpdateMail($otp->token));
        return $this->successResponse(201, __('words.email_changed_successfully'));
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
        $vendor = Vendor::where('email', Auth::guard('vendor')->user()->email)->first();
        $otp = new Otp();
        $vali = $otp->validate($request->email, $request->otp);
        if (! $vali->status) {
            return $this->errorResponse(400, __('words.otp.invalid'));
        }
        Artisan::call('otp:clean');
        $vendor->email = $request->email;
        $vendor->verifed_email = now();
        $vendor->save();

        return $this->successResponse(200, __('words.email_changed'), VendorResource::make($vendor));
    }

    public function destroy(): JsonResponse
    {
        try {
            $id = Auth::guard('vendor')->user()->id;
            $vendor = Vendor::findOrFail($id);
            $notification = NovaNotification::make()
                ->message('تم حذف البائع: ' . $vendor->name)
                ->icon('trash')
                ->type('error')
                ->action('عرض البائعين', "/resources/vendors");

            Admin::all()->each(function ($user) use ($notification) {
                $user->notify($notification);
            });
            $this->vendorService->deleteVendor($vendor);
            return $this->successResponse(200, __('words.vendor_deleted_successfully'));
        } catch (\Exception $e) {
            return $this->errorResponse(500, __('words.something_happen_error'));
        }
    }

    public function updateVendorStatus(Request $request): JsonResponse
    {
        $id = Auth::guard('vendor')->user()->id;
        
        $validator = Validator::make($request->all(), [
            'is_tofekeya' => 'required|boolean',
            'is_shown' => 'required|boolean',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse(422, __('words.bad_request'), $validator->errors());
        }

        try {
            $vendor = Vendor::findOrFail($id);
            $vendor->update([
                'is_tofekeya' => $request->is_tofekeya,
                'is_shown' => $request->is_shown,
            ]);

            return $this->successResponse(200, __('words.status_updated_successfully'), VendorResource::make($vendor));
        } catch (\Exception $e) {
            return $this->errorResponse(500, __('words.something_error'), $e);
        }
    }

    public function showVendorProfile(): JsonResponse
    {
        try {
            $vendor = Auth::guard('vendor')->user();
    
            if (!$vendor) {
                return $this->errorResponse(401, __('words.unauthorized_access'));
            }
    
            return $this->successResponse(200, __('words.data_return_successfully'), new VendorResource($vendor));
        } catch (\Exception $e) {
            return $this->errorResponse(500, __('words.something_error'), $e);
        }
    }
    

}
