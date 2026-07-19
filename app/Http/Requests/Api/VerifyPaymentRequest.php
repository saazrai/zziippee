<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class VerifyPaymentRequest extends FormRequest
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
            'gateway' => 'required|string|in:razorpay,stripe',
            'gateway_order_id' => 'required_if:gateway,razorpay|nullable|string',
            'gateway_payment_id' => 'required|string',
            'gateway_signature' => 'required_if:gateway,razorpay|nullable|string',
        ];
    }
}
