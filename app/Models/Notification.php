<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = [
        'lead_id',
        'type',
        'status',
        'response',
    ];

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }
}
