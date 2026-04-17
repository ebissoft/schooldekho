<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolFee extends Model
{
    protected $fillable = [
        'school_id',
        'pre_nursery',
        'nursery',
        'lkg',
        'ukg',
        'kg',
        'class_one',
        'class_two',
        'class_three',
        'class_four',
        'class_five',
        'class_six',
        'class_seven',
        'class_eight',
        'class_nine',
        'class_ten',
        'class_eleven',
        'class_twelve',
        'is_public',
    ];

    public function school()
    {
        return $this->belongsTo(School::class);
    }
}
