<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FraudAttempt extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'ip_address',
        'reason',
        'details',
        'detected_at',
    ];

    protected $casts = [
        'details' => 'array',
        'detected_at' => 'datetime',
    ];
}
