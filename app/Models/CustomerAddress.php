<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerAddress extends Model
{
    protected $fillable = [
        'customer_id',
        'address_type',
        'address',
        'is_current',
        'effective_from',
        'changed_by_user_id',
    ];
}
