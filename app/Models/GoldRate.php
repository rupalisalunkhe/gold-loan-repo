<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GoldRate extends Model
{
    protected $fillable = [
        'caret', 'rate_per_gram', 'rate_date', 'source', 'created_by','is_active'
    ];

    protected $casts = [
        'rate_date' => 'date',
        'rate_per_gram' => 'decimal:2',
    ];

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}