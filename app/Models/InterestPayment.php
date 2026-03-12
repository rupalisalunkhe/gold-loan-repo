<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InterestPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'loan_id',
        'transaction_type',
        'receipt_no',
        'payment_date',
        'payment_mode',
        'payment_cash',
        'payment_bank',
        'payment_others',
        'interest_amount',
        'pre_closing_amount',
        'principal_paid_amount',
        'renewal_amount',
        'waiver_amount',
        'total_amount_paid',
        'net_amount_paid',
        'pending_interest_amount',
        'bank_name',
        'transaction_ref',
        'days_paid',
        'total_days_due',
        'remaining_principal',
        'remarks',
        'created_by_user_id',
        'attachment',
        'customer_photo_at_closing',
        'gold_photo_at_closing',
    ];

    protected $casts = [
        'payment_date' => 'date',
        'interest_amount' => 'decimal:2',
        'pre_closing_amount' => 'decimal:2',
        'principal_paid_amount' => 'decimal:2',
        'renewal_amount' => 'decimal:2',
        'waiver_amount' => 'decimal:2',
        'total_amount_paid' => 'decimal:2',
        'net_amount_paid' => 'decimal:2',
        'pending_interest_amount' => 'decimal:2',
        'remaining_principal' => 'decimal:2',
    ];

    public function loan()
    {
        return $this->belongsTo(Loan::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }
}
