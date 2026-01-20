<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExternalLoanInterestPayment extends Model
{
    protected $fillable = [
        'external_loan_id',
        'amount_paid',
        'payment_date',
        'payment_mode',
        'transaction_ref',
        'remarks',
        'created_by_user_id',
    ];

    protected $casts = [
        'payment_date' => 'date',
        'amount_paid' => 'decimal:2',
    ];

    public function externalLoan()
    {
        return $this->belongsTo(ExternalLoan::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }
}
