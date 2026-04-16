<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\StudentPayment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function confirm(Request $request): JsonResponse
    {
        $data = $request->validate([
            'payment_id'            => ['required', 'integer', 'exists:student_payments,id'],
            'transaction_reference' => ['required', 'string', 'max:255'],
        ]);

        $payment = StudentPayment::findOrFail($data['payment_id']);
        $payment->update([
            'is_confirmed'          => true,
            'transaction_reference' => $data['transaction_reference'],
        ]);

        return response()->json(['message' => 'Payment confirmed.', 'payment' => $payment]);
    }

    public function initiate(Request $request): JsonResponse
    {
        $request->validate([
            'payment_id'     => ['required', 'integer', 'exists:student_payments,id'],
            'payment_method' => ['required', 'in:MOBILE_MONEY,BANK'],
        ]);

        return response()->json([
            'message' => 'Payment initiation stub. Integrate with payment gateway.',
            'status'  => 'pending',
        ]);
    }

    public function webhook(Request $request): JsonResponse
    {
        return response()->json(['message' => 'Webhook received.', 'status' => 'ok']);
    }
}
