<?php

namespace App\Services;

use App\Models\DeviceToken;
use App\Models\PushNotification;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Kreait\Firebase\Contract\Messaging;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Messaging\Notification;

class NotificationDispatchService
{
    public function __construct() {}

    /**
     * Dispatch a push notification to all target device tokens.
     * Returns ['sent' => int, 'failed' => int, 'errors' => array]
     */
    public function dispatch(PushNotification $notification): array
    {
        $tokens = $this->resolveTokens($notification);
        $tokenCount = count($tokens);

        // Simulation Mode: Triggered if in testing or if credentials file missing
        if (app()->environment('testing') || !file_exists(base_path(config('firebase.projects.app.credentials.file', 'firebase-credentials.json')))) {
            Log::info("PushNotification #{$notification->id} [SIMULATION]: Dispatching to {$tokenCount} tokens.");
            
            if ($tokenCount === 0) {
                return ['sent' => 0, 'failed' => 0, 'errors' => ['Simulation: No active tokens found.']];
            }

            return [
                'sent'   => $tokenCount,
                'failed' => 0,
                'errors' => [],
            ];
        }

        if (empty($tokens)) {
            Log::warning("PushNotification #{$notification->id}: No active device tokens found.");
            return ['sent' => 0, 'failed' => 0, 'errors' => ['No active device tokens found.']];
        }

        $sentCount   = 0;
        $failedCount = 0;
        $errors      = [];

        // FCM supports up to 500 tokens per multicast message
        foreach (array_chunk($tokens, 500) as $chunk) {
            $result = $this->sendMulticast($notification, $chunk);
            $sentCount   += $result['sent'];
            $failedCount += $result['failed'];
            $errors       = array_merge($errors, $result['errors']);
        }

        return [
            'sent'   => $sentCount,
            'failed' => $failedCount,
            'errors' => $errors,
        ];
    }

    /**
     * Send a multicast message to a chunk of tokens via kreait/laravel-firebase.
     */
    private function sendMulticast(PushNotification $notification, array $tokens): array
    {
        $sent   = 0;
        $failed = 0;
        $errors = [];

        try {
            $fcmNotification = Notification::create($notification->title, $notification->message);

            if ($notification->image_url) {
                $fcmNotification = $fcmNotification->withImageUrl($notification->image_url);
            }

            $message = CloudMessage::new()
                ->withNotification($fcmNotification)
                ->withData([
                    'type'            => $notification->type,
                    'notification_id' => (string) $notification->id,
                ]);

            $messaging = app(Messaging::class);
            $report = $messaging->sendMulticast($message, $tokens);

            $sent   = $report->successes()->count();
            $failed = $report->failures()->count();

            // Collect error details
            foreach ($report->failures()->getItems() as $failure) {
                $errors[] = $failure->error()?->getMessage() ?? 'Unknown FCM error';

                // Deactivate invalid tokens
                $this->deactivateInvalidToken($failure->target()->value());
            }
        } catch (\Throwable $e) {
            Log::error("FCM multicast error for notification #{$notification->id}: " . $e->getMessage());
            $failed = count($tokens);
            $errors[] = $e->getMessage();
        }

        return compact('sent', 'failed', 'errors');
    }

    /**
     * Resolve the list of FCM tokens based on notification target.
     */
    private function resolveTokens(PushNotification $notification): array
    {
        $query = DeviceToken::active()
            ->where('gym_id', $notification->gym_id);

        if ($notification->target === PushNotification::TARGET_SPECIFIC) {
            $memberIds = $notification->target_user_ids_array;
            
            if (! empty($memberIds)) {
                // Map Member IDs to their associated User IDs
                $userIds = \App\Models\Member::whereIn('id', $memberIds)
                    ->whereNotNull('user_id')
                    ->pluck('user_id')
                    ->toArray();

                $query->whereIn('user_id', $userIds);
            }
        }

        return $query->pluck('fcm_token')->toArray();
    }

    /**
     * Mark a token as inactive when FCM reports it as invalid/unregistered.
     */
    private function deactivateInvalidToken(string $token): void
    {
        DeviceToken::where('fcm_token', $token)->update(['is_active' => false]);
    }
}
