<?php

namespace Tests\Feature\Security;

use App\Helpers\PIIRedaction;
use App\Http\Services\PayPalGateway;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

// H-05 — PayPal gateway must apply PIIRedaction before persisting response_data

test('PIIRedaction helper is imported in PayPalGateway', function () {
    $reflection = new \ReflectionClass(PayPalGateway::class);
    $source = file_get_contents($reflection->getFileName());

    expect($source)->toContain('use App\Helpers\PIIRedaction;');
});

test('PIIRedaction::redactNestedData is called on both response_data assignments', function () {
    $reflection = new \ReflectionClass(PayPalGateway::class);
    $source = file_get_contents($reflection->getFileName());

    $matches = substr_count($source, 'PIIRedaction::redactNestedData(');
    expect($matches)->toBeGreaterThanOrEqual(2);
});

test('PIIRedaction removes sensitive payer keys from PayPal response', function () {
    $paypalResponse = [
        'id' => 'ORDER-123',
        'status' => 'COMPLETED',
        'payer' => [
            'name' => ['given_name' => 'John', 'surname' => 'Doe'],
            'email_address' => 'john.doe@example.com',
            'payer_id' => 'PAYERID123',
        ],
        'purchase_units' => [
            [
                'amount' => ['value' => '99.00', 'currency_code' => 'USD'],
                'shipping' => [
                    'address' => [
                        'address_line_1' => '123 Main St',
                        'city' => 'New York',
                    ],
                ],
            ],
        ],
    ];

    $piiKeys = ['email_address', 'given_name', 'surname', 'name', 'payer_id', 'address_line_1', 'address_line_2'];
    $redacted = PIIRedaction::redactNestedData($paypalResponse, $piiKeys);

    // PII fields should be redacted; structural fields must remain
    expect($redacted)->toHaveKey('id');
    expect($redacted)->toHaveKey('status');

    $encoded = json_encode($redacted);
    expect($encoded)->not->toContain('john.doe@example.com');
    expect($encoded)->not->toContain('John');
    expect($encoded)->not->toContain('123 Main St');
});

test('PIIRedaction handles empty array gracefully', function () {
    $result = PIIRedaction::redactNestedData([], ['email_address']);
    expect($result)->toBe([]);
});
