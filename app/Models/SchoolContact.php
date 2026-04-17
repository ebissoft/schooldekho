<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolContact extends Model
{
    protected $fillable = [
        'school_id',
        'address',
        'city',
        'district_id',
        'state_id',
        'pincode',
        'contact',
        'alt_contact',
        'email',
        'is_subscribe',
        'fb',
        'insta',
        'twitter',
        'linkedin',
        'lattitude',
       'longitude',
    ];

    public function school()
    {
        return $this->belongsTo(School::class);
    }
}
