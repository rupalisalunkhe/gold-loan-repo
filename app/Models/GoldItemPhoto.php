<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GoldItemPhoto extends Model
{
    protected $fillable = ['gold_packet_id', 'file_path'];
}