<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PaymentTransaction extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'payment_transactions';

    protected $fillable = [
        'transaction_date',
        'payment_from',
        'payment_to',
        'amount',
        'payment_method',
        'payment_status',
        'reference_no',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'transaction_date' => 'date:Y-m-d',
        'amount' => 'decimal:2',
    ];

    public const PAYMENT_METHODS = ['cash', 'upi', 'cheque', 'bank_transfer', 'card', 'other'];

    public const PAYMENT_STATUSES = ['pending', 'completed', 'failed', 'cancelled'];
}
