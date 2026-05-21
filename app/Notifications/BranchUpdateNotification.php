<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Branch;

class BranchUpdateNotification extends Notification
{
    use Queueable;

    protected $branch;
    protected $changes;

    /**
     * Create a new notification instance.
     */
    public function __construct(Branch $branch, array $changes)
    {
        $this->branch = $branch;
        $this->changes = $changes;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via($notifiable)
    {
        return ['database', 'fcm'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->line('The introduction to the notification.')
                    ->action('Notification Action', url('/'))
                    ->line('Thank you for using our application!');
    }

    public function toFcm($notifiable)
    {
        return [
            'title' => 'Branch Update',
            'body' => "Your branch {$this->branch->name} has been updated",
            'data' => [
                'branch_id' => $this->branch->id,
                'changes' => $this->changes
            ]
        ];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray($notifiable)
    {
        return [
            'branch_id' => $this->branch->id,
            'branch_name' => $this->branch->name,
            'changes' => $this->changes,
            'type' => 'branch_update'
        ];
    }
}
