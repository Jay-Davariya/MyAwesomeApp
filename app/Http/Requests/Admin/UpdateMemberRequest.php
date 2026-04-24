<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'              => ['required', 'string', 'max:255'],
            'phone'             => ['required', 'string', Rule::unique('members')->ignore($this->route('member'))],
            'email'             => ['nullable', 'email', Rule::unique('members')->ignore($this->route('member'))],
            'photo'             => ['nullable', 'string'],
            'plan_id'           => ['required', 'exists:plans,id'],
            'start_date'        => ['required', 'date'],
            'status'            => ['required', 'in:active,expired'],
            'address'           => ['nullable', 'string'],
            'emergency_contact' => ['nullable', 'string', 'max:255'],
        ];
    }
}
