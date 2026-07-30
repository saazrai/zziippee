<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class UpdatePasswordRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $rules = [
            'password' => ['required', Password::defaults(), 'confirmed'],
        ];

        // OAuth-only accounts don't know their (randomly generated) password yet —
        // don't ask them to confirm a credential they can never have. See
        // User::hasUsablePassword().
        if ($this->user()->hasUsablePassword()) {
            $rules['current_password'] = ['required', 'current_password'];
        }

        return $rules;
    }
}
