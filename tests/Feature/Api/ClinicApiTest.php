<?php

use App\Models\Doctor;
use App\Models\Medicine;
use App\Models\Patient;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class);

it('creates a prescription with detail rows', function () {
    /** @var \Tests\TestCase $this */
    $doctorUser = User::factory()->create();
    $patientUser = User::factory()->create();
    $medicine = Medicine::create([
        'medicine_name' => 'Amoxicillin',
        'category' => 'Antibiotic',
        'price' => 25.50,
        'stock_qty' => 50,
        'expiry_date' => '2027-12-31',
    ]);

    $doctor = Doctor::create([
        'user_id' => $doctorUser->user_id,
        'license_no' => 'LIC-1001',
        'specialization' => 'General Medicine',
    ]);

    $patient = Patient::create([
        'user_id' => $patientUser->user_id,
        'blood_type' => 'O+',
    ]);

    /** @var \Tests\TestCase $this */
    $response = $this->postJson('/api/prescriptions', [
        'patient_id' => $patient->patient_id,
        'doctor_id' => $doctor->doctor_id,
        'prescription_date' => '2026-04-10',
        'status' => 'active',
        'details' => [
            [
                'medicine_id' => $medicine->medicine_id,
                'quantity' => 2,
            ],
        ],
    ]);

    $response
        ->assertCreated()
        ->assertJsonPath('patient_id', $patient->patient_id)
        ->assertJsonPath('details.0.quantity', 2)
        ->assertJsonPath('details.0.medicine.medicine_id', $medicine->medicine_id);
});

it('creates a sale and updates medicine stock', function () {
    /** @var \Tests\TestCase $this */
    $patientUser = User::factory()->create();
    $staffUser = User::factory()->create();
    $medicine = Medicine::create([
        'medicine_name' => 'Paracetamol',
        'category' => 'Pain Relief',
        'price' => 10.00,
        'stock_qty' => 10,
        'expiry_date' => '2027-12-31',
    ]);

    $patient = Patient::create([
        'user_id' => $patientUser->user_id,
        'blood_type' => 'A+',
    ]);

    $staff = Staff::create([
        'user_id' => $staffUser->user_id,
        'position' => 'Cashier',
    ]);

    $response = $this->postJson('/api/sales', [
        'patient_id' => $patient->patient_id,
        'staff_id' => $staff->staff_id,
        'sale_date' => '2026-04-10 09:30:00',
        'details' => [
            [
                'medicine_id' => $medicine->medicine_id,
                'quantity' => 3,
            ],
        ],
    ]);

    $response
        ->assertCreated()
        ->assertJsonPath('total_amount', '30.00')
        ->assertJsonPath('details.0.price', '10.00')
        ->assertJsonPath('details.0.subtotal', '30.00');

    expect($medicine->fresh()->stock_qty)->toBe(7);
});
