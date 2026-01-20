<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerBank extends Model
{
    protected $fillable = [
        'customer_id',
        'customer_name',
        'bank_name',
        'account_no',
        'ifsc_code',
        'branch',
        'is_current',
        'effective_from',
        'changed_by_user_id',
        'bank_address',
        'customer_name'
    ];
}
