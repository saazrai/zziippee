<?php

namespace App\Http\Requests\Tools;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class GenerateKeysRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'key_size' => 'required|integer|in:1024,2048,4096',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'key_size.required' => 'Key size is required.',
            'key_size.integer' => 'Key size must be a number.',
            'key_size.in' => 'Key size must be one of: 1024, 2048, or 4096 bits.',
        ];
    }
}
