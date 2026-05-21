<?php

namespace App\Services;

use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;

class FirebaseService
{
    protected $messaging;

    public function __construct()
    {
        $firebase = (new Factory)
            ->withServiceAccount(base_path('ceaser-a2cd3-firebase-adminsdk-fbsvc-884fb3e363.json'))
            ->withProjectId('ceaser-a2cd3')
            ->withDatabaseUri('https://ceaser-a2cd3-default-rtdb.firebaseio.com');

        try {
            $this->messaging = $firebase->createMessaging();
            \Log::info('Firebase messaging initialized successfully');
        } catch (\Exception $e) {
            \Log::error('Firebase initialization error: ' . $e->getMessage());
            throw $e;
        }
    }

    public function sendNotification($token, $title, $body, $data = [])
    {
        try {
            if (empty($token)) {
                \Log::warning('FCM token is empty');
                return false;
            }

            $message = CloudMessage::withTarget('token', $token)
                ->withNotification(Notification::create($title, $body))
                ->withData($data);

            $this->messaging->send($message);

            \Log::info('Firebase notification sent successfully', [
                'token' => $token,
                'title' => $title
            ]);

            return true;
        } catch (\Exception $e) {
            \Log::error('Firebase Error: ' . $e->getMessage());
            return false;
        }
    }

    public function sendMultipleNotifications($tokens, $title, $body, $data = [])
    {
        try {
            $message = CloudMessage::new()
                ->withNotification(Notification::create($title, $body))
                ->withData($data);

            $this->messaging->sendMulticast($message, $tokens);

            return true;
        } catch (\Exception $e) {
            \Log::error('Firebase Multicast Error: ' . $e->getMessage());
            return false;
        }
    }
} 