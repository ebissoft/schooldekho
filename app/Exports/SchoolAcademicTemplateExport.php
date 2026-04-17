<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SchoolAcademicTemplateExport implements FromArray, WithHeadings
{
    /**
     * Define the headers for the template.
     */
    public function headings(): array
    {
        return [
            'school_id',
            'academic_year',
            'student_appear',
            'student_passed',
            'abv_nine_five',
            'abv_ninty',
            'abv_eighty',
        ];
    }

    /**
     * Return an empty array or a single row of sample data.
     */
    public function array(): array
    {
        return [
            // Optional: Add a sample row of data here
            ['18', '2018 (ICSE)', '145', '100', '4', '36', '50']
        ];
    }
}
