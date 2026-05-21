<?php

namespace App\Traits;

trait HasFcmToken
{
    public function updateFcmToken($token)
    {
        $this->update([
            'fcm_token' => $token,
            'fcm_token_updated_at' => now()
        ]);
    }

    public function clearFcmToken()
    {
        $this->update([
            'fcm_token' => null,
            'fcm_token_updated_at' => now()
        ]);
    }

    public function hasFcmToken()
    {
        return !is_null($this->fcm_token);
    }
} 