<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AiAnomaly extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'severity',
        'reference_id',
        'reference_type',
        'title',
        'description',
        'anomaly_score',
        'status',
        'resolution_notes',
        'resolved_by',
        'resolved_at',
    ];

    protected $casts = [
        'anomaly_score' => 'decimal:2',
        'resolved_at' => 'datetime',
    ];

    public function resolver()
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }
}

