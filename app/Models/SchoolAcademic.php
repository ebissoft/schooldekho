<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolAcademic extends Model
{
    protected $fillable = [
        'school_id',
        'academic_year',
        'student_appear',
        'student_passed',
        'abv_nine_five',
        'abv_ninty',
        'abv_eighty',
    ];

    public function school()
    {
        return $this->belongsTo(School::class);
    }
}
