<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolHour extends Model
{
    protected $fillable = [
        'mon',
        'tue',
        'wed',
        'thu',
        'fri',
        'sat',
        'sun',
        'school_id',
    ];

    public function school()
    {
        return $this->belongsTo(School::class);
    }
}


