<?php

namespace App\Http\Requests\Auth;

use Illuminate\Contracts\Validation\ValidationRule;

class ApiRegisterUserRequest extends RegisterUserRequest
{
    /**
     * Get the validation rules that apply to the API registration request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'device_name' => ['nullable', 'string', 'max:255'],
        ]);
    }
}
