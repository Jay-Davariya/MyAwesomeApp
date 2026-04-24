<div style="font-family: sans-serif; padding: 20px; color: #333;">
    <h1 style="color: #4f46e5;">Membership Reminder</h1>
    <p>Hi {{ $member->name }},</p>
    <p>This is a friendly reminder from <strong>{{ config('app.name') }}</strong>.</p>
    <p>Your gym membership is scheduled to expire on <strong>{{ $member->end_date->format('l, F jS, Y') }}</strong>.</p>
    <p>To avoid any disruption to your fitness routine, please visit us to renew your plan.</p>
    <br>
    <p>Stay fit,</p>
    <p>The Gym Team</p>
</div>
