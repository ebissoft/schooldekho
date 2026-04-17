<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class School extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'school_logo',
        'about',
        'principal_name',
        'principal_designation',
        'principal_pic',
        'principal_desk',
        'school_type',
        'school_medium_id',
        'registration_no',
        'status',
        'board',
        'user_id',
        'view_count',
       'is_claimed',
       'is_verify',
       'is_mou',
       'is_admission',
       'is_trending',
       'is_complete',
        'category',
        'affiliated',
        'exam',
    ];

    public function academics()
    {
        return $this->hasMany(SchoolAcademic::class);
    }

    public function contacts()
    {
        return $this->hasMany(SchoolContact::class);
    }

    public function facility()
    {
        return $this->hasMany(SchoolFacility::class);
    }

    public function fees()
    {
        return $this->hasMany(SchoolFee::class);
    }
}
