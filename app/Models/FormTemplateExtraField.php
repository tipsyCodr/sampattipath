<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormTemplateExtraField extends Model
{
    protected $fillable = [
        'plan_id',
        'label',
        'name',
        'type',
        'options',
        'is_required',
        'order',
    ];

    protected $casts = [
        'options' => 'array',
        'is_required' => 'boolean',
    ];

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }
}
