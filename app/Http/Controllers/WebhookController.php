<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessPaymentWebhookJob;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;
use Stripe\Webhook;

class WebhookController extends Controller
{
    public function razorpay(Request $request): Response
    {
        $body = $request->getContent();
        $signature = $request->header('X-Razorpay-Signature');
        $secret = config('services.razorpay.webhook_secret');

        if (! $this->verifyRazorpaySignature($body, $signature, (string) $secret)) {
            Log::warning('Razorpay webhook: signature mismatch.');

            return response('Unauthorized', 401);
        }

        $payload = json_decode($body, true) ?? [];
        $eventId = $payload['id'] ?? null;

        if ($eventId && Payment::where('webhook_event_id', $eventId)->exists()) {
            return response('Already processed', 200);
        }

        ProcessPaymentWebhookJob::dispatch('razorpay', $payload, $eventId);

        return response('OK', 200);
    }

    public function stripe(Request $request): Response
    {
        $body = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $secret = config('services.stripe.webhook_secret');

        try {
            $event = Webhook::constructEvent($body, (string) $sigHeader, (string) $secret);
        } catch (\Exception $e) {
            Log::warning('Stripe webhook: signature mismatch - '.$e->getMessage());

            return response('Unauthorized', 401);
        }

        if (Payment::where('webhook_event_id', $event->id)->exists()) {
            return response('Already processed', 200);
        }

        ProcessPaymentWebhookJob::dispatch('stripe', (array) $event, $event->id);

        return response('OK', 200);
    }

    private function verifyRazorpaySignature(string $body, ?string $signature, string $secret): bool
    {
        if (! $signature || $secret === '') {
            return false;
        }

        return hash_equals(hash_hmac('sha256', $body, $secret), $signature);
    }
}
