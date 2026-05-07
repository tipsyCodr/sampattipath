<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Solution extends Model
{
    protected $fillable = [
        'name',
        'slug',
    ];

    public function plans()
    {
        return $this->hasMany(Plan::class);
    }

    public function leads()
    {
        return $this->hasMany(Lead::class);
    }
}
