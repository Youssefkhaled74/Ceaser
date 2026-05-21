<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class VerificationEmailUpdateMail extends Mailable
{
    use Queueable, SerializesModels;

    public $otp;

    /**
     * Create a new message instance.
     *
     * @param string $otp The OTP to be sent
     */
    public function __construct(string $otp)
    {
        $this->otp = $otp;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $emailContent = "
            <html>
                <head>
                    <title>Email Verification</title>
                </head>
                <body>
                    <h1>Email Verification</h1>
                    <p>Use the following code to verify your email address:</p>
                    <h2>{$this->otp}</h2>
                </body>
            </html>
        ";

        return $this->from(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME'))
                    ->subject('Email Verification')
                    ->html($emailContent);
    }

}
