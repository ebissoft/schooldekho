<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SchoolController;

Route::get('/schools/import', [SchoolController::class, 'index'])->name('schools.import.index');

Route::post('/schools/import-school', [SchoolController::class, 'importSchool'])->name('schools.import.store');
Route::get('/schools/download-template-school', [SchoolController::class, 'downloadTemplateSchool'])->name('schools.download-template');

Route::post('/schools/import-school-academic', [SchoolController::class, 'importSchoolAcademic'])->name('schools-academic.import.store');
Route::get('/schools/download-template-academic', [SchoolController::class, 'downloadTemplateSchoolAcademic'])->name('schools-academic.download-template');

Route::post('/schools/import-school-contact', [SchoolController::class, 'importSchoolContacts'])->name('schools-contact.import.store');
Route::get('/schools/download-template-contact', [SchoolController::class, 'downloadTemplateSchoolContacts'])->name('schools-contact.download-template');

Route::post('/schools/import-school-facility', [SchoolController::class, 'importSchoolFacility'])->name('schools-facility.import.store');
Route::get('/schools/download-template-facility', [SchoolController::class, 'downloadTemplateSchoolFacility'])->name('schools-facility.download-template');

Route::post('/schools/import-school-fees', [SchoolController::class, 'importSchoolFees'])->name('schools-fees.import.store');
Route::get('/schools/download-template-fees', [SchoolController::class, 'downloadTemplateSchoolFees'])->name('schools-fees.download-template');

Route::post('/schools/import-school-hours', [SchoolController::class, 'importSchoolHours'])->name('schools-hours.import.store');
Route::get('/schools/download-template-hours', [SchoolController::class, 'downloadTemplateSchoolHours'])->name('schools-hours.download-template');


Route::get('/', function () {
    return view('welcome');
});
