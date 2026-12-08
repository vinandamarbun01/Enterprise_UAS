<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AiLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'prompt',
        'generated_sql',
        'response_summary',
        'execution_status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

