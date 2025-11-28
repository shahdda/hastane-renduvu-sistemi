<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DoctorAvailableDate extends Model
{
    protected $fillable = [
        'doctor_id',
        'available_date',
        'start_time',
        'end_time',
        'session_duration',
        'is_active',
        'notes',
    ];

    protected $casts = [
        'available_date' => 'date',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
        'is_active' => 'boolean',
    ];

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

   
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

   
    public function scopeFuture($query)
    {
        return $query->where('available_date', '>=', today());
    }

   
    public function scopeForMonth($query, $year, $month)
    {
        return $query->whereYear('available_date', $year)
                     ->whereMonth('available_date', $month);
    }
}
