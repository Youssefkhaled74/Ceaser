<?php

namespace App\Http\Resources\API;
use Illuminate\Http\Request;

use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{

    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'phone' => $this->phone,
            'email' => $this->email,
            'profile_picture' => $this->getFirstMediaUrl('profile_picture') ?? null,
            'created_at' => $this->created_at->toDateTimeString(),
            'verifed_email' => $this->verifed_email ? 1 : 0,
            'token' => $this->token ?? null
        ];
    }
}

