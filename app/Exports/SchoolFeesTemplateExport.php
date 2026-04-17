<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SchoolFeesTemplateExport implements FromArray, WithHeadings
{
    public function headings(): array
    {
        return [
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
    }

    /**
     * Return an empty array or a single row of sample data.
     */
    public function array(): array
    {
        return [
            // Optional: Add a sample row of data here
            [
                '3',
                'NA,NA',
            	'32000,4920',
            	'32000,4920',
            	'32000,4920',
            	'NA,NA',
            	'32000,4920',
                '32000,4920',
                '32000,4920',
            	'32000,4920',
            	'32000,4920',
            	'32000,4920',
                '32000,4920',
            	'32000,4920',
            	'32000,4920',
            	'32000,4920',
            	'32000,4920',
            	'32000,4920',
            	'0',
            ]
        ];
    }
}
