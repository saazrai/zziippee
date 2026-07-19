<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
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
            'product_ids' => 'required|array|min:1|distinct',
            'product_ids.*' => 'integer|exists:products,id,is_active,1',
            'product_price_ids' => 'required|array|min:1|distinct',
            'product_price_ids.*' => 'integer|exists:product_prices,id,is_active,1',
            'billing_details' => 'nullable|array',
            'billing_details.name' => 'nullable|string|max:255',
            'billing_details.email' => 'nullable|email|max:255',
            'gateway' => 'nullable|string|in:razorpay,stripe,paypal,free',
            'currency' => 'nullable|string|size:3',
        ];
    }
}
