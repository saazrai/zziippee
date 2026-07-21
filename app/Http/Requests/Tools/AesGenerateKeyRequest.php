<?php

namespace App\Http\Requests\Tools;

use Illuminate\Foundation\Http\FormRequest;

class AesGenerateKeyRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules for key generation.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'key_size' => 'required|integer|in:128,192,256',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     */
    public function attributes(): array
    {
        return [
            'key_size' => 'key size',
        ];
    }
}
