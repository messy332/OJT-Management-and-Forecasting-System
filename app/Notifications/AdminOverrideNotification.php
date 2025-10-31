<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class AdminOverrideNotification extends Notification
{
    use Queueable;

    protected $overrideData;

    /**
     * Create a new notification instance.
     */
    public function __construct($overrideData)
    {
        $this->overrideData = $overrideData;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->subject('Admin Override Notification - NGIPA System')
                    ->greeting('Hello ' . $notifiable->name . ',')
                    ->line('A Super Admin has overridden one of your actions in the NGIPA system.')
                    ->line('**Override Details:**')
                    ->line('Record Type: ' . ucfirst($this->overrideData['record_type']))
                    ->line('Action: ' . ucfirst($this->overrideData['action']))
                    ->line('Reason: ' . ($this->overrideData['reason'] ?? 'No reason provided'))
                    ->line('Override Date: ' . now()->format('M d, Y H:i A'))
                    ->line('This means your previous action has been voided and the Super Admin\'s decision takes precedence.')
                    ->action('View System', url('/dashboard'))
                    ->line('If you have questions about this override, please contact the system administrator.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'admin_override',
            'title' => 'Admin Override',
            'message' => 'A Super Admin has overridden your ' . $this->overrideData['action'] . ' action on ' . $this->overrideData['record_type'],
            'record_type' => $this->overrideData['record_type'],
            'record_id' => $this->overrideData['record_id'],
            'action' => $this->overrideData['action'],
            'reason' => $this->overrideData['reason'] ?? null,
            'admin_name' => auth()->user()->name,
            'override_at' => now()->toISOString()
        ];
    }
}