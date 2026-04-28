<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class WelcomeNotification extends Notification
{
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $role = $notifiable->role?->name ?? 'User';

        return [
            'title'   => 'Welcome to NextGen OJT System',
            'message' => "Hello {$notifiable->name}! Your account is active and the notification bell is working correctly for the {$role} role.",
        ];
    }
}
