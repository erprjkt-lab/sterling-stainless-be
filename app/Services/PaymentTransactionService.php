<?php

namespace App\Services;

use App\Models\PaymentTransaction;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

class PaymentTransactionService
{
    public function list(array $filters): LengthAwarePaginator
    {
        $query = PaymentTransaction::query();

        if (! empty($filters['search'] ?? null)) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('payment_from', 'like', "%{$search}%")
                    ->orWhere('payment_to', 'like', "%{$search}%")
                    ->orWhere('reference_no', 'like', "%{$search}%");
            });
        }

        if (! empty($filters['payment_method'] ?? null)) {
            $query->where('payment_method', $filters['payment_method']);
        }

        if (! empty($filters['payment_status'] ?? null)) {
            $query->where('payment_status', $filters['payment_status']);
        }

        if (! empty($filters['from_date'] ?? null)) {
            $query->whereDate('transaction_date', '>=', $filters['from_date']);
        }

        if (! empty($filters['to_date'] ?? null)) {
            $query->whereDate('transaction_date', '<=', $filters['to_date']);
        }

        $sortBy = in_array($filters['sort_by'] ?? null, ['transaction_date', 'amount', 'created_at'], true)
            ? $filters['sort_by']
            : 'transaction_date';
        $sortDir = ($filters['sort_dir'] ?? null) === 'asc' ? 'asc' : 'desc';

        return $query->orderBy($sortBy, $sortDir)
            ->orderByDesc('id')
            ->paginate($filters['per_page'] ?? 15);
    }

    public function find(int $id): PaymentTransaction
    {
        return PaymentTransaction::findOrFail($id);
    }

    public function create(array $data): PaymentTransaction
    {
        $data['created_by'] = Auth::id();
        $data['updated_by'] = Auth::id();

        return PaymentTransaction::create($data);
    }

    public function update(PaymentTransaction $paymentTransaction, array $data): PaymentTransaction
    {
        $data['updated_by'] = Auth::id();

        $paymentTransaction->update($data);

        return $paymentTransaction->fresh();
    }

    public function delete(PaymentTransaction $paymentTransaction): void
    {
        $paymentTransaction->delete();
    }
}
