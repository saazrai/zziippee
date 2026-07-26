<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Inertia\Response as InertiaResponse;
use Symfony\Component\HttpFoundation\HeaderUtils;

class PaymentTransactionController extends Controller
{
    /**
     * Display payment transactions list
     */
    public function index(Request $request): InertiaResponse
    {
        $perPage = $request->get('per_page', 20);
        $status = $request->get('status');
        $gateway = $request->get('gateway');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        $query = Payment::with(['order.user', 'order.items'])
            ->withTrashed();

        // Filter by status
        if ($status) {
            $query->where('status', $status);
        }

        // Filter by gateway
        if ($gateway) {
            $query->where('payment_gateway', $gateway);
        }

        // Filter by date range
        if ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        $transactions = $query->orderByDesc('created_at')
            ->paginate($perPage)
            ->withQueryString();

        return inertia('admin/payment-transaction/Index', [
            'transactions' => $transactions,
            'filters' => [
                'status' => $status,
                'gateway' => $gateway,
                'start_date' => $startDate,
                'end_date' => $endDate,
            ],
            'stats' => $this->getStats(),
        ]);
    }

    /**
     * Display single transaction details
     */
    public function show(Payment $payment): InertiaResponse
    {
        $payment->load(['order.user', 'order.items']);

        return inertia('admin/payment-transaction/Show', [
            'payment' => $payment,
        ]);
    }

    /**
     * Get transaction statistics
     *
     * @return array<string, mixed>
     */
    public function getStats(): array
    {
        return [
            'total_transactions' => Payment::onlyTrashed()->count(),
            'successful_transactions' => Payment::whereIn('status', ['captured', 'authorized', 'completed'])->count(),
            'failed_transactions' => Payment::where('status', 'failed')->count(),
            'pending_transactions' => Payment::whereIn('status', ['created', 'pending'])->count(),
            'refunded_transactions' => Payment::where('status', 'refunded')->count(),
            'total_amount' => Payment::onlyTrashed()->sum('amount'),
            'successful_amount' => Payment::whereIn('status', ['captured', 'authorized', 'completed'])->sum('amount'),
            'refunded_amount' => Payment::where('status', 'refunded')->sum('amount'),
            'by_gateway' => [
                'razorpay' => Payment::where('payment_gateway', 'razorpay')->count(),
                'stripe' => Payment::where('payment_gateway', 'stripe')->count(),
                'paypal' => Payment::where('payment_gateway', 'paypal')->count(),
            ],
            'today' => [
                'count' => Payment::whereDate('created_at', today())->count(),
                'amount' => Payment::whereDate('created_at', today())->sum('amount'),
            ],
        ];
    }

    /**
     * Get transactions for API
     */
    public function getTransactions(Request $request): JsonResponse
    {
        $perPage = $request->get('per_page', 20);
        $status = $request->get('status');
        $gateway = $request->get('gateway');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');

        $query = Payment::with(['order.user', 'order.items'])
            ->withTrashed();

        if ($status) {
            $query->where('status', $status);
        }

        if ($gateway) {
            $query->where('payment_gateway', $gateway);
        }

        if ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        $transactions = $query->orderByDesc('created_at')
            ->paginate($perPage);

        return response()->json([
            'transactions' => $transactions,
            'stats' => $this->getStats(),
        ]);
    }

    /**
     * Export transactions to CSV
     */
    public function export(Request $request): Response
    {
        $validated = $request->validate([
            'status' => 'nullable|string',
            'gateway' => 'nullable|string',
            'start_date' => 'nullable|date_format:Y-m-d',
            'end_date' => 'nullable|date_format:Y-m-d',
        ]);

        $status = $validated['status'] ?? null;
        $gateway = $validated['gateway'] ?? null;
        $startDate = $validated['start_date'] ?? null;
        $endDate = $validated['end_date'] ?? null;

        $query = Payment::with(['order.user', 'order.items'])
            ->withTrashed();

        if ($status) {
            $query->where('status', $status);
        }

        if ($gateway) {
            $query->where('payment_gateway', $gateway);
        }

        if ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        $transactions = $query->get();

        // Build CSV
        $csv = "Transaction ID,Order ID,Order Number,User,Email,Gateway,Amount,Currency,Status,Date\n";

        foreach ($transactions as $transaction) {
            $user = $transaction->order?->user;
            $csv .= "{$transaction->id},{$transaction->order_id},{$transaction->order?->order_number},{$user?->name},{$user?->email},{$transaction->payment_gateway},{$transaction->amount},{$transaction->currency_code},{$transaction->status->value},{$transaction->created_at}\n";
        }

        // ASVS V5.4.1/V5.4.2: Sanitize filename and use HeaderUtils for RFC 6266 compliance
        $filename = 'transactions';
        if ($startDate) {
            $filename .= "_{$startDate}";
        }
        if ($endDate) {
            $filename .= "_{$endDate}";
        }
        $filename .= '.csv';
        $disposition = HeaderUtils::makeDisposition(
            HeaderUtils::DISPOSITION_ATTACHMENT,
            $filename
        );

        return response($csv, 200)
            ->header('Content-Type', 'text/csv; charset=utf-8') // ASVS V4.1.1
            ->header('Content-Disposition', $disposition);
    }
}
