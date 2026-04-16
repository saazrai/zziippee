<?php

namespace App\Http\Requests\Tools;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class DecryptRequest extends FormRequest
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
             'ciphertext' => 'required|string|max:4096',
             'private_key' => 'required|string',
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
             'ciphertext.required' => 'Ciphertext is required.',
             'ciphertext.string' => 'Ciphertext must be a string.',
             'ciphertext.max' => 'Ciphertext is too long. Maximum 4,096 characters allowed.',
             'private_key.required' => 'Private key is required.',
             'private_key.string' => 'Private key must be a string.',
             'padding_mode.in' => 'Padding mode must be either OAEP or PKCS1.',
         ];
     }

     /**
      * Handle a failed validation attempt.
      */
    protected function failedValidation(Validator $validator): void
    {
         // Validate private key format before processing
         $privateKey = $this->input('private_key');

         // Check if it looks like a PEM key
         if (!preg_match('/-----BEGIN\s+(PRIVATE\s+)?KEY\s*-----/', $privateKey)) {
             $validator->errors()->add('private_key', 'Private key must be a valid PEM format key.');
             throw new HttpResponseException(response()->json([
                 'success' => false,
                 'message' => 'Validation failed',
                 'details' => $validator->errors(),
             ], 422));
         }

         // Check if it has the correct end marker
         if (!preg_match('/-----END\s+(PRIVATE\s+)?KEY\s*-----/', $privateKey)) {
             $validator->errors()->add('private_key', 'Private key is missing the end marker.');
             throw new HttpResponseException(response()->json([
                 'success' => false,
                 'message' => 'Validation failed',
                 'details' => $validator->errors(),
             ], 422));
         }

         parent::failedValidation($validator);
     }
}
