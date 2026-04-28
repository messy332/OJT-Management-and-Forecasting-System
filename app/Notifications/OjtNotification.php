<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

class OjtNotification extends Notification
{
    public function __construct(
        protected string $title,
        protected string $message,
        protected string $type = 'info'
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title'   => $this->title,
            'message' => $this->message,
            'type'    => $this->type,
        ];
    }
}
