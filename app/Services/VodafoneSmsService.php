<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class VodafoneSmsService
{
    protected $accountId = '550202044';
    protected $password = 'Vodafone.1';
    protected $secretKey = '4C59953B037946AA9E5C764785EED2CC';
    protected $senderName = 'caesar';
    protected $url = 'https://e3len.vodafone.com.eg/web2sms/sms/submit/';

    public function sendSms($phone, $message)
    {
        try {
            $formattedPhone = $this->formatPhoneNumber($phone);
            $message = $message;
            Log::debug('Vodafone Request Data:', [
                'account' => $this->accountId,
                'sender' => $this->senderName,
                'phone' => $formattedPhone,
                'message' => substr($message, 0, 50) . (strlen($message) > 50 ? '...' : '')
            ]);

            $concatenated = "AccountId={$this->accountId}&Password={$this->password}".
                           "&SenderName={$this->senderName}&ReceiverMSISDN={$formattedPhone}".
                           "&SMSText={$message}";
            
            $key = $this->secretKey;
            $secureHash = strtoupper(hash_hmac('sha256', $concatenated, $key));
            Log::debug('Vodafone Hash Details:', [
                'concatenated' => $concatenated,
                'hash' => $secureHash
            ]);

            $xml = $this->buildXmlRequest($formattedPhone, $message, $secureHash);
            
            $response = Http::withoutVerifying()
                ->withHeaders([
                    'Content-Type' => 'application/xml',
                    'Accept' => 'application/xml'
                ])
                ->timeout(30)
                ->withBody($xml, 'application/xml')
                ->post($this->url);

            $responseBody = $response->body();
            Log::debug('Vodafone Raw Response:', ['response' => $responseBody]);

            $result = $this->parseResponse($responseBody);

            if (!$result['success']) {
                throw new \Exception($result['error'] ?? 'Unknown API error');
            }

            return $result;

        } catch (\Exception $e) {
            Log::error('Vodafone SMS Error:', [
                'phone' => $phone,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    protected function formatPhoneNumber($phone)
    {
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        // تحويل 01xxxxxxxx → 201xxxxxxxx
        if (strlen($phone) === 11 && strpos($phone, '01') === 0) {
            return '2' . $phone;
        }
        
        // تحويل 1xxxxxxxx → 201xxxxxxxx
        if (strlen($phone) === 10 && strpos($phone, '1') === 0) {
            return '20' . $phone;
        }
        
        // إذا كان الرقم دولي بالفعل
        if (strlen($phone) === 12 && strpos($phone, '201') === 0) {
            return $phone;
        }
        
        throw new \Exception('Invalid phone number format');
    }

    protected function buildXmlRequest($phone, $message, $secureHash)
    {
        return <<<XML
		<?xml version="1.0" encoding="UTF-8"?>
		<SubmitSMSRequest xmlns="http://www.edafa.com/web2sms/sms/model/">
			<AccountId>{$this->accountId}</AccountId>
			<Password>{$this->password}</Password>
			<SecureHash>{$secureHash}</SecureHash>
			<SMSList>
				<SenderName>{$this->senderName}</SenderName>
				<ReceiverMSISDN>{$phone}</ReceiverMSISDN>
				<SMSText>{$this->escapeXml($message)}</SMSText>
			</SMSList>
		</SubmitSMSRequest>
		XML;
    }

    protected function escapeXml($string)
    {
        return htmlspecialchars($string, ENT_XML1, 'UTF-8');
    }

    protected function parseResponse($xmlResponse)
    {
        if (strpos($xmlResponse, '<?xml') !== 0) {
            return [
                'success' => false,
                'error' => $xmlResponse 
            ];
        }

        try {
            $xml = simplexml_load_string($xmlResponse);
            
            if ($xml === false) {
                return [
                    'success' => false,
                    'error' => 'Invalid XML response'
                ];
            }

            $status = (string)($xml->ResultStatus ?? 'ERROR');
            $description = (string)($xml->Description ?? 'No error description');
            
            return [
                'success' => $status === 'SUCCESS',
                'status' => $status,
                'error' => $description
            ];

        } catch (\Exception $e) {
            return [
                'success' => false,
                'error' => 'Failed to parse response: ' . $e->getMessage()
            ];
        }
    }
    
    public function testConnection()
    {
        $testData = [
            'account' => $this->accountId,
            'sender' => $this->senderName,
            'secret_key' => $this->secretKey,
            'api_url' => $this->url
        ];
                
        return $testData;
    }
}