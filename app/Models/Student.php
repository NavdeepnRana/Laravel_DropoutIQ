<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name',
        'age',
        'gender',
        'caste',
        'class',
        'section',
        'school_id',
        'enrollment_date',
        'family_income',
        'parent_education',
        'parent_occupation',
        'marks_percentage',
        'attendance_percentage',
        'status',
        'dropout_date',
        'dropout_reason',
        'risk_level',
        'remarks',
        'ai_risk_scorecard',
        'ai_scorecard_date',
        'email',
    ];

    protected $casts = [
        'age' => 'integer',
        'class' => 'integer',
        'school_id' => 'integer',
        'enrollment_date' => 'date',
        'dropout_date' => 'date',
        'family_income' => 'decimal:2',
        'marks_percentage' => 'decimal:2',
        'attendance_percentage' => 'decimal:2',
        'ai_risk_scorecard' => 'array',
        'ai_scorecard_date' => 'date',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function attendance(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }
}
