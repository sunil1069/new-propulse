<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\UserDataRequest;

class UserDataRequested extends Notification
{
    use Queueable;

    protected $request;

    public function __construct(UserDataRequest $request)
    {
        $this->request = $request;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
                    ->line("A new {$this->request->type} request has been submitted by {$this->request->user->name}.")
                    ->action('View Request', url('/admin/user-data-requests'))
                    ->line('Please review it.');
    }

    public function toDatabase($notifiable)
    {
        return [
            'user_id' => $this->request->user_id,
            'type'    => $this->request->type,
            'status'  => $this->request->status,
            'message' => "{$this->request->user->name} submitted a {$this->request->type} request."
        ];
    }
}
