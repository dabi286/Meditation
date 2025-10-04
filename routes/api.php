<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentRegistrationController;
use App\Http\Controllers\EmployeeRegistrationController;
use App\Http\Controllers\PEMasterListController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});


//Student
// Custom search endpoint (optional)
Route::get('students/search', [StudentRegistrationController::class, 'search'])->name('students.search');
// Student Registration API Routes
Route::apiResource('students', StudentRegistrationController::class);



//Faculty
// Custom search endpoint for employees
Route::get('employees/search', [EmployeeRegistrationController::class, 'search'])
    ->name('employees.search');

// Employee Registration API Routes
Route::apiResource('employees', EmployeeRegistrationController::class);

// PE Master List API Routes
Route::get('pe-master-list/search', [PEMasterListController::class, 'search'])->name('pe-master-list.search');
Route::get('pe-master-list/children', [PEMasterListController::class, 'getChildItems'])->name('pe-master-list.children');
Route::get('pe-master-list/main', [PEMasterListController::class, 'getMainItems'])->name('pe-master-list.main');
Route::apiResource('pe-master-list', PEMasterListController::class);

// PE Exam Type API Routes
Route::get('pe-exam-types/search', [App\Http\Controllers\PEExamTypeController::class, 'search'])->name('pe-exam-types.search');
Route::apiResource('pe-exam-types', App\Http\Controllers\PEExamTypeController::class);

//Lab Exam Type API Routes
Route::get('lab-exam-types/search', [App\Http\Controllers\LabExamTypeController::class, 'search'])->name('lab-exam-types.search');
Route::apiResource('lab-exam-types', App\Http\Controllers\LabExamTypeController::class);

//Dental Services API Routes
Route::get('dental-services-types/search', [App\Http\Controllers\DentalServicesTypeController::class, 'search'])->name('dental-services-types.search');
Route::apiResource('dental-services-types', App\Http\Controllers\DentalServicesTypeController::class);

//MedCert Purpose API Routes
Route::get('med-cert-purposes/search', [App\Http\Controllers\MedCertPurposeController::class, 'search'])->name('med-cert-purposes.search');
Route::apiResource('med-cert-purposes', App\Http\Controllers\MedCertPurposeController::class);


//Diagnosis/Complaints API Routes
Route::get('diagnosis-complaints/search', [App\Http\Controllers\DiagnosisComplaintsController::class, 'search'])->name('diagnosis-complaints.search');
Route::apiResource('diagnosis-complaints', App\Http\Controllers\DiagnosisComplaintsController::class);
