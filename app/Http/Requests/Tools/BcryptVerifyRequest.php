<?php

namespace App\Http\Requests\Tools;

use Illuminate\Foundation\Http\FormRequest;

class BcryptVerifyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'password' => ['required', 'string', 'max:72'],
            'hash' => ['required', 'string', 'regex:/^\$2[ayb]\$\d{2}\$.{53}$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'hash.regex' => 'The hash must be a valid bcrypt hash (starting with $2y$, $2a$, or $2b$).',
        ];
    }
}
