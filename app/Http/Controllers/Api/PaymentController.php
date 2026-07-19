<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\VerifyPaymentRequest;
use App\Services\PaymentVerificationService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;

class PaymentController extends Controller
{
    public function __construct(
        protected PaymentVerificationService $verificationService,
    ) {}

    /**
     * Verify a client-returned payment (Razorpay signature or Stripe intent) and complete the order.
     */
    public function verify(VerifyPaymentRequest $request): JsonResponse
    {
        $validated = $request->validated();

        try {
            $payment = $this->verificationService->verifyAndConfirm(
                $request->user(),
                $validated
            );
        } catch (ModelNotFoundException $e) {
            return response()->json(['success' => false, 'message' => 'Payment not found.'], 404);
        } catch (AuthorizationException $e) {
            return response()->json(['success' => false, 'message' => 'Unauthorized.'], 403);
        } catch (\Exception $e) {
            $message = $e instanceof \InvalidArgumentException ? 'Invalid payment.' : 'Verification failed.';

            return response()->json(['success' => false, 'message' => $message], 422);
        }

        return response()->json([
            'success' => true,
            'order' => $payment->order->fresh()->load(['items', 'payment']),
        ]);
    }
}
