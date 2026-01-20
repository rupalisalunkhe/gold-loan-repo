<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerNominee extends Model
{
    protected $fillable = [
        'customer_id',
        'nominee_name',
        'relationship',
        'age',
        'nominee_dob',
        'mobile',
        'is_current',
        'effective_from',
        'changed_by_user_id',
    ];
}
