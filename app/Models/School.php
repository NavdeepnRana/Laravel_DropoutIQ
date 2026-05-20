<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class School extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'area_id',
        'address',
        'phone',
        'email',
        'principal_name',
        'total_capacity',
        'ai_risk_prediction',
        'ai_prediction_date',
    ];

    protected $casts = [
        'area_id' => 'integer',
        'total_capacity' => 'integer',
        'ai_risk_prediction' => 'array',
        'ai_prediction_date' => 'date',
    ];

    public function area(): BelongsTo
    {
        return $this->belongsTo(Area::class);
    }

    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
