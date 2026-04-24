<?php

namespace Tests\Feature\Admin;

use App\Models\Gym;
use App\Models\Member;
use App\Models\PushNotification;
use App\Models\User;
use App\Jobs\SendPushNotificationJob;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class PushNotificationTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected Gym $gym;

    protected function setUp(): void
    {
        parent::setUp();

        $this->gym = Gym::factory()->create();
        
        // Create an admin user and link to gym
        $this->admin = User::factory()->create([
            'gym_id' => $this->gym->id,
            'status' => 'active',
        ]);
        
        // Assign super-admin role if using Spatie (assumed from overview)
        // $this->admin->assignRole('super-admin'); 
    }

    /**
     * Test index page access.
     */
    public function test_admin_can_view_push_notifications_list(): void
    {
        $response = $this->actingAs($this->admin)
            ->get(route('admin.push-notifications.index'));

        $response->assertStatus(200);
        $response->assertSee('Push Notifications');
    }

    /**
     * Test composing a notification for "All Members".
     */
    public function test_admin_can_compose_broadcast_notification(): void
    {
        Bus::fake();

        $payload = [
            'title'     => 'Broadcast Test',
            'message'   => 'This is a test broadcast message.',
            'type'      => PushNotification::TYPE_GENERAL,
            'target'    => 'all',
            'send_type' => 'now',
        ];

        $response = $this->actingAs($this->admin)
            ->post(route('admin.push-notifications.store'), $payload);

        $response->assertRedirect(route('admin.push-notifications.index'));
        $this->assertDatabaseHas('push_notifications', [
            'title'   => 'Broadcast Test',
            'target'  => 'all',
            'status'  => 'pending',
        ]);

        Bus::assertDispatched(SendPushNotificationJob::class);
    }

    /**
     * Test composing a notification for "Specific Users" (Array to CSV check).
     */
    public function test_admin_can_compose_targeted_notification(): void
    {
        Bus::fake();

        $member1 = Member::factory()->create(['gym_id' => $this->gym->id]);
        $member2 = Member::factory()->create(['gym_id' => $this->gym->id]);

        $payload = [
            'title'           => 'Targeted Test',
            'message'         => 'Targeted message.',
            'type'            => PushNotification::TYPE_ALERT,
            'target'          => 'specific',
            'target_user_ids' => [$member1->id, $member2->id],
            'send_type'       => 'now',
        ];

        $response = $this->actingAs($this->admin)
            ->post(route('admin.push-notifications.store'), $payload);

        $response->assertSessionHasNoErrors();
        
        // Verify CSV storage
        $this->assertDatabaseHas('push_notifications', [
            'title'           => 'Targeted Test',
            'target_user_ids' => "{$member1->id},{$member2->id}",
        ]);

        Bus::assertDispatched(SendPushNotificationJob::class);
    }

    /**
     * Test scheduling a notification for the future.
     */
    public function test_admin_can_schedule_notification(): void
    {
        Bus::fake();

        $futureDate = now()->addDays(1)->format('Y-m-d\TH:i');

        $payload = [
            'title'        => 'Scheduled Test',
            'message'      => 'Scheduled message.',
            'type'         => PushNotification::TYPE_PROMOTIONAL,
            'target'       => 'all',
            'send_type'    => 'scheduled',
            'scheduled_at' => $futureDate,
        ];

        $response = $this->actingAs($this->admin)
            ->post(route('admin.push-notifications.store'), $payload);

        $this->assertDatabaseHas('push_notifications', [
            'title'  => 'Scheduled Test',
            'status' => 'scheduled',
        ]);

        Bus::assertNotDispatched(SendPushNotificationJob::class);
    }

    /**
     * Test Simulation Mode in NotificationDispatchService.
     */
    public function test_simulation_mode_logs_content_correctly(): void
    {
        Log::shouldReceive('info')
            ->once()
            ->withArgs(fn($message) => str_contains($message, '[SIMULATION]'));

        $notification = PushNotification::factory()->create([
            'gym_id' => $this->gym->id,
            'status' => 'pending',
        ]);

        $service = app(\App\Services\NotificationDispatchService::class);
        $result = $service->dispatch($notification);

        $this->assertArrayHasKey('sent', $result);
    }
}
