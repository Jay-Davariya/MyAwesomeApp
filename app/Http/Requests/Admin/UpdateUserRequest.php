<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('edit users');
    }

    public function rules(): array
    {
        return [
            'name'              => ['required', 'string', 'max:255'],
            'email'             => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($this->route('user'))],
            'status'            => ['required', 'string', Rule::in(['active', 'inactive', 'suspended'])],
            'avatar'            => ['nullable', 'image', 'max:2048'],
            'password'          => ['nullable', 'confirmed', Password::defaults()],
            'roles'             => ['nullable', 'array'],
            'roles.*'           => ['string', 'exists:roles,name'],

            // Member-specific fields (linked)
            'phone'             => ['nullable', 'string', 'max:20'],
            'address'           => ['nullable', 'string'],
            'emergency_contact' => ['nullable', 'string'],
        ];
    }
}
