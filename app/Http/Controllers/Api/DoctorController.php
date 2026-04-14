<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class DoctorController extends Controller
{
    public function index(): JsonResponse
    {
        $doctors = Doctor::with(['user'])
            ->orderBy('doctor_id')
            ->paginate(15);

        return response()->json($doctors);
    }

    public function store(Request $request): JsonResponse
    {
        $doctor = Doctor::create($this->validatedData($request));

        return response()->json($doctor->load($this->relations()), 201);
    }

    public function show(Doctor $doctor): JsonResponse
    {
        return response()->json($doctor->load($this->relations()));
    }

    public function update(Request $request, Doctor $doctor): JsonResponse
    {
        $doctor->update($this->validatedData($request, $doctor));

        return response()->json($doctor->fresh()->load($this->relations()));
    }

    public function destroy(Doctor $doctor): Response
    {
        $doctor->delete();

        return response()->noContent();
    }

    private function validatedData(Request $request, ?Doctor $doctor = null): array
    {
        return $request->validate([
            'user_id' => [
                $doctor ? 'sometimes' : 'required',
                'integer',
                Rule::exists('users', 'user_id'),
                Rule::unique('doctors', 'user_id')->ignore($doctor?->doctor_id, 'doctor_id'),
            ],
            'license_no' => [
                $doctor ? 'sometimes' : 'required',
                'string',
                'max:255',
                Rule::unique('doctors', 'license_no')->ignore($doctor?->doctor_id, 'doctor_id'),
            ],
            'specialization' => [$doctor ? 'sometimes' : 'required', 'string', 'max:255'],
        ]);
    }

    private function relations(): array
    {
        return [
            'user',
            'appointments.patient.user',
            'prescriptions.patient.user',
            'prescriptions.details.medicine',
        ];
    }
}
