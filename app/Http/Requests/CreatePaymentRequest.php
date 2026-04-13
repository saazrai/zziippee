<?php

namespace App\Http\Requests;

use App\Enums\PaymentGateway;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreatePaymentRequest extends FormRequest
{
      /**
          * Determine if the user is authorized to make this request.
          */
    public function authorize(): bool
      {
          // In a real application, this would check if the user has an active cart/order
          return true;
      }

      /**
          * Get the validation rules that apply to the request.
          */
    public function rules(): array
      {
          return [
              'order_id' => ['required', 'exists:orders,id'],
              'payment_gateway' => ['required', Rule::in(PaymentGateway::values())],
              'amount' => ['required', 'numeric', 'min:0.01'],
              'currency_code' => ['required', 'string', 'max:10', 'in:USD,EUR,GBP,INR'],
              'payment_method' => ['required', 'string', 'max:50'],
              // Gateway-specific fields
              'razorpay_order_id' => ['nullable', 'string', 'max:255'],
              'razorpay_payment_id' => ['nullable', 'string', 'max:255'],
              'razorpay_signature' => ['nullable', 'string', 'max:500'],
               'stripe_payment_intent' => ['nullable', 'string', 'max:255'],
               'stripe_card_token' => ['nullable', 'string', 'max:255'],
               'paypal_order_id' => ['nullable', 'string', 'max:255'],
               'paypal_payment_id' => ['nullable', 'string', 'max:255'],
               // Billing details
               'billing_name' => ['nullable', 'string', 'max:255'],
               'billing_email' => ['nullable', 'email', 'max:255'],
               'billing_address' => ['nullable', 'string', 'max:500'],
               'billing_city' => ['nullable', 'string', 'max:100'],
               'billing_state' => ['nullable', 'string', 'max:100'],
               'billing_postal_code' => ['nullable', 'string', 'max:20'],
               'billing_country' => ['nullable', 'string', 'max:100'],
           ];
      }

      /**
          * Get custom attributes for validator errors.
          */
    public function attributes(): array
      {
          return [
               'order_id' => 'order',
               'payment_gateway' => 'payment gateway',
               'amount' => 'amount',
               'currency_code' => 'currency',
               'payment_method' => 'payment method',
               'billing_email' => 'billing email',
           ];
      }

      /**
          * Get custom messages for validator errors.
          */
    public function messages(): array
      {
          return [
               'order_id.required' => 'Please select an order to pay for.',
               'order_id.exists' => 'The selected order is invalid.',
               'payment_gateway.required' => 'Please select a payment method.',
               'payment_gateway.in' => 'The selected payment gateway is not supported.',
               'amount.required' => 'Payment amount is required.',
               'amount.min' => 'Payment amount must be at least 0.01.',
               'currency_code.required' => 'Currency code is required.',
               'currency_code.in' => 'The selected currency is not supported.',
               'billing_email.email' => 'Please enter a valid email address.',
           ];
      }

      /**
          * Prepare the data for validation.
          */
    protected function prepareForValidation(): void
      {
          // Normalize currency code to uppercase
          if ($this->has('currency_code')) {
              $this->merge(['currency_code' => strtoupper($this->currency_code)]);
          }

          // Normalize payment gateway to lowercase
          if ($this->has('payment_gateway')) {
              $this->merge(['payment_gateway' => strtolower($this->payment_gateway)]);
          }
      }
}
