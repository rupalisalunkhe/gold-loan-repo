<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SchemeLoanValueRate extends Model
{
    protected $table = 'scheme_loan_value_rates';
    const GRADE_24K = 'A';
    const GRADE_22K = 'B';
    const GRADE_20K = 'C';
    const GRADE_18K = 'D';

    protected $fillable = [
        'scheme_id',
        'grade',
        'loan_value_percent',
        'rate_per_gram',
    ];

    protected $casts = [
        'grade' => 'string',
        'loan_value_percent' => 'decimal:2',
        'rate_per_gram' => 'decimal:2',
    ];

    public $timestamps = false;

    public static function getGradeLabel(string $grade): string
    {
        return match ($grade) {
            self::GRADE_24K => '24K (99.9%)',
            self::GRADE_22K => '22K (91.67%)',
            self::GRADE_20K => '20K (83.33%)',
            self::GRADE_18K => '18K (75%)',
            default => $grade,
        };
    }

    public function getPurityLabelAttribute(): string
    {
        return self::getGradeLabel($this->grade);
    }

    public function scheme(): BelongsTo
    {
        return $this->belongsTo(GoldLoanScheme::class, 'scheme_id');
    }

    public function scopeForGrade($query, string $grade)
    {
        return $query->where('grade', strtoupper($grade));
    }
}
