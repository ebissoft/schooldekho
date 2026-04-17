<?php

namespace App\Imports;

use App\Models\School;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;

class SchoolImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure, SkipsOnError
{
    use SkipsFailures, SkipsErrors; 

    public function model(array $row)
    {
        return new School([
            'name'                  => $row['name'],
            'slug'                  => Str::slug($row['name']),
            'school_logo'           => $row['school_logo'],
            'about'                 => $row['about'],
            'principal_name'        => $row['principal_name'],
            'principal_designation' => $row['principal_designation'],
            'principal_pic'         => $row['principal_pic'],
            'principal_desk'        => $row['principal_desk'],
            'school_type'           => $row['school_type'],
            'school_medium_id'      => $row['school_medium_id'],
            'registration_no'       => $row['registration_no'],
            'status'                => $row['status'],
            'board'                 => $row['board'],
            'user_id'               => $row['user_id'],
            'view_count'            => $row['view_count'],
            'is_claimed'            => $row['is_claimed'],
            'is_verify'             => $row['is_verify'],
            'is_mou'                => $row['is_mou'],
            'is_admission'          => $row['is_admission'],
            'is_trending'           => $row['is_trending'],
            'is_complete'           => $row['is_complete'],
            'category'              => $row['category'],
            'affiliated'            => $row['affiliated'],
            'exam'                  => $row['exam'],
        ]);
    }

    public function rules(): array
    {
        return [
            'name'                      => 'required|string|max:255',
            'school_logo'               => 'nullable|string|max:255',
            'about'                     => 'nullable|string',
            'principal_name'            => 'nullable|string|max:255',
            'principal_designation'     => 'nullable|string|max:255',
            'principal_pic'             => 'nullable|max:255',
            'principal_desk'            => 'nullable|string',
            'school_type'               => 'nullable|max:255',
            'school_medium_id'          => 'nullable|max:255',
            'registration_no'           => 'required|unique:schools,registration_no',
            'status'                    => 'nullable|max:255',
            'board'                     => 'nullable|max:255',
            'user_id'                   => 'integer',
            'view_count'                => 'nullable|integer',
            'is_claimed'                => 'nullable|max:255',
            'is_verify'                 => 'nullable|integer',
            'is_mou'                    => 'nullable|integer',
            'is_admission'              => 'nullable|integer',
            'is_trending'               => 'nullable|integer',
            'is_complete'               => 'nullable|max:4',
            'category'                  => 'nullable|max:255',
            'affiliated'                => 'nullable|max:255',
            'exam'                      => 'nullable|max:255',
        ];
    }

    public function uniqueBy()
    {
        return 'registration_no';
    }
}
