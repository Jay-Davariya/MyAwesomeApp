<?php

namespace App\Jobs;

use App\Models\PushNotification;
use App\Services\NotificationDispatchService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendPushNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Number of times the job may be attempted.
     */
    public int $tries = 3;

    /**
     * Number of seconds to wait before retrying.
     */
    public int $backoff = 60;

    /**
     * Number of seconds the job can run before timing out.
     */
    public int $timeout = 120;

    public function __construct(
        public readonly PushNotification $notification
    ) {}

    /**
     * Execute the job.
     * Dispatches the notification via FCM and updates the status accordingly.
     */
    public function handle(NotificationDispatchService $dispatchService): void
    {
        Log::info("SendPushNotificationJob: Starting dispatch for notification #{$this->notification->id}");

        try {
            // Guard: skip if already sent
            if ($this->notification->status === PushNotification::STATUS_SENT) {
                Log::info("SendPushNotificationJob: Notification #{$this->notification->id} already sent. Skipping.");
                return;
            }

            $result = $dispatchService->dispatch($this->notification);

            if ($result['sent'] > 0) {
                $this->notification->markAsSent($result['sent']);

                Log::info(
                    "SendPushNotificationJob: Notification #{$this->notification->id} sent successfully. " .
                    "Sent: {$result['sent']}, Failed: {$result['failed']}"
                );
            } else {
                // All tokens failed
                $errorSummary = implode(' | ', array_slice($result['errors'], 0, 5));
                $this->notification->markAsFailed($errorSummary);

                Log::error(
                    "SendPushNotificationJob: Notification #{$this->notification->id} failed entirely. " .
                    "Errors: {$errorSummary}"
                );
            }
        } catch (\Throwable $e) {
            Log::error(
                "SendPushNotificationJob: Unhandled exception for notification #{$this->notification->id}: " .
                $e->getMessage()
            );

            $this->notification->markAsFailed($e->getMessage());

            // Re-throw to trigger job retry mechanism
            throw $e;
        }
    }

    /**
     * Handle a job failure after all retries are exhausted.
     */
    public function failed(\Throwable $exception): void
    {
        Log::critical(
            "SendPushNotificationJob: Job permanently failed for notification #{$this->notification->id}: " .
            $exception->getMessage()
        );

        $this->notification->markAsFailed(
            "Job permanently failed after {$this->tries} attempts: " . $exception->getMessage()
        );
    }
}
