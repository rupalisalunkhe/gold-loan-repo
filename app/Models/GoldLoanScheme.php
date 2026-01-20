<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GoldLoanScheme extends Model
{
    protected $fillable = [
        'scheme_name',
        'monthly_interest_rate',
        'min_interest_days',
        'tenure_type',
        'tenure_days',
        'part_payment_allowed',
        'part_release_allowed',
        'pre_closing_charge_percent',
        'gold_disbursement',
        'takeover_charge',
        'processing_fee_type',
        'processing_fee_value',
        'min_loan_amount',
        'max_loan_amount',
        'is_active'
    ];


    public function interestSlabs()
    {
        return $this->hasMany(SchemeInterestSlab::class, 'scheme_id', 'id');
    }
    public function loanValueRates()
    {
        return $this->hasMany(SchemeLoanValueRate::class, 'scheme_id');
    }
}
