<?php

namespace App\Services\API;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Traits\ApiResponse;
use App\Services\API\successResponse;
use App\Traits\HandlesMediaUploads;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;


class UserService
{

     use ApiResponse , HandlesMediaUploads;
    public function registerUser(array $data)
    {
        $userData = collect($data)->except('profile_picture')->toArray();
        $userData = array_merge($userData, ['password' => Hash::make($data['password'])]);
        $media = collect($data)->only('profile_picture')->toArray();
        $user = User::create($userData);    
        if (isset($media['profile_picture'])) {
            $this->handleMediaUpload($user, $media['profile_picture'], 'profile_picture');
        }        
        return $user;
    }
    public function login(array $credentials)
    {
        if (!$token = User::attempt($credentials)) {
            return [
                'status' => 'error',
                'message' => 'Invalid email or password',
                'code' => 401,
            ];
        }

        return [
            'status' => 'success',
            'token' => $token,
            'user' => User::user(),
        ];
    }
}

