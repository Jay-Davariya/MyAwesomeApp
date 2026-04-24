<?php

namespace App\Notifications;

use App\Models\PushNotification;
use App\Services\NotificationDispatchService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class GenericNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        protected string $title,
        protected string $message,
        protected array $channels = ['mail', 'push'],
        protected array $extraData = []
    ) {}

    public function via(object $notifiable): array
    {
        // We only return 'mail' here. 'push' is handled manually in this implementation
        // to simplify integration with the existing DispatchService.
        return in_array('mail', $this->channels) ? ['mail'] : [];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject($this->title)
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line($this->message)
            ->action('Open Application', url('/'))
            ->line('Thank you for being a part of our gym!');
    }

    /**
     * Custom logic to trigger push specifically for this notification.
     * This can be called from a Listener or directly after sending the notification.
     */
    public function sendPush(object $notifiable): void
    {
        if (!in_array('push', $this->channels)) return;

        // Resolve user_id from notifiable (User model)
        $userId = $notifiable->id;

        // Create a PushNotification record for logging/tracking
        $push = PushNotification::create([
            'gym_id'          => $notifiable->gym_id,
            'title'           => $this->title,
            'message'         => $this->message,
            'type'            => $this->extraData['type'] ?? 'general',
            'target'          => 'specific',
            'target_user_ids' => json_encode([$userId]),
            'status'          => 'pending',
        ]);

        // Dispatch via existing service
        $dispatchService = app(NotificationDispatchService::class);
        $result = $dispatchService->dispatch($push);

        if ($result['sent'] > 0) {
            $push->update(['status' => 'sent', 'sent_at' => now()]);
        } else {
            $push->update(['status' => 'failed']);
        }
    }
}
