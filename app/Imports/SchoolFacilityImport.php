<?php

namespace App\Imports;

use App\Models\SchoolFacility;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;

class SchoolFacilityImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure
{
    use SkipsFailures;

    public function model(array $row)
    {
        return new SchoolFacility([
            'school_id'         => $row['school_id'],
            'education'         => $row['education'],
            'classroom'         => $row['classroom'],
            'lab'               => $row['lab'],
            'boarding'          => $row['boarding'],
            'sports'            => $row['sports'],
            'arts'              => $row['arts'],
            'digital'           => $row['digital'],
            'food'              => $row['food'],
            'security'          => $row['security'],
            'medical'           => $row['medical'],
            'infra'             => $row['infra'],
        ]);
    }

    public function rules(): array
    {
        return [
            'school_id'         => 'required|integer',
            'education'         => 'nullable|max:255',
            'classroom'         => 'nullable|max:255',
            'lab'               => 'nullable|max:255',
            'boarding'          => 'nullable|max:255',
            'sports'            => 'nullable|max:255',
            'arts'              => 'nullable|max:255',
            'digital'           => 'nullable|max:255',
            'food'              => 'nullable|max:255',
            'security'          => 'nullable|max:255',
            'medical'           => 'nullable|max:255',
            'infra'             => 'nullable|max:255',
        ];
    }
}
