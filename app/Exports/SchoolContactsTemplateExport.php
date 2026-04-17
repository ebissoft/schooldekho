<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SchoolContactsTemplateExport implements FromArray, WithHeadings
{
    public function headings(): array
    {
        return [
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
    }

    /**
     * Return an empty array or a single row of sample data.
     */
    public function array(): array
    {
        return [
            // Optional: Add a sample row of data here
            [
                '1', 
                'Address of school', 
                'Kolkata', 
                '1', 
                '1', 
                '999999', 
                '7980134867', 
                '12345689712', 
                '003sabyasachi@gmail.com', 
                '1', 
                'www.facebook.com/groups/loretoentally', 
                'https://www.instagram.com/accounts/login/?next=/loretodharamtala/', 
                'https://twitter.com/ShSsiliguri/', 
                'https://www.linkedin.com/company/centralmodernschool', 
                '26.726549253847104', 
                '88.36115482681916'
            ]
        ];
    }
}
