<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SchoolHoursTemplateExport implements  FromArray, WithHeadings
{
    public function headings(): array
    {
        return [
            'mon',
            'tue',
            'wed',
            'thu',
            'fri',
            'sat',
            'sun',
            'school_id',
        ];
    }
    
    /**
     * Return an empty array or a single row of sample data.
     */
    public function array(): array
    {        return [
            // Optional: Add a sample row of data here
            [
                '["08:00","20:00"]',
                '["08:00","20:00"]',
                '["08:00","20:00"]',
                '["08:00","20:00"]',
                '["08:00","20:00"]',
                '[null,null]',
                '[null,null]',
                '3',
            ]
        ];
    }
}
