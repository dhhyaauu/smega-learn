<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolActivity extends Model
{
    protected $fillable = [
        'title',
        'description',
        'activity_date',
        'start_time',
        'end_time',
        'location',
        'participants',
        'is_active',
    ];

    protected $casts = [
        'activity_date' => 'date',
        'is_active'     => 'boolean',
    ];
}
