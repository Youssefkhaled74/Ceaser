<?php

namespace App\Services;

use App\Services\VodafoneSmsService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OtpSenderService
{
    protected $smsService;

    public function __construct(VodafoneSmsService $smsService)
    {
        $this->smsService = $smsService;
    }

    /**
     * Send OTP by type
     */
    public function sendOtp($user, $otpCode, $type = 'sms'): array
    {
        if ($type === 'sms') {
            return $this->sendSmsOtp($user, $otpCode);
        } elseif ($type === 'whatsapp') {
            return $this->sendWhatsappOtp($user, $otpCode);
        }

        return [
            'success' => false,
            'message' => 'Unsupported OTP type'
        ];
    }

    protected function sendSmsOtp($user, $otpCode): array
    {
        $formattedPhone = preg_replace('/^0/', '20', $user->phone);
        $message = "Welcome {$user->name}, your OTP is: {$otpCode}";

        $smsResult = $this->smsService->sendSms($formattedPhone, $message);

        if (!$smsResult['success']) {
            Log::error('Failed to send OTP SMS:', [
                'user_id' => $user->id,
                'phone' => $user->phone,
                'error' => $smsResult['error']
            ]);
        }

        return $smsResult;
    }

	protected function sendWhatsappOtp($user, $otpCode): array
	{
		$message = "Welcome {$user->name}! 🎉\nYour OTP is: *{$otpCode}*";

		$whatsappPhone = $user->phone;

		// تحسين تنسيق الرقم للواتساب
		if (strpos($whatsappPhone, '0') === 0) {
			$whatsappPhone = '20' . substr($whatsappPhone, 1);
		}

		// إزالة أي أحرف غير رقمية
		$whatsappPhone = preg_replace('/[^0-9]/', '', $whatsappPhone);

		// التأكد من أن الرقم يبدأ بكود مصر (20)
		if (strpos($whatsappPhone, '20') !== 0) {
			$whatsappPhone = '20' . ltrim($whatsappPhone, '0');
		}

		// debug
		Log::debug('WhatsApp phone formatting', [
			'original' => $user->phone,
			'formatted' => $whatsappPhone,
			'message' => $message
		]);

		$whatsappApiUrl = "https://whats.evyx.net/api/send";

		$response = Http::timeout(30)->get($whatsappApiUrl, [
			'number'       => $whatsappPhone,
			'type'         => 'text',
			'message'      => $message,
			'instance_id'  => '6790F9C39E806',
			'access_token' => '6474866802b9e'
		]);

		// debug response
		Log::debug('WhatsApp API response', [
			'status' => $response->status(),
			'body' => $response->body(),
			'headers' => $response->headers()
		]);

		if ($response->successful()) {
			$responseData = $response->json();

			Log::info('WhatsApp OTP sent successfully', [
				'user_id'  => $user->id,
				'phone'    => $whatsappPhone,
				'response_id' => $responseData['id'] ?? null
			]);

			return [
				'success' => true,
				'message' => 'OTP sent via WhatsApp',
				'response_id' => $responseData['id'] ?? null
			];
		}

		Log::error('WhatsApp OTP failed', [
			'user_id'  => $user->id,
			'phone'    => $whatsappPhone,
			'status'   => $response->status(),
			'response' => $response->body()
		]);

		return [
			'success' => false,
			'message' => 'Failed to send OTP via WhatsApp',
			'error'   => $response->body(),
			'status'  => $response->status()
		];
	}

}
