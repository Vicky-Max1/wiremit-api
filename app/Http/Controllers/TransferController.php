<?php

namespace App\Http\Controllers;

use App\Http\Resources\TransferResource;
use App\Models\Customer;
use App\Models\Recipient;
use App\Models\Transfer;
use App\Services\TransferFeeCalculator;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class TransferController extends Controller
{
    public function store(Request $request, TransferFeeCalculator $feeCalculator): TransferResource|JsonResponse
    {
        try {
            $validated = $request->validate([
                'customerId' => ['required', 'integer', 'exists:customers,id'],
                'recipientId' => ['required', 'integer', 'exists:recipients,id'],
                'amount' => ['required', 'numeric', 'between:10,1000'],
            ]);
        } catch (ValidationException $exception) {
            return response()->json([
                'message' => 'Invalid transfer details.',
                'errors' => $exception->errors(),
            ], 400);
        }

        $recipient = Recipient::query()
            ->whereKey($validated['recipientId'])
            ->where('customer_id', $validated['customerId'])
            ->first();

        if ($recipient === null) {
            return response()->json([
                'message' => 'The recipient does not belong to this customer.',
            ], 400);
        }

        $amountCents = (int) round((float) $validated['amount'] * 100);
        $feeCents = $feeCalculator->calculateFeeCents($amountCents);

        $transfer = DB::transaction(fn (): Transfer => Transfer::query()->create([
            'customer_id' => $validated['customerId'],
            'recipient_id' => $recipient->id,
            'amount' => number_format($amountCents / 100, 2, '.', ''),
            'fee' => number_format($feeCents / 100, 2, '.', ''),
            'total' => number_format(($amountCents + $feeCents) / 100, 2, '.', ''),
            'status' => 'PENDING',
        ]));

        return (new TransferResource($transfer))
            ->response()
            ->setStatusCode(201);
    }

    public function show(int $id): TransferResource
    {
        $transfer = Transfer::query()->findOrFail($id);

        return new TransferResource($transfer);
    }

    public function cancel(int $id): TransferResource|JsonResponse
    {
        $transfer = Transfer::query()->findOrFail($id);

        if ($transfer->status !== 'PENDING') {
            return response()->json([
                'message' => 'Only pending transfers can be cancelled.',
            ], 409);
        }

        $transfer->update(['status' => 'CANCELLED']);

        return new TransferResource($transfer);
    }

    public function indexForCustomer(Request $request, int $customerId): JsonResponse
    {
        abort_unless(Customer::query()->whereKey($customerId)->exists(), 404);

        try {
            $validated = $request->validate([
                'status' => ['sometimes', 'string', Rule::in([
                    'PENDING',
                    'PAID',
                    'FAILED',
                    'CANCELLED',
                ])],
            ]);
        } catch (ValidationException $exception) {
            return response()->json([
                'message' => 'Invalid transfer filter.',
                'errors' => $exception->errors(),
            ], 400);
        }

        $transfers = Transfer::query()
            ->where('customer_id', $customerId)
            ->when(
                isset($validated['status']),
                fn ($query) => $query->where('status', $validated['status']),
            )
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        return TransferResource::collection($transfers)->response();
    }
}
