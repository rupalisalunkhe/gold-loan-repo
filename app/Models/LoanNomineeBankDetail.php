<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoanNomineeBankDetail extends Model
{
    protected $fillable = [
        'loan_id', 'nominee_name', 'nominee_mobile',
        'bank_name', 'bank_account_no', 'bank_ifsc', 'bank_branch'
    ];
}