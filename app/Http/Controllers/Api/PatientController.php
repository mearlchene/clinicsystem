<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class PatientController extends Controller
{
    public function index(): JsonResponse
    {
        $patients = Patient::with(['user'])
            ->orderBy('patient_id')
            ->paginate(15);

        return response()->json($patients);
    }

    public function store(Request $request): JsonResponse
    {
        $patient = Patient::create($this->validatedData($request));

        return response()->json($patient->load($this->relations()), 201);
    }

    public function show(Patient $patient): JsonResponse
    {
        return response()->json($patient->load($this->relations()));
    }

    public function update(Request $request, Patient $patient): JsonResponse
    {
        $patient->update($this->validatedData($request, $patient));

        return response()->json($patient->fresh()->load($this->relations()));
    }

    public function destroy(Patient $patient): Response
    {
        $patient->delete();

        return response()->noContent();
    }

    private function validatedData(Request $request, ?Patient $patient = null): array
    {
        return $request->validate([
            'user_id' => [
                $patient ? 'sometimes' : 'required',
                'integer',
                Rule::exists('users', 'user_id'),
                Rule::unique('patients', 'user_id')->ignore($patient?->patient_id, 'patient_id'),
            ],
            'blood_type' => ['nullable', 'string', 'max:10'],
            'allergies' => ['nullable', 'string'],
            'height' => ['nullable', 'numeric', 'min:0'],
            'weight' => ['nullable', 'numeric', 'min:0'],
        ]);
    }

    private function relations(): array
    {
        return [
            'user',
            'appointments.doctor.user',
            'prescriptions.doctor.user',
            'prescriptions.details.medicine',
            'sales.staff.user',
            'sales.details.medicine',
        ];
    }
}
