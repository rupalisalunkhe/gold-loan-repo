<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchemeInterestSlab extends Model
{
    protected $table = 'scheme_interest_slabs';

    protected $fillable = [
        'scheme_id',
        'days_from',
        'days_to',
        'penalty_percent',
        'interest_pm',
        'interest_pa',
    ];

    public function interestSlabs()
    {
        return $this->hasMany(SchemeInterestSlab::class, 'scheme_id', 'id');
    }
}
