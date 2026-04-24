<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StorePermissionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create permissions');
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:125', 'unique:permissions,name'],
        ];
    }
}
