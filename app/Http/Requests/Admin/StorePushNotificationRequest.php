<?php

namespace App\Http\Requests\Admin;

use App\Models\PushNotification;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePushNotificationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'           => ['required', 'string', 'min:3', 'max:100'],
            'message'         => ['required', 'string', 'min:5', 'max:500'],
            'image_url'       => ['nullable', 'url', 'max:2048'],
            'type'            => ['required', Rule::in([
                PushNotification::TYPE_GENERAL,
                PushNotification::TYPE_PROMOTIONAL,
                PushNotification::TYPE_TRANSACTIONAL,
                PushNotification::TYPE_ALERT,
            ])],
            'target'          => ['required', Rule::in([
                PushNotification::TARGET_ALL,
                PushNotification::TARGET_SPECIFIC,
            ])],
            'target_user_ids' => ['nullable', 'array'],
            'target_user_ids.*' => ['exists:members,id'],
            'send_type'       => ['required', Rule::in(['now', 'scheduled'])],
            'scheduled_at'    => [
                'nullable',
                'required_if:send_type,scheduled',
                'date',
                'after:now',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'title.min'              => 'Title must be at least 3 characters.',
            'title.max'              => 'Title cannot exceed 100 characters.',
            'message.min'            => 'Message must be at least 5 characters.',
            'message.max'            => 'Message cannot exceed 500 characters.',
            'scheduled_at.required_if' => 'Scheduled date/time is required when sending later.',
            'scheduled_at.after'     => 'Scheduled time must be in the future.',
        ];
    }
}
