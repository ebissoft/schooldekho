<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\SchoolImport;
use App\Exports\SchoolTemplateExport;

class SchoolAcademicController extends Controller
{
    public function import(Request $request) 
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:4096'
        ]);

        try {
            Excel::import(new SchoolAcademicImport, $request->file(key: 'file'));

            if ($import->failures()->isNotEmpty()) {
                return back()->with('failures', $import->failures());
            }

            return back()->with('success', 'Schools imported successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Error during import: ' . $e->getMessage());
        }
    }

    

    public function downloadTemplate()
    {
        return Excel::download(new SchoolAcademicTemplateExport, 'school_academic_import_template.xlsx');
    }
}
