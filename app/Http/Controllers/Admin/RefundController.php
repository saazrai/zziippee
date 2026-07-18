<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Response;

class RefundController extends Controller
{
    public function __construct(
        protected OrderService $orderService
    ) {}

    /**
     * Display refund list
     */
    public function index(Request $request): Response
    {
        $perPage = $request->get('per_page', 20);
        $status = $request->get('status');
        $gateway = $request->get('gateway');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        $query = Payment::where('status', 'refunded')
            ->with(['order.user', 'order.items']);

        if ($gateway) {
            $query->where('payment_gateway', $gateway);
        }

        if ($startDate) {
            $query->whereDate('paid_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('paid_at', '<=', $endDate);
        }

        $refunds = $query->orderByDesc('paid_at')
            ->paginate($perPage)
            ->withQueryString();

        return inertia('admin/refund/Index', [
            'refunds' => $refunds,
            'filters' => [
                'gateway' => $gateway,
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
        ]);
    }

    /**
     * Get refund statistics
     *
     * @return array<string, mixed>
     */
    public function getStats(): array
    {
        return [
            'total_refunds' => Payment::where('status', 'refunded')->count(),
            'total_refunded_amount' => Payment::where('status', 'refunded')->sum('amount'),
            'by_gateway' => [
                'razorpay' => Payment::where('payment_gateway', 'razorpay')->where('status', 'refunded')->count(),
                'stripe' => Payment::where('payment_gateway', 'stripe')->where('status', 'refunded')->count(),
                'paypal' => Payment::where('payment_gateway', 'paypal')->where('status', 'refunded')->count(),
            ],
            'today' => [
                'count' => Payment::where('status', 'refunded')
                    ->whereDate('paid_at', today())
                    ->count(),
                'amount' => Payment::where('status', 'refunded')
                    ->whereDate('paid_at', today())
                    ->sum('amount'),
            ],
        ];
    }

    /**
     * Process a refund
     */
    public function process(Request $request, Payment $payment): JsonResponse
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:0.01', 'max:'.$payment->amount],
            'reason' => 'nullable|string|max:255',
        ]);

        $order = $payment->order;

        if (! $order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found',
            ], 404);
        }

        if ($payment->status === 'refunded') {
            return response()->json([
                'success' => false,
                'message' => 'Payment already refunded',
            ], 422);
        }

        try {
            $refundResult = $this->orderService->processRefund($order, (float) $validated['amount']);
            if (! $refundResult['success']) {
                return response()->json([
                    'success' => false,
                    'message' => $refundResult['message'] ?? 'Refund processing failed',
                ], 422);
            }

            return response()->json([
                'success' => true,
                'message' => 'Refund processed successfully',
                'refund' => $refundResult,
            ]);
        } catch (\Exception $e) {
            \Log::error('Refund processing failed', [
                'order_id' => $order->id,
                'payment_id' => $payment->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json(['success' => false, 'message' => 'An error occurred while processing refund'], 500);
        }
    }

    /**
     * Partial refund
     */
    public function partialRefund(Request $request, Payment $payment): JsonResponse
    {
        return $this->process($request, $payment);
    }

    /**
     * Full refund
     */
    public function fullRefund(Request $request, Payment $payment): JsonResponse
    {
        $request->merge(['amount' => $payment->amount]);

        return $this->process($request, $payment);
    }

    /**
     * Get eligible payments for refund
     */
    public function getEligiblePayments(Request $request): JsonResponse
    {
        $status = $request->get('status');
        $gateway = $request->get('gateway');

        $query = Payment::whereIn('status', ['paid', 'partial_refunded'])
            ->with(['order.user', 'order.items']);

        if ($gateway) {
            $query->where('payment_gateway', $gateway);
        }

        $payments = $query->orderByDesc('created_at')->get();

        return response()->json([
            'payments' => $payments,
        ]);
    }

    /**
     * Get refund history for a payment
     */
    public function getRefundHistory(Payment $payment): JsonResponse
    {
        $history = [];

        // Check if payment was refunded
        if ($payment->status === 'refunded') {
            $history[] = [
                'type' => 'refund',
                'amount' => $payment->amount,
                'status' => 'completed',
                'date' => $payment->paid_at,
                'details' => $payment->response_data['refund'] ?? [],
            ];
        }

        // Check for partial refunds from response data
        if (isset($payment->response_data['refunds'])) {
            foreach ($payment->response_data['refunds'] as $refund) {
                $history[] = [
                    'type' => 'partial_refund',
                    'amount' => $refund['amount'] / 100,
                    'status' => 'completed',
                    'date' => $refund['created_at'] ?? $payment->updated_at,
                    'details' => $refund,
                ];
            }
        }

        return response()->json([
            'history' => array_reverse($history),
        ]);
    }
}
