<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

use App\Imports\SchoolImport;
use App\Exports\SchoolTemplateExport; // Import the export class

use App\Imports\SchoolAcademicImport;
use App\Exports\SchoolAcademicTemplateExport;

use App\Imports\SchoolContactsImport;
use App\Exports\SchoolContactsTemplateExport;

use App\Imports\SchoolFacilityImport;
use App\Exports\SchoolFacilityTemplateExport;

use App\Imports\SchoolFeesImport;
use App\Exports\SchoolFeesTemplateExport;

use App\Imports\SchoolHoursImport;
use App\Exports\SchoolHoursTemplateExport;


class SchoolController extends Controller
{
    public function index()
    {
        return view('schools.import');
    }

    // SCHOOL
    public function importSchool(Request $request) 
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:4096'
        ]);

        try {
            DB::beginTransaction();
            $import = new SchoolImport;
            Excel::import($import, $request->file(key: 'file'));
            DB::commit();
            if ($import->failures()->isNotEmpty()) {
                // Map failures to a simple array to avoid the "row() on array" error
                $failures = $import->failures()->map(function ($failure) {
                    return [
                        'row' => $failure->row(),
                        'errors' => $failure->errors(),
                    ];
                });
                return back()->with('failures', $failures);
            }

            return back()->with('success', 'Schools imported successfully!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error - Schools Import: ' . $e->getMessage());
        }
    }

    public function downloadTemplateSchool()
    {
        return Excel::download(new SchoolTemplateExport, 'school_import_template.xlsx');
    }

    // SCHOOL ACADEMIC
    public function importSchoolAcademic(Request $request) 
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:4096'
        ]);

        try {
            $import = new SchoolAcademicImport;
            Excel::import($import, $request->file(key: 'file'));

            if ($import->failures()->isNotEmpty()) {
                // Map failures to a simple array to avoid the "row() on array" error
                $failures = $import->failures()->map(function ($failure) {
                    return [
                        'row' => $failure->row(),
                        'errors' => $failure->errors(),
                    ];
                });
                return back()->with('failures', $failures);
            }

            return back()->with('success', 'School Academic successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Error during import: ' . $e->getMessage());
        }
    }
    
    public function downloadTemplateSchoolAcademic()
    {
        return Excel::download(new SchoolAcademicTemplateExport, 'school_academic_import_template.xlsx');
    }

    // SCHOOL CONTACTS
    public function importSchoolContacts(Request $request) 
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:4096'
        ]);

        try {
            $import = new SchoolContactsImport;
            Excel::import($import, $request->file(key: 'file'));

            if ($import->failures()->isNotEmpty()) {
                // Map failures to a simple array to avoid the "row() on array" error
                $failures = $import->failures()->map(function ($failure) {
                    return [
                        'row' => $failure->row(),
                        'errors' => $failure->errors(),
                    ];
                });
                return back()->with('failures', $failures);
            }

            return back()->with('success', 'School Contacts imported successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Error - School Contacts Import: ' . $e->getMessage());
        }
    }
    
    public function downloadTemplateSchoolContacts()
    {
        return Excel::download(new SchoolContactsTemplateExport, 'school_contacts_import_template.xlsx');
    }

    // SCHOOL FACILITY
    public function importSchoolFacility(Request $request) 
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:4096'
        ]);

        try {
            $import = new SchoolFacilityImport;
            Excel::import($import, $request->file(key: 'file'));

            if ($import->failures()->isNotEmpty()) {
                // Map failures to a simple array to avoid the "row() on array" error
                $failures = $import->failures()->map(function ($failure) {
                    return [
                        'row' => $failure->row(),
                        'errors' => $failure->errors(),
                    ];
                });
                return back()->with('failures', $failures);
            }

            return back()->with('success', 'School Facility imported successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Error - School Facility Import: ' . $e->getMessage());
        }
    }
    
    public function downloadTemplateSchoolFacility()
    {
        return Excel::download(new SchoolFacilityTemplateExport, 'school_facility_import_template.xlsx');
    }

    // SCHOOL FEES
    public function importSchoolFees(Request $request) 
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:4096'
        ]);

        try {
            $import = new SchoolFeesImport;
            Excel::import($import, $request->file(key: 'file'));

            if ($import->failures()->isNotEmpty()) {
                // Map failures to a simple array to avoid the "row() on array" error
                $failures = $import->failures()->map(function ($failure) {
                    return [
                        'row' => $failure->row(),
                        'errors' => $failure->errors(),
                    ];
                });
                return back()->with('failures', $failures);
            }

            return back()->with('success', 'School Fees imported successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Error - School Fees Import: ' . $e->getMessage());
        }
    }
    
    public function downloadTemplateSchoolFees()
    {
        return Excel::download(new SchoolFeesTemplateExport, 'school_fees_import_template.xlsx');
    }

    // SCHOOL HOURS
    public function importSchoolHours(Request $request) 
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:4096'
        ]);

        try {
            $import = new SchoolHoursImport;
            Excel::import($import, $request->file(key: 'file'));

            if ($import->failures()->isNotEmpty()) {
                // Map failures to a simple array to avoid the "row() on array" error
                $failures = $import->failures()->map(function ($failure) {
                    return [
                        'row' => $failure->row(),
                        'errors' => $failure->errors(),
                    ];
                });
                return back()->with('failures', $failures);
            }

            return back()->with('success', 'School Hours imported successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Error - School Hours Import: ' . $e->getMessage());
        }
    }
    
    public function downloadTemplateSchoolHours()
    {
        return Excel::download(new SchoolHoursTemplateExport, 'school_hours_import_template.xlsx');
    }
}
