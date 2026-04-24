<?php

namespace App\Http\Requests\Admin;

use App\Models\PushNotification;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePushNotificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'           => ['sometimes', 'required', 'string', 'min:3', 'max:100'],
            'message'         => ['sometimes', 'required', 'string', 'min:5', 'max:500'],
            'image_url'       => ['nullable', 'url', 'max:2048'],
            'type'            => ['sometimes', 'required', Rule::in([
                PushNotification::TYPE_GENERAL,
                PushNotification::TYPE_PROMOTIONAL,
                PushNotification::TYPE_TRANSACTIONAL,
                PushNotification::TYPE_ALERT,
            ])],
            'target'          => ['sometimes', 'required', Rule::in([
                PushNotification::TARGET_ALL,
                PushNotification::TARGET_SPECIFIC,
            ])],
            'target_user_ids' => ['nullable', 'array'],
            'target_user_ids.*' => ['exists:members,id'],
            'send_type'       => ['sometimes', 'required', Rule::in(['now', 'scheduled'])],
            'scheduled_at'    => [
                'nullable',
                'required_if:send_type,scheduled',
                'date',
                'after:now',
            ],
        ];
    }
}
