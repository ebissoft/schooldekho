<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolFacility extends Model
{
    protected $fillable = [
        'school_id',
        'education',
        'classroom',
        'lab',
        'boarding',
        'sports',
        'arts',
        'digital',
        'food',
        'security',
        'medical',
        'infra',
    ];

    public function school()
    {
        return $this->belongsTo(School::class);
    }
}
