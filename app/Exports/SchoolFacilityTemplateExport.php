<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SchoolFacilityTemplateExport implements FromArray, WithHeadings
{
    public function headings(): array
    {
        return [
            'school_id',
            'education',
            'classroom',
            'lab',
            'boarding',
            'sports',
            'arts',
            'digital',
            'food',
            'security',
            'medical',
            'infra',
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
                '10',
                '["Library"]',
                '["AV Class rooms"]',
                '["Laboratories","Computer Labs"]',
                '["Hostel"]',
                '["Play Area","Football","Athletics"]',
                '["Art","Dance","Music"]',
                '["AV Facilities","Wi-fi"]',
                '["Canteen"]',
                '["Boundary Wall","CCTV","Fire Extinguisher"]',
                '["Medical Facility","Medical Room or Clinic"]',
                '["Kids Play Area"]'
            ]
        ];
    }
}
