<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyReportSetting extends Model
{
    protected $fillable = [
        'report_date',
        'cash_opening_balance',
        'bank_opening_balance',
        'custom_note',
    ];

    protected $casts = [
        'report_date' => 'date',
    ];
}
