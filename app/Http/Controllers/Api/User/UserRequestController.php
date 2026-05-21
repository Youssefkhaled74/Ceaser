<?php

namespace App\Http\Controllers\Api\User;

use App\Models\UserRequest;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use App\Http\Resources\UserRequestResource;

class UserRequestController extends Controller
{
    use ApiResponse;
    public function store(Request $request)
    {
		if (!auth()->guard('user')->check()) {
            return $this->errorResponse(404, __('words.user.not_found'));
        }

        $validator = Validator::make($request->all(), [
            'maintenance_center_id' => 'required|exists:maintenance_centers,id',
            'day' => 'required|date|date_format:Y-m-d|after_or_equal:today',
            'time' => 'required|date_format:H:i',
        ], [
            'day.date' => 'The day must be a valid date.',
            'day.date_format' => 'The day must be in the format YYYY-MM-DD.',
            'day.after_or_equal' => 'The day must be today or a future date.',
            'time.date_format' => 'The time must be in 24-hour format (HH:mm).',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse(422, __('words.bad_request'), $validator->errors());
        }

        $userRequest = UserRequest::create([
			'user_id' => auth()->guard('user')->id(),
            'maintenance_center_id' => $request->maintenance_center_id,
            'day' => $request->day,
            'time' => $request->time,
        ]);

        return $this->successResponse(201 , __('words.user_request_created_successfully'), UserRequestResource::make($userRequest));
    }
	
	public function requestHistory(Request $request)
	{
		if (!auth()->guard('user')->check()) {
			return $this->errorResponse(404, __('words.user.not_found'));
		}

		$user = auth()->guard('user')->user();

		$perPage = $request->get('per_page', 10); 

		$userRequests = UserRequest::where('user_id', $user->id)
			->latest()
			->paginate($perPage);

		return $this->successResponse(200, __('words.user_requests_fetched_successfully'), UserRequestResource::collection($userRequests));
	}

}