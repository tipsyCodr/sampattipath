<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $fillable = [
        'solution_id',
        'plan_id',
        'name',
        'mobile',
        'email',
        'whatsapp',
        'pincode',
        'extra_data',
    ];

    protected $casts = [
        'extra_data' => 'array',
    ];

    // Relationships
    public function solution()
    {
        return $this->belongsTo(Solution::class);
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }
}
