<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCourseRequest extends FormRequest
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
        */
    public function rules(): array
      {
          return [
              'name' => ['required', 'string', 'max:255'],
              'code' => ['required', 'string', 'max:50', 'unique:courses,code'],
              'description' => ['nullable', 'string', 'max:5000'],
              'short_description' => ['nullable', 'string', 'max:500'],
              'level_id' => ['nullable', 'exists:course_levels,id'],
              'domain_id' => ['required', 'exists:domains,id'],
              'vendor_id' => ['required', 'exists:vendors,id'],
              'is_active' => ['boolean'],
              'meta_title' => ['nullable', 'string', 'max:255'],
              'meta_description' => ['nullable', 'string', 'max:500'],
              'image_url' => ['nullable', 'url', 'max:2048'],
          ];
      }

     /**
        * Get custom attributes for validator errors.
        */
    public function attributes(): array
      {
          return [
               'name' => 'course name',
               'code' => 'course code',
               'description' => 'description',
               'level_id' => 'course level',
               'domain_id' => 'domain',
               'vendor_id' => 'vendor',
          ];
      }

     /**
        * Get custom messages for validator errors.
        */
    public function messages(): array
      {
          return [
               'code.unique' => 'The course code has already been taken.',
               'level_id.exists' => 'The selected course level is invalid.',
               'domain_id.exists' => 'The selected domain is invalid.',
               'vendor_id.exists' => 'The selected vendor is invalid.',
          ];
      }
}
