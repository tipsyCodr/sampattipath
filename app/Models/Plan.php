<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $fillable = [
        'solution_id',
        'name',
        'form_template_id',
        'key_points',
    ];
    public function formTemplate()
    {
        return $this->belongsTo(FormTemplate::class);
    }

    public function extraFields()
    {
        return $this->hasMany(FormTemplateExtraField::class);
    }

    public function solution()
    {
        return $this->belongsTo(Solution::class);
    }

    public function leads()
    {
        return $this->hasMany(Lead::class);
    }
}
