<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerKycDocument extends Model
{
    protected $fillable = [
        'customer_id',
        'document_type',
        'file_path',
        'file_name',
        'uploaded_by_user_id',
        'verified',
        'notes',
        'expiry_date',
        'version',
        'is_current',
    ];

    // If you're setting created_at manually
    public $timestamps = false;

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}