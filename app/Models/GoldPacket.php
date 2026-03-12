<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GoldPacket extends Model
{
    protected $fillable = [
        'packet_no',
        'customer_id',
        'gross_weight',
        'net_weight',
        'no_of_items',
        'description',
        'valuation_amount',
        'status',
        'branch_id',
        'created_by_user_id',
        'packet_photo_path'
    ];

    protected $casts = [
        'description' => 'array'
    ];


    public function photos()
    {
        return $this->hasMany(GoldItemPhoto::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function loan()
    {
        return $this->hasOne(Loan::class, 'gold_packet_id')->latestOfMany();
    }
}
