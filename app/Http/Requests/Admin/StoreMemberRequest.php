<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'              => ['required', 'string', 'max:255'],
            'phone'             => ['required', 'string', 'unique:members,phone'],
            'email'             => ['nullable', 'email', 'unique:members,email'],
            'photo'             => ['nullable', 'string'], // Placeholder for now, later file upload
            'plan_id'           => ['required', 'exists:plans,id'],
            'start_date'        => ['required', 'date'],
            'status'            => ['required', 'in:active,expired'],
            'address'           => ['nullable', 'string'],
            'emergency_contact' => ['nullable', 'string', 'max:255'],
        ];
    }
}
