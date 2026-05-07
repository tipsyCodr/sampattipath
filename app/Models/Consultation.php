<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    protected $fillable = [
        'name',
        'mobile',
        'email',
        'plan_type',
        'status',
        'data'
    ];

    protected $casts = [
        'data' => 'array'
    ];
}
