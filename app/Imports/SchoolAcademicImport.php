<?php

namespace App\Imports;

use App\Models\SchoolAcademic;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;

class SchoolAcademicImport implements  ToModel, WithHeadingRow, WithValidation, SkipsOnFailure
{
    use SkipsFailures;

    public function model(array $row)
    {
        return new SchoolAcademic([
            'school_id'         => $row['school_id'],
            'academic_year'     => $row['academic_year'],
            'student_appear'    => $row['student_appear'],
            'student_passed'    => $row['student_passed'],
            'abv_nine_five'     => $row['abv_nine_five'],
            'abv_ninty'         => $row['abv_ninty'],
            'abv_eighty'        => $row['abv_eighty'],
        ]);
    }

    public function rules(): array
    {
        return [
            'school_id'         => 'required|integer',
            'academic_year'     => 'nullable|max:255',
            'student_appear'    => 'nullable|max:255',
            'student_passed'    => 'nullable|max:255',
            'abv_nine_five'     => 'nullable|max:255',
            'abv_ninty'         => 'nullable|max:255',
            'abv_eighty'        => 'nullable|max:255',
        ];
    }
}


