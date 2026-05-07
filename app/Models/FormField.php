<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormField extends Model
{
    protected $fillable = [
        'form_template_id',
        'label',
        'name',            // unique key (e.g. "age", "gender")
        'type',            // text, number, select, radio, checkbox
        'options',         // JSON (for select, radio)
        'is_required',     // boolean
        'order',
    ];

    protected $casts = [
        'options' => 'array',
        'is_required' => 'boolean',
    ];

    public function formTemplate()
    {
        return $this->belongsTo(FormTemplate::class);
    }
}
