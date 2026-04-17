<?php

namespace App\Imports;

use App\Models\SchoolFee;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;

class SchoolFeesImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure
{
    use SkipsFailures;

    public function model(array $row)
    {
        return new SchoolFee([
            'school_id'         => $row['school_id'],
            'pre_nursery'       => $row['pre_nursery'],
            'nursery'           => $row['nursery'],
            'lkg'               => $row['lkg'],
            'ukg'               => $row['ukg'],
            'kg'                => $row['kg'],
            'class_one'         => $row['class_one'],
            'class_two'         => $row['class_two'],
            'class_three'       => $row['class_three'],
            'class_four'        => $row['class_four'],
            'class_five'        => $row['class_five'],
            'class_six'         => $row['class_six'],
            'class_seven'       => $row['class_seven'],
            'class_eight'       => $row['class_eight'],
            'class_nine'        => $row['class_nine'],
            'class_ten'         => $row['class_ten'],
            'class_eleven'      => $row['class_eleven'],
            'class_twelve'      => $row['class_twelve'],
            'is_public'         => $row['is_public'],
        ]);
    }

    public function rules(): array
    {
        return [
            'school_id'         => 'required|integer',
            'pre_nursery'       => 'nullable|max:255',
            'nursery'           => 'nullable|max:255',
            'lkg'               => 'nullable|max:255',
            'ukg'               => 'nullable|max:255',
            'kg'                => 'nullable|max:255',
            'class_one'         => 'nullable|max:255',
            'class_two'         => 'nullable|max:255',
            'class_three'       => 'nullable|max:255',
            'class_four'        => 'nullable|max:255',
            'class_five'        => 'nullable|max:255',
            'class_six'         => 'nullable|max:255',
            'class_seven'       => 'nullable|max:255',
            'class_eight'       => 'nullable|max:255',
            'class_nine'        => 'nullable|max:255',
            'class_ten'         => 'nullable|max:255',
            'class_eleven'      => 'nullable|max:255',
            'class_twelve'      => 'nullable|max:255',
            'is_public'         => 'nullable|max:10',
        ];
    }
}
