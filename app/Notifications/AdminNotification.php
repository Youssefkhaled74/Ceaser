<?php

namespace App\Notifications;

use Laravel\Nova\URL;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Laravel\Nova\Notifications\NovaChannel;
use Laravel\Nova\Notifications\NovaNotification;


class AdminNotification extends Notification
{
    use Queueable;
    protected $message;
    protected $action;
    protected $type;
    protected $icon;
    public function __construct($message, $action, $type, $icon)
    {
        $this->message = $message;
        $this->action = $action;
        $this->type = $type;
        $this->icon = $icon;
    }
    public function via(object $notifiable): array
    {
        return [NovaChannel::class];
    }
    public function toNova()
    {
        return (new NovaNotification)
            ->message($this->message)
            ->action('المزيد من التفاصيل', URL::remote($this->action))
            ->icon($this->icon)
            ->type($this->type);
    }
}
