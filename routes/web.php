<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\PatientPortalController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [PatientPortalController::class, 'dashboard'])->name('dashboard');
    Route::get('/patient/appointments', [PatientPortalController::class, 'appointments'])->name('patient.appointments');
    Route::post('/patient/appointments', [PatientPortalController::class, 'storeAppointment'])->name('patient.appointments.store');
    Route::patch('/patient/appointments/{appointment}', [PatientPortalController::class, 'updateAppointment'])->name('patient.appointments.update');
    Route::post('/patient/appointments/{appointment}/cancel', [PatientPortalController::class, 'cancelAppointment'])->name('patient.appointments.cancel');
    Route::get('/patient/prescriptions', [PatientPortalController::class, 'prescriptions'])->name('patient.prescriptions');
    Route::get('/patient/medical-records', [PatientPortalController::class, 'medicalRecords'])->name('patient.medical-records');
    Route::get('/patient/profile', [PatientPortalController::class, 'profile'])->name('patient.profile');
    Route::patch('/patient/profile', [PatientPortalController::class, 'updateProfile'])->name('patient.profile.update');
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});
