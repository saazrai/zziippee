<?php

namespace App\Http\Requests;

use App\Enums\EnrollmentStatus;
use Illuminate\Foundation\Http\FormRequest;

class UpdateEnrollmentRequest extends FormRequest
{
     /**
         * Determine if the user is authorized to make this request.
         */
    public function authorize(): bool
      {
          // In a real application, you would check permissions here
          return true;
      }

      /**
         * Get the validation rules that apply to the request.
         */
    public function rules(): array
      {
          return [
              'status' => ['required', 'in:' . implode(',', EnrollmentStatus::values())],
          ];
      }

      /**
         * Get custom attributes for validator errors.
         */
    public function attributes(): array
      {
          return [
              'status' => 'enrollment status',
          ];
      }

      /**
         * Get custom messages for validator errors.
         */
    public function messages(): array
      {
          return [
              'status.required' => 'Please select a status for the enrollment.',
              'status.in' => 'The selected status is invalid.',
          ];
      }
}
