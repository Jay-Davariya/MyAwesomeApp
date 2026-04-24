<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;

class EnableTwoFactorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'password' => ['required', 'string'],
        ];
    }

    /**
     * Additional validation: confirm current password is correct.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if (! Hash::check($this->input('password'), $this->user()->password)) {
                $validator->errors()->add('password', 'The provided password is incorrect.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'password.required' => 'Please confirm your current password.',
        ];
    }
}
