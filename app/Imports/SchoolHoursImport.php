<?php

namespace App\Imports;

use App\Models\SchoolHour;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;

class SchoolHoursImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure
{
    use SkipsFailures;

    public function model(array $row)
    {
        return new SchoolHour([
            'mon'       => $row['mon'],
            'tue'       => $row['tue'],
            'wed'       => $row['wed'],
            'thu'       => $row['thu'],
            'fri'       => $row['fri'],
            'sat'       => $row['sat'],
            'sun'       => $row['sun'],
            'school_id' => $row['school_id'],
        ]);
    }

    public function rules(): array
    {
        return [
            'mon'       => 'nullable|max:255',
            'tue'       => 'nullable|max:255',
            'wed'       => 'nullable|max:255',
            'thu'       => 'nullable|max:255',
            'fri'       => 'nullable|max:255',
            'sat'       => 'nullable|max:255',
            'sun'       => 'nullable|max:255',
            'school_id' => 'required|integer',
        ];
    }
}
