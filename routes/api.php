<?php

use App\Http\Controllers\Api\AppointmentController;
use App\Http\Controllers\Api\DoctorController;
use App\Http\Controllers\Api\MedicineController;
use App\Http\Controllers\Api\PatientController;
use App\Http\Controllers\Api\PrescriptionController;
use App\Http\Controllers\Api\SaleController;
use App\Http\Controllers\Api\StaffController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::apiResources([
    'users' => UserController::class,
    'patients' => PatientController::class,
    'doctors' => DoctorController::class,
    'staff' => StaffController::class,
    'medicines' => MedicineController::class,
    'appointments' => AppointmentController::class,
    'prescriptions' => PrescriptionController::class,
    'sales' => SaleController::class,
]);
