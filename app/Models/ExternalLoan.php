<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExternalLoan extends Model
{
    protected $fillable = [
        'external_loan_no',
        'bank_name',
        'loan_amount',
        'interest_rate',
        'loan_date',
        'duration_months',
        'status',
        'description',
        'created_by_user_id',
    ];

    protected $casts = [
        'loan_date' => 'date',
        'loan_amount' => 'decimal:2',
        'interest_rate' => 'decimal:2',
    ];

    public function packets()
    {
        return $this->belongsToMany(GoldPacket::class, 'external_loan_packets', 'external_loan_id', 'gold_packet_id')
                    ->withTimestamps();
    }

    public function interestPayments()
    {
        return $this->hasMany(ExternalLoanInterestPayment::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }
}
