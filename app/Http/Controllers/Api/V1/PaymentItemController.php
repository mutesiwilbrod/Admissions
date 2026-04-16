<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\PaymentItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PaymentItemController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(PaymentItem::paginate(15));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name'           => ['required', 'string', 'max:255'],
            'default_amount' => ['required', 'numeric', 'min:0'],
            'frequency'      => ['required', Rule::in(['ONCE', 'PER_SEMESTER', 'ANNUAL'])],
            'is_mandatory'   => ['boolean'],
        ]);

        $item = PaymentItem::create($data);

        return response()->json(['message' => 'Payment item created.', 'payment_item' => $item], 201);
    }

    public function show(PaymentItem $paymentItem): JsonResponse
    {
        return response()->json($paymentItem);
    }

    public function update(Request $request, PaymentItem $paymentItem): JsonResponse
    {
        $data = $request->validate([
            'name'           => ['sometimes', 'string', 'max:255'],
            'default_amount' => ['sometimes', 'numeric', 'min:0'],
            'frequency'      => ['sometimes', Rule::in(['ONCE', 'PER_SEMESTER', 'ANNUAL'])],
            'is_mandatory'   => ['boolean'],
        ]);

        $paymentItem->update($data);

        return response()->json(['message' => 'Payment item updated.', 'payment_item' => $paymentItem]);
    }

    public function destroy(PaymentItem $paymentItem): JsonResponse
    {
        $paymentItem->delete();

        return response()->json(['message' => 'Payment item deleted.']);
    }
}
