<?php

namespace App\Http\Requests\Tools;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class AesDecryptRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
       */
    public function authorize(): bool
    {
         return true;
     }

    /**
     * Get the validation rules for decryption.
       */
    public function rules(): array
    {
         return [
             'ciphertext' => 'required|string|max:4096',
             'key' => 'required|string',
             'iv' => 'required|string',
             'key_size' => 'required|integer|in:128,192,256',
             'mode' => 'sometimes|in:CBC,ECB',
         ];
     }

     /**
       * Get custom attributes for validator errors.
       */
    public function attributes(): array
     {
         return [
             'ciphertext' => 'ciphertext',
             'key' => 'encryption key',
             'iv' => 'initialization vector',
             'key_size' => 'key size',
             'mode' => 'encryption mode',
          ];
      }

      /**
       * Custom validation logic for key and IV format.
       */
    protected function failedValidation(Validator $validator): void
      {
          // Additional validation for hex key and IV format
          $key = $this->input('key');
          $iv = $this->input('iv');
          $keySize = $this->input('key_size');

          // Validate key is valid hex and correct length
          $expectedKeyLength = match ($keySize) {
              128 => 32,  // 128 bits = 32 hex chars
              192 => 48,  // 192 bits = 48 hex chars
              256 => 64,  // 256 bits = 64 hex chars
              default => 32,
          };

          if (strlen($key) !== $expectedKeyLength || !preg_match('/^[0-9a-fA-F]+$/', $key)) {
              throw new HttpResponseException(response()->json([
                  'success' => false,
                  'message' => 'Validation failed',
                  'errors' => [
                      'key' => sprintf(
                          'Key must be a valid hexadecimal string of exactly %d characters for %d-bit encryption',
                          $expectedKeyLength,
                          $keySize
                      ),
                  ],
              ], 422));
          }

          // IV must be 32 hex chars (16 bytes) for CBC mode
          if (strlen($iv) !== 32 || !preg_match('/^[0-9a-fA-F]+$/', $iv)) {
              throw new HttpResponseException(response()->json([
                  'success' => false,
                  'message' => 'Validation failed',
                  'errors' => [
                      'iv' => 'IV must be a valid hexadecimal string of exactly 32 characters (16 bytes)',
                  ],
              ], 422));
          }

          // ECB mode warning
          if ($this->input('mode') === 'ECB') {
              session()->flash('ecb_warning', 'Warning: ECB mode is insecure and should only be used for educational purposes.');
          }

          parent::failedValidation($validator);
      }
}
