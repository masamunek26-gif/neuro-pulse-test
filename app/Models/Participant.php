<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Participant extends Model
{
    protected $fillable = [
        'full_name',
        'is_vip_teacher',
        'score',
        'total',
        'time_spent',
    ];

    protected $casts = [
        'is_vip_teacher' => 'boolean',
        'score' => 'integer',
        'total' => 'integer',
    ];
}