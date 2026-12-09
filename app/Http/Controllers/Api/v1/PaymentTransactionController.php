<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Resources\PaymentTransactionResource;
use App\Models\PaymentTransaction;
use App\Services\PaymentTransactionService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PaymentTransactionController extends ApiController
{
    public function __construct(private PaymentTransactionService $paymentTransactionService)
    {
        $this->middleware('permission:read payment-transactions')->only(['index', 'show']);
        $this->middleware('permission:write payment-transactions')->only(['store']);
        $this->middleware('permission:modify payment-transactions')->only(['update']);
        $this->middleware('permission:delete payment-transactions')->only(['destroy']);
    }

    public function index(Request $request)
    {
        $paymentTransactions = $this->paymentTransactionService->list($request->all());

        return $this->paginated('Payment transactions retrieved', PaymentTransactionResource::collection($paymentTransactions), $paymentTransactions);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'transaction_date' => ['required', 'date'],
            'payment_from' => ['required', 'string', 'max:255'],
            'payment_to' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'payment_method' => ['required', 'string', Rule::in(PaymentTransaction::PAYMENT_METHODS)],
            'payment_status' => ['required', 'string', Rule::in(PaymentTransaction::PAYMENT_STATUSES)],
            'reference_no' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);

        $paymentTransaction = $this->paymentTransactionService->create($data);

        return $this->created('Payment transaction created', PaymentTransactionResource::make($paymentTransaction));
    }

    public function show(PaymentTransaction $paymentTransaction)
    {
        $paymentTransaction = $this->paymentTransactionService->find($paymentTransaction->id);

        return $this->success('Payment transaction retrieved', PaymentTransactionResource::make($paymentTransaction));
    }

    public function update(Request $request, PaymentTransaction $paymentTransaction)
    {
        $data = $request->validate([
            'transaction_date' => ['sometimes', 'required', 'date'],
            'payment_from' => ['sometimes', 'required', 'string', 'max:255'],
            'payment_to' => ['sometimes', 'required', 'string', 'max:255'],
            'amount' => ['sometimes', 'required', 'numeric', 'min:0.01'],
            'payment_method' => ['sometimes', 'required', 'string', Rule::in(PaymentTransaction::PAYMENT_METHODS)],
            'payment_status' => ['sometimes', 'required', 'string', Rule::in(PaymentTransaction::PAYMENT_STATUSES)],
            'reference_no' => ['sometimes', 'nullable', 'string', 'max:255'],
            'notes' => ['sometimes', 'nullable', 'string'],
        ]);

        $paymentTransaction = $this->paymentTransactionService->update($paymentTransaction, $data);

        return $this->success('Payment transaction updated', PaymentTransactionResource::make($paymentTransaction));
    }

    public function destroy(PaymentTransaction $paymentTransaction)
    {
        $this->paymentTransactionService->delete($paymentTransaction);

        return $this->success('Payment transaction deleted');
    }
}
