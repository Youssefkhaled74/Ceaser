<?php

namespace App\Http\Controllers\Api\User;

use Carbon\Carbon;
use App\Models\User;
use Ichtrojan\Otp\Otp;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Artisan;
use App\Http\Resources\API\UserResource;
use Illuminate\Support\Facades\Validator;
use Tymon\JWTAuth\Contracts\Providers\Auth;
use App\Traits\HandlesMediaUploads;
use App\Notifications\VerificationEmailNotification;

class UpdateProfileController extends Controller
{
    use ApiResponse;
    public function update(Request $request)
    {
        $user = auth()->guard('user')->user();

        // Validate the incoming request
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            // 'email' => 'required|email|max:255',
            'profile_picture' => 'nullable|file|max:2048|mimes:jpg,jpeg,png',
        ]);

        // Return error response if validation fails
        if ($validator->fails()) {
            return $this->errorResponse(422, __('words.validation.bad_request'), $validator->errors());
        }

        if (!$user) {
            return $this->errorResponse(404, __('words.user.not_found'));
        }

        // Update user details
        $user->name = $request->name ?? $user->name;
        $user->email = $request->email ?? $user->email;

        if ($request->hasFile('profile_picture')) {
            $user->clearMediaCollection('profile_picture');
            $user->addMediaFromRequest('profile_picture')->toMediaCollection('profile_picture');
        }

        $user->save();

        return $this->successResponse(200,  __('words.user.profile_updated'), new UserResource($user));
    }

    public function updatePhone(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse(422, __('words.validation.bad_request'), $validator->errors());
        }

        if (!auth()->guard('user')->check()) {
            return $this->errorResponse(404, __('words.user.not_found'));
        }

        $user = auth()->guard('user')->user();
        (new Otp)->generate($request->phone, 'numeric', 4, 60);
        Artisan::call('otp:clean');

        return $this->successResponse(200, __('words.otp.sent'), $request->phone);
    }



    public function CheckOtpUpdate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'phone' => 'required|string',
            'otp' => 'required|string|min:4',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse(422, __('words.validation.bad_request'), $validator->errors());
        }

        $otp = new Otp();
        $vali = $otp->validate($request->phone, $request->otp);

        if (!$vali->status) {
            return $this->errorResponse(400, __('words.otp.invalid'));
        }

        $user = auth()->guard('user')->user();
        $user->phone = $request->phone;
        $user->phone_verified_at = now();
        $user->save();
        Artisan::call('otp:clean');

        return $this->successResponse(200, __('words.otp.phone_updated'), UserResource::make($user));
    }

    public function updatePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'password' => 'required|string|min:8',
            'new_password' => 'required|string|min:8|confirmed'
        ]);

        if ($validator->fails()) {
            return $this->errorResponse(422, __('words.validation.bad_request'), $validator->errors());
        }

        if (!auth()->guard('user')->check()) {
            return $this->errorResponse(404, __('words.user.not_found'));
        }

        $user = auth()->guard('user')->user();
        if (!Hash::check($request->password, $user->password)) {
            return $this->errorResponse(422, __('words.password.incorrect'));
        }

        if (Hash::check($request->new_password, $user->password)) {
            return $this->errorResponse(422, __('words.password.same_as_old'));
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return $this->successResponse(200, __('words.password.updated'), UserResource::make($user));
    }


    public function sendOtpEmail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|string|email|max:255',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse(422, __('words.validation.bad_request'), $validator->errors());
        }

        if (!auth()->guard('user')->check()) {
            return $this->errorResponse(404, __('words.user.not_found'));
        }

        $user = auth()->guard('user')->user();
        (new Otp)->generate($request->email, 'numeric', 4, 10);
        Artisan::call('otp:clean');
        $user->notify(new VerificationEmailNotification());

        return $this->successResponse(201, __('words.otp.sent_to_email'));
    }

    public function destroy(): JsonResponse
    {
        try {
            $user = auth()->guard('user')->user();

            if ($user->getFirstMediaUrl('profile_image')) {
                $user->clearMediaCollection('profile_image');
            }

            $user->delete();

            return $this->successResponse(200, __('words.user.deleted'));
        } catch (\Exception $e) {
            return $this->errorResponse(500, $e->getMessage());
        }
    }

}
