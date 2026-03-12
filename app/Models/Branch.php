<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    protected $fillable = [
        'name',
        'code',
        'address',
        'city',
        'state',
        'pincode',
        'phone',
        'email',
        'manager_id',
        'is_active',
        // Bank Details
        'bank_account_name',
        'bank_name',
        'bank_branch_name',
        'bank_account_no',
        'bank_ifsc_code',
        'bank_account_type'
    ];

    public function manager()
    {
        return $this->belongsTo(User::class, 'manager_id');
    }
}
