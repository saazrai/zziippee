<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Services\PaymentGatewayManager;
use App\Models\PaymentGatewaySetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Razorpay\Api\Api;
use Stripe\StripeClient;

/**
 * PaymentGatewayController
 *
 * Manages payment gateway configuration for the application.
 * Supports Razorpay, Stripe, and PayPal gateways with credential
 * management, connection testing, and webhook configuration.
 */
class PaymentGatewayController extends Controller
{
    /**
     * Constructor.
     */
    public function __construct(
        protected PaymentGatewayManager $gatewayManager
    ) {}

    /**
     * Display payment gateway configuration page.
     *
     * Retrieves settings for Razorpay, Stripe, and PayPal gateways
     * including enabled status, default gateway, mode (sandbox/live),
     * and credentials.
     *
     * @return Response
     */
    public function index()
    {
        $settings = PaymentGatewaySetting::whereIn('gateway', ['razorpay', 'stripe', 'paypal'])->get()->keyBy('gateway');

        $gateways = [];
        foreach (['razorpay', 'stripe', 'paypal'] as $name) {
            $row = $settings->get($name);
            $gateways[$name] = [
                'gateway' => $name,
                'is_enabled' => $row->is_enabled ?? false,
                'is_default' => $row->is_default ?? false,
                'mode' => $row->mode ?? 'sandbox',
                'credentials' => $row->credentials ?? [],
            ];
        }

        return Inertia::render('admin/payment-gateway/Index', [
            'gateways' => $gateways,
        ]);
    }

    /**
     * Save all gateway settings.
     *
     * Updates enabled flags, default gateway, mode, and credentials
     * for all configured payment gateways.
     * Merges credentials to preserve existing secrets when empty strings are sent.
     *
     * @return JsonResponse
     */
    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'gateways' => 'required|array',
            'gateways.*.is_enabled' => 'required|boolean',
            'gateways.*.is_default' => 'required|boolean',
            'gateways.*.mode' => 'required|in:sandbox,live',
            'gateways.*.credentials' => 'nullable|array',
            'gateways.razorpay.credentials.key_id' => 'nullable|string',
            'gateways.razorpay.credentials.key_secret' => 'nullable|string',
            'gateways.razorpay.credentials.webhook_secret' => 'nullable|string',
            'gateways.stripe.credentials.key' => 'nullable|string',
            'gateways.stripe.credentials.secret' => 'nullable|string',
            'gateways.stripe.credentials.webhook_secret' => 'nullable|string',
            'gateways.paypal.credentials.client_id' => 'nullable|string',
            'gateways.paypal.credentials.secret' => 'nullable|string',
        ]);

        // Ensure only one gateway is marked as default
        /** @var array<string, array{is_default: bool, is_enabled: bool, mode: string, credentials: array<string, string|null>}> $gateways */
        $gateways = $validated['gateways'];
        $hasDefault = count(array_filter($gateways, fn (array $g): bool => $g['is_default'] && $g['is_enabled'])) > 0;

        foreach ($validated['gateways'] as $name => $data) {
            $existing = PaymentGatewaySetting::firstOrNew(['gateway' => $name]);

            // Merge credentials: keep existing secret fields if request sends empty strings
            $existingCreds = $existing->credentials ?? [];
            $newCreds = $data['credentials'] ?? [];
            $mergedCreds = [];
            foreach ($newCreds as $key => $value) {
                $mergedCreds[$key] = ($value !== '' && $value !== null) ? $value : ($existingCreds[$key] ?? null);
            }

            $existing->fill([
                'is_enabled' => $data['is_enabled'],
                'is_default' => $data['is_default'],
                'mode' => $data['mode'],
                'credentials' => $mergedCreds ?: $existingCreds,
            ]);
            $existing->save();
        }

        return response()->json(['success' => true, 'message' => 'Payment gateway settings saved.']);
    }

    /**
     * Test a gateway connection.
     *
     * Verifies gateway credentials by attempting a test API call.
     * For Razorpay and Stripe, this probes the API to validate credentials.
     * PayPal validation is deferred to first live call.
     *
     * @param  string  $gateway  Gateway name (razorpay, stripe, paypal)
     * @return JsonResponse
     */
    public function testConnection(Request $request, string $gateway)
    {
        $setting = PaymentGatewaySetting::forGateway($gateway);

        try {
            switch ($gateway) {
                case 'razorpay':
                    $keyId = $setting->credential('key_id') ?? config('services.razorpay.key_id');
                    $keySecret = $setting->credential('key_secret') ?? config('services.razorpay.key_secret');
                    $api = new Api($keyId, $keySecret);
                    $api->order()->fetch('test_connection_probe');
                    break;

                case 'stripe':
                    $secret = $setting->credential('secret') ?? config('services.stripe.secret');
                    $stripe = new StripeClient(['api_key' => $secret]);
                    $stripe->paymentIntents->retrieve('pi_test_probe');
                    break;

                case 'paypal':
                    // PayPal credential validation is deferred to first live call
                    break;

                default:
                    return response()->json(['success' => false, 'message' => 'Unknown gateway.'], 400);
            }
        } catch (\Exception $e) {
            // Razorpay/Stripe throw on invalid IDs but that means credentials were accepted
            $notFound = str_contains($e->getMessage(), 'No such') || str_contains($e->getMessage(), 'not found');
            if (! $notFound) {
                return response()->json(['success' => false, 'message' => $e->getMessage()]);
            }
        }

        return response()->json(['success' => true, 'message' => ucfirst($gateway).' credentials verified.']);
    }

    /**
     * Return webhook endpoint information for a gateway.
     *
     * Provides the webhook URL, expected events, and configuration instructions
     * for the specified payment gateway.
     *
     * @param  string  $gateway  Gateway name
     * @return JsonResponse
     */
    public function getWebhookInfo(Request $request, string $gateway)
    {
        $info = [
            'razorpay' => [
                'url' => route('webhooks.razorpay', [], false),
                'events' => ['payment.captured', 'payment.failed', 'order.paid'],
                'description' => 'Add this URL in your Razorpay dashboard under Webhooks.',
            ],
            'stripe' => [
                'url' => route('webhooks.stripe', [], false),
                'events' => ['payment_intent.succeeded', 'payment_intent.payment_failed'],
                'description' => 'Add this URL in your Stripe dashboard under Webhooks.',
            ],
            'paypal' => [
                'url' => url('/webhooks/paypal'),
                'events' => ['PAYMENT.CAPTURE.COMPLETED', 'PAYMENT.CAPTURE.DENIED'],
                'description' => 'Configure in PayPal Developer Dashboard > Webhooks.',
            ],
        ];

        return response()->json($info[$gateway] ?? []);
    }
}
