<?php

namespace App\Imports;

use App\Models\SchoolContact;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;

class SchoolContactsImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure
{
    use SkipsFailures;

    public function model(array $row)
    {
        return new SchoolContact([
            'school_id'     => $row['school_id'],
            'address'       => $row['address'],
            'city'          => $row['city'],
            'district_id'   => $row['district_id'],
            'state_id'      => $row['state_id'],
            'pincode'       => $row['pincode'],
            'contact'       => $row['contact'],
            'alt_contact'   => $row['alt_contact'],
            'email'         => $row['email'],
            'is_subscribe'  => $row['is_subscribe'],
            'fb'            => $row['fb'],
            'insta'         => $row['insta'],
            'twitter'       => $row['twitter'],
            'linkedin'      => $row['linkedin'],
            'lattitude'     => $row['lattitude'],
            'longitude'     => $row['longitude'],
        ]);
    }

    public function rules(): array 
    {
        return [
            'school_id'     => 'required|max:255',
            'address'       => 'nullable|max:255',
            'city'          => 'nullable|max:255',
            'district_id'   => 'nullable|max:255',
            'state_id'      => 'nullable|max:255',
            'pincode'       => 'nullable|max:6',
            'contact'       => 'nullable|max:255',
            'alt_contact'   => 'nullable|max:255',
            'email'         => 'nullable|max:255',
            'is_subscribe'  => 'nullable|max:255',
            'fb'            => 'nullable|max:255',
            'insta'         => 'nullable|max:255',
            'twitter'       => 'nullable|max:255',
            'linkedin'      => 'nullable|max:255',
            'lattitude'     => 'nullable|max:255',
            'longitude'     => 'nullable|max:255',
        ];
    }
}
