<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Medicine;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\Sale;
use App\Models\Staff;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $patientUser = User::firstOrCreate([
            'email' => 'test@example.com',
        ], [
            'name' => 'Mearl Chene',
            'username' => 'mearlchene',
            'password' => Hash::make('password123'),
            'phone' => '09120567129',
            'address' => 'Davao City',
            'status' => 'active',
        ]);

        $doctorUser = User::firstOrCreate([
            'email' => 'zalar@meditrack.test',
        ], [
            'name' => 'Dr. Zalar',
            'username' => 'drzalar',
            'password' => Hash::make('password123'),
            'phone' => '09171234567',
            'address' => 'Davao Medical Center',
            'status' => 'active',
        ]);

        $staffUser = User::firstOrCreate([
            'email' => 'anna.reyes@meditrack.test',
        ], [
            'name' => 'Anna Reyes',
            'username' => 'annareyes',
            'password' => Hash::make('password123'),
            'phone' => '09175551234',
            'address' => 'MediTrack Pharmacy',
            'status' => 'active',
        ]);

        $mearlStaffUser = User::firstOrCreate([
            'email' => 'mearl@staff.com',
        ], [
            'name' => 'Mearl Staff',
            'username' => 'mearlstaff',
            'password' => Hash::make('password123'),
            'phone' => '09123456789',
            'address' => 'MediTrack Pharmacy',
            'status' => 'active',
        ]);

        $patient = Patient::firstOrCreate([
            'user_id' => $patientUser->user_id,
        ], [
            'blood_type' => 'O+',
            'gender' => 'Female',
            'birth_date' => '2007-02-14',
            'civil_status' => 'Single',
            'allergies' => 'Fur/Fake gold',
            'existing_conditions' => 'Asthma',
            'height' => 157.48,
            'weight' => 37.00,
        ]);

        $doctor = Doctor::firstOrCreate([
            'user_id' => $doctorUser->user_id,
        ], [
            'license_no' => 'LIC-PH-2025-004',
            'specialization' => 'General Medicine',
        ]);

        $staff = Staff::firstOrCreate([
            'user_id' => $staffUser->user_id,
        ], [
            'position' => 'Pharmacy Staff',
        ]);

        $mearlStaff = Staff::firstOrCreate([
            'user_id' => $mearlStaffUser->user_id,
        ], [
            'position' => 'Pharmacy Staff',
        ]);

        $paracetamol = Medicine::create([
            'medicine_name' => 'Paracetamol 500mg',
            'category' => 'Analgesic',
            'price' => 25.00,
            'stock_qty' => 120,
            'expiry_date' => '2027-12-31',
        ]);

        $amoxicillin = Medicine::create([
            'medicine_name' => 'Amoxicillin 250mg',
            'category' => 'Antibiotic',
            'price' => 90.00,
            'stock_qty' => 80,
            'expiry_date' => '2027-09-30',
        ]);

        $vitaminC = Medicine::create([
            'medicine_name' => 'Vitamin C 500mg',
            'category' => 'Supplement',
            'price' => 12.00,
            'stock_qty' => 140,
            'expiry_date' => '2028-04-30',
        ]);

        Appointment::insert([
            [
                'patient_id' => $patient->patient_id,
                'doctor_id' => $doctor->doctor_id,
                'appointment_date' => '2026-04-10',
                'preferred_time' => '10:00:00',
                'appointment_type' => 'Check-up',
                'reason' => 'Monthly follow-up consultation',
                'status' => 'approved',
            ],
            [
                'patient_id' => $patient->patient_id,
                'doctor_id' => $doctor->doctor_id,
                'appointment_date' => '2026-03-21',
                'preferred_time' => '08:00:00',
                'appointment_type' => 'Follow up',
                'reason' => 'Review medication progress',
                'status' => 'pending',
            ],
            [
                'patient_id' => $patient->patient_id,
                'doctor_id' => $doctor->doctor_id,
                'appointment_date' => '2026-03-13',
                'preferred_time' => '15:00:00',
                'appointment_type' => 'General Check',
                'reason' => 'General wellness assessment',
                'status' => 'completed',
            ],
            [
                'patient_id' => $patient->patient_id,
                'doctor_id' => $doctor->doctor_id,
                'appointment_date' => '2026-02-25',
                'preferred_time' => '17:00:00',
                'appointment_type' => 'Check-up',
                'reason' => 'Asthma symptom monitoring',
                'status' => 'completed',
            ],
        ]);

        $prescriptionOne = Prescription::create([
            'patient_id' => $patient->patient_id,
            'doctor_id' => $doctor->doctor_id,
            'prescription_date' => '2026-03-21',
            'status' => 'active',
        ]);

        $prescriptionOne->details()->createMany([
            [
                'medicine_id' => $paracetamol->medicine_id,
                'quantity' => 20,
                'instructions' => '500 mg * Take after meals',
            ],
            [
                'medicine_id' => $amoxicillin->medicine_id,
                'quantity' => 21,
                'instructions' => '250 mg * Take 3 times a day',
            ],
        ]);

        $prescriptionTwo = Prescription::create([
            'patient_id' => $patient->patient_id,
            'doctor_id' => $doctor->doctor_id,
            'prescription_date' => '2026-02-10',
            'status' => 'active',
        ]);

        $prescriptionTwo->details()->createMany([
            [
                'medicine_id' => $vitaminC->medicine_id,
                'quantity' => 10,
                'instructions' => '500 mg * Once daily after breakfast',
            ],
        ]);

        $saleOne = Sale::create([
            'patient_id' => $patient->patient_id,
            'staff_id' => $staff->staff_id,
            'sale_date' => '2026-03-21 09:30:00',
            'total_amount' => 305.00,
        ]);

        $saleOne->details()->createMany([
            [
                'medicine_id' => $paracetamol->medicine_id,
                'quantity' => 5,
                'price' => 25.00,
                'subtotal' => 125.00,
            ],
            [
                'medicine_id' => $amoxicillin->medicine_id,
                'quantity' => 2,
                'price' => 90.00,
                'subtotal' => 180.00,
            ],
        ]);

        $saleTwo = Sale::create([
            'patient_id' => $patient->patient_id,
            'staff_id' => $staff->staff_id,
            'sale_date' => '2026-03-21 16:15:00',
            'total_amount' => 320.00,
        ]);

        $saleTwo->details()->createMany([
            [
                'medicine_id' => $amoxicillin->medicine_id,
                'quantity' => 3,
                'price' => 90.00,
                'subtotal' => 270.00,
            ],
            [
                'medicine_id' => $vitaminC->medicine_id,
                'quantity' => 4,
                'price' => 12.50,
                'subtotal' => 50.00,
            ],
        ]);
    }
}
