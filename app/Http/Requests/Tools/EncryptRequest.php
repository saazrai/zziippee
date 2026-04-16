<?php

namespace App\Http\Requests\Tools;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class EncryptRequest extends FormRequest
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
      * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
      */
    public function rules(): array
    {
         return [
             'plaintext' => 'required|string|max:10000',
             'public_key' => 'required|string',
             'padding_mode' => 'sometimes|in:OAEP,PKCS1',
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
             'plaintext.required' => 'Plaintext is required.',
             'plaintext.string' => 'Plaintext must be a string.',
             'plaintext.max' => 'Plaintext is too long. Maximum 10,000 characters allowed.',
             'public_key.required' => 'Public key is required.',
             'public_key.string' => 'Public key must be a string.',
             'padding_mode.in' => 'Padding mode must be either OAEP or PKCS1.',
         ];
     }

     /**
      * Handle a failed validation attempt.
      */
    protected function failedValidation(Validator $validator): void
    {
         // Validate public key format before processing
         $publicKey = $this->input('public_key');

         // Check if it looks like a PEM key
         if (!preg_match('/-----BEGIN\s+PUBLIC\s+KEY\s*-----/', $publicKey)) {
             $validator->errors()->add('public_key', 'Public key must be a valid PEM format key.');
             throw new HttpResponseException(response()->json([
                 'success' => false,
                 'message' => 'Validation failed',
                 'details' => $validator->errors(),
             ], 422));
         }

         // Check if it has the correct end marker
         if (!preg_match('/-----END\s+PUBLIC\s+KEY\s*-----/', $publicKey)) {
             $validator->errors()->add('public_key', 'Public key is missing the end marker.');
             throw new HttpResponseException(response()->json([
                 'success' => false,
                 'message' => 'Validation failed',
                 'details' => $validator->errors(),
             ], 422));
         }

         parent::failedValidation($validator);
     }
}
