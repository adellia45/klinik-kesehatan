<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\DiseaseController;
use App\Http\Controllers\OutpatientCareController;
use App\Http\Controllers\InpatientCareController;
use App\Http\Controllers\DashboardController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::delete('/dashboard/clear-data', [DashboardController::class, 'clearData'])->name('dashboard.clear');

Route::resource('doctors', DoctorController::class);
Route::resource('patients', PatientController::class);
Route::resource('diseases', DiseaseController::class);
Route::resource('outpatient-cares', OutpatientCareController::class);
Route::resource('inpatient-cares', InpatientCareController::class);
Route::resource('doctors', DoctorController::class);