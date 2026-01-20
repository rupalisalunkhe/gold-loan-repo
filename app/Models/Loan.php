<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    protected $fillable = [
        'application_no',
        'loan_no',
        'gold_packet_id',
        'customer_id',
        'created_by_user_id',
        'approved_by_user_id',
        'branch_id',
        'requested_amount',
        'loan_amount',
        'scheme',
        'duration_months',
        'interest_rate',
        'application_date',
        'loan_date',
        'status',
        'rejection_reason',
        'receipt_pdf_path',
        'branch_signatory_name',
        'payment_cash',
        'payment_bank',
        'payment_bank_name',
        'payment_transaction_ref',
        'payment_others',
        'processing_fee',
        'sanction_letter_path'
    ];

    // THIS IS THE FIX
    protected $casts = [
        'application_date' => 'datetime',
        'loan_date'        => 'date',     // or 'datetime' if you store time too
        'created_at'       => 'datetime',
        'updated_at'       => 'datetime',
    ];

    // Relationships...
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function goldPacket()
    {
        return $this->belongsTo(GoldPacket::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by_user_id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public function interestPayments()
    {
        return $this->hasMany(InterestPayment::class);
    }
    public function totalDaysPaid()
    {
        return (int) $this->interestPayments()->sum('days_paid');
    }

    public function totalDaysDue()
    {
        if (!$this->loan_date) {
            return 0;
        }

        return $this->loan_date->startOfDay()->diffInDays(now()->startOfDay());
    }

    public function pendingDays()
    {
        return max($this->totalDaysDue() - $this->totalDaysPaid(), 0);
    }
}
