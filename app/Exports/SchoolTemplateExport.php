<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SchoolTemplateExport implements FromArray, WithHeadings
{
    /**
     * Define the headers for the template.
     */
    public function headings(): array
    {
        return [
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
    }

    /**
     * Return an empty array or a single row of sample data.
     */
    public function array(): array
    {
        return [
            // Optional: Add a sample row of data here
            [
                'Example School Name', 
                'logo.png', 
                'About the school...', 
                'John Doe', 
                'Principal', 
                'pic.jpg', 
                'Message...', 
                'Private', 
                '1', 
                'REG12345', 
                '1', 
                'CBSE', 
                '1', 
                '0', 
                '0', 
                '1', 
                '0', 
                '1', 
                '0', 
                '1', 
                'yes',
                'Primary',            
                'Yes', 
                'Finals'
            ]
        ];
    }
}

