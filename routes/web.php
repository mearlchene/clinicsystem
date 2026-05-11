<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DoctorPortalController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PatientPortalController;
use App\Http\Controllers\StaffPortalController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthenticatedSessionController::class, 'create']);

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
    Route::get('/register', [AuthenticatedSessionController::class, 'createRegister'])->name('register');
    Route::post('/register', [AuthenticatedSessionController::class, 'storeRegister'])->name('register.store');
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

    Route::get('/doctor/dashboard', [DoctorPortalController::class, 'dashboard'])->name('doctor.dashboard');
    Route::get('/doctor/appointments', [DoctorPortalController::class, 'appointments'])->name('doctor.appointments');
    Route::get('/doctor/appointments/{appointment}/open', [DoctorPortalController::class, 'openAppointmentNotification'])->name('doctor.appointments.open');
    Route::patch('/doctor/appointments/{appointment}/approve', [DoctorPortalController::class, 'approveAppointment'])->name('doctor.appointments.approve');
    Route::post('/doctor/appointments/{appointment}/cancel', [DoctorPortalController::class, 'cancelAppointment'])->name('doctor.appointments.cancel');
    Route::get('/doctor/prescriptions', [DoctorPortalController::class, 'prescriptions'])->name('doctor.prescriptions');
    Route::get('/doctor/prescriptions/{prescription}', [DoctorPortalController::class, 'prescriptionView'])->name('doctor.prescription.view');
    Route::post('/doctor/prescriptions', [DoctorPortalController::class, 'storePrescription'])->name('doctor.prescriptions.store');
    Route::get('/doctor/prescriptions/{prescription}/open', [DoctorPortalController::class, 'openPrescriptionNotification'])->name('doctor.prescriptions.open');
    Route::get('/doctor/new-prescription', [DoctorPortalController::class, 'newPrescription'])->name('doctor.new-prescription');
    Route::get('/doctor/profile', [DoctorPortalController::class, 'profile'])->name('doctor.profile');

    Route::get('/staff/dashboard', [StaffPortalController::class, 'dashboard'])->name('staff.dashboard');
    Route::get('/staff/process-sales', [StaffPortalController::class, 'processSales'])->name('staff.process-sales');
    Route::post('/staff/process-sales', [StaffPortalController::class, 'storeSale'])->name('staff.process-sales.store');
    Route::get('/staff/sales-record', [StaffPortalController::class, 'salesRecord'])->name('staff.sales-record');
    Route::get('/staff/sales/{sale}', [StaffPortalController::class, 'saleView'])->name('staff.sale.view');
    Route::get('/staff/medicine-inventory', [StaffPortalController::class, 'medicineInventory'])->name('staff.medicine-inventory');
    Route::post('/staff/medicine-inventory', [StaffPortalController::class, 'storeMedicine'])->name('staff.medicine.store');
    Route::patch('/staff/medicine-inventory/{medicine}', [StaffPortalController::class, 'updateMedicineStock'])->name('staff.medicine.update-stock');
    Route::get('/staff/prescriptions', [StaffPortalController::class, 'prescriptions'])->name('staff.prescriptions');
    Route::get('/staff/prescriptions/{prescription}', [StaffPortalController::class, 'prescriptionView'])->name('staff.prescription.view');
    Route::patch('/staff/prescriptions/{prescription}', [StaffPortalController::class, 'updatePrescription'])->name('staff.prescription.update');
    Route::post('/staff/prescriptions/{prescription}/process', [StaffPortalController::class, 'processPrescription'])->name('staff.prescription.process');

    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});
