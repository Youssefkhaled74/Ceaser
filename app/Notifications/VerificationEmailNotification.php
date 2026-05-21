<?php

namespace App\Notifications;

use Ichtrojan\Otp\Otp;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class VerificationEmailNotification extends Notification
{
    use Queueable;

    public $message;
    public $subject;
    public $formemail;
    public $mailer;
    private $otp;
    private $toEmail; 

    /**
     * Create a new notification instance.
     *
     * @param string $toEmail The new email address
     */
    public function __construct(string $toEmail)
    {
        $this->message = 'Use the below code for verifying your email';
        $this->subject = 'Email Verification';
        $this->formemail = env('MAIL_FROM_ADDRESS');
        $this->mailer = env('MAIL_MAILER');
        $this->otp = new Otp();
        $this->toEmail = $toEmail; 
    }

    /**
     * Get the notification's delivery channels.
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $otp = $this->otp->generate($this->toEmail, 'numeric', 4, 60);

        return (new MailMessage)
            ->mailer($this->mailer)
            ->from($this->formemail)
            ->subject($this->subject)
            ->line($this->message)
            ->line('Code: ' . $otp->token); 
    }

    /**
     * Get the array representation of the notification.
     */
    public function toArray(object $notifiable): array
    {
        return [];
    }
}
