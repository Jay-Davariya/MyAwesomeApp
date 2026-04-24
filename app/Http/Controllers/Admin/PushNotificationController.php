<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePushNotificationRequest;
use App\Http\Requests\Admin\UpdatePushNotificationRequest;
use App\Jobs\SendPushNotificationJob;
use App\Models\PushNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PushNotificationController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(PushNotification::class, 'push_notification');
    }

    /**
     * GET /admin/push-notifications
     */
    public function index(Request $request): View
    {
        $query = PushNotification::latest();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('message', 'like', "%{$search}%");
            });
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($type = $request->input('type')) {
            $query->where('type', $type);
        }

        $notifications = $query->paginate(10)->withQueryString();

        // Stats for dashboard cards
        $stats = [
            'total'     => PushNotification::count(),
            'sent'      => PushNotification::where('status', PushNotification::STATUS_SENT)->count(),
            'pending'   => PushNotification::where('status', PushNotification::STATUS_PENDING)->count(),
            'scheduled' => PushNotification::where('status', PushNotification::STATUS_SCHEDULED)->count(),
            'failed'    => PushNotification::where('status', PushNotification::STATUS_FAILED)->count(),
        ];

        return view('admin.push-notifications.index', compact('notifications', 'stats'));
    }

    /**
     * GET /admin/push-notifications/create
     */
    public function create(): View
    {
        $members = \App\Models\Member::all(['id', 'name']);
        return view('admin.push-notifications.create', compact('members'));
    }

    /**
     * POST /admin/push-notifications
     */
    public function store(StorePushNotificationRequest $request): RedirectResponse
    {
        $data = $request->validated();

        // Determine status and scheduled_at
        if ($data['send_type'] === 'scheduled') {
            $data['status']       = PushNotification::STATUS_SCHEDULED;
            $data['scheduled_at'] = $data['scheduled_at'];
        } else {
            $data['status']       = PushNotification::STATUS_PENDING;
            $data['scheduled_at'] = null;
        }

        // Convert target_user_ids array to string
        if (isset($data['target_user_ids']) && is_array($data['target_user_ids'])) {
            $data['target_user_ids'] = implode(',', $data['target_user_ids']);
        }

        unset($data['send_type']);

        $notification = PushNotification::create($data);

        // Dispatch immediately if "send now"
        if ($notification->status === PushNotification::STATUS_PENDING) {
            SendPushNotificationJob::dispatch($notification);
        }

        return redirect()
            ->route('admin.push-notifications.index')
            ->with('success', $notification->status === PushNotification::STATUS_PENDING
                ? 'Notification queued for immediate dispatch.'
                : 'Notification scheduled successfully.'
            );
    }

    /**
     * GET /admin/push-notifications/{pushNotification}
     */
    public function show(PushNotification $pushNotification): View
    {
        return view('admin.push-notifications.show', compact('pushNotification'));
    }

    /**
     * GET /admin/push-notifications/{pushNotification}/edit
     */
    public function edit(PushNotification $pushNotification): View
    {
        // Prevent editing already-sent notifications
        if ($pushNotification->status === PushNotification::STATUS_SENT) {
            return redirect()
                ->route('admin.push-notifications.index')
                ->with('error', 'Sent notifications cannot be edited.');
        }

        $members = \App\Models\Member::all(['id', 'name']);
        return view('admin.push-notifications.edit', compact('pushNotification', 'members'));
    }

    /**
     * PUT /admin/push-notifications/{pushNotification}
     */
    public function update(UpdatePushNotificationRequest $request, PushNotification $pushNotification): RedirectResponse
    {
        if ($pushNotification->status === PushNotification::STATUS_SENT) {
            return back()->with('error', 'Sent notifications cannot be edited.');
        }

        $data = $request->validated();

        if (isset($data['send_type'])) {
            if ($data['send_type'] === 'scheduled') {
                $data['status']       = PushNotification::STATUS_SCHEDULED;
            } else {
                $data['status']       = PushNotification::STATUS_PENDING;
                $data['scheduled_at'] = null;
            }
            unset($data['send_type']);
        }

        // Convert target_user_ids array to string
        if (isset($data['target_user_ids']) && is_array($data['target_user_ids'])) {
            $data['target_user_ids'] = implode(',', $data['target_user_ids']);
        }

        $pushNotification->update($data);

        // Re-dispatch if changed to "send now"
        if ($pushNotification->fresh()->status === PushNotification::STATUS_PENDING) {
            SendPushNotificationJob::dispatch($pushNotification->fresh());
        }

        return redirect()
            ->route('admin.push-notifications.index')
            ->with('success', 'Notification updated successfully.');
    }

    /**
     * DELETE /admin/push-notifications/{pushNotification}
     */
    public function destroy(PushNotification $pushNotification): RedirectResponse
    {
        $pushNotification->delete();

        return redirect()
            ->route('admin.push-notifications.index')
            ->with('success', 'Notification deleted successfully.');
    }

    /**
     * POST /admin/push-notifications/{pushNotification}/resend
     * Manually re-dispatch a failed notification.
     */
    public function resend(PushNotification $pushNotification): RedirectResponse
    {
        $this->authorize('resend', $pushNotification);

        if (! in_array($pushNotification->status, [PushNotification::STATUS_FAILED, PushNotification::STATUS_SCHEDULED])) {
            return back()->with('error', 'Only failed or scheduled notifications can be resent.');
        }

        $pushNotification->update(['status' => PushNotification::STATUS_PENDING]);
        SendPushNotificationJob::dispatch($pushNotification);

        return back()->with('success', 'Notification re-queued for dispatch.');
    }
}
