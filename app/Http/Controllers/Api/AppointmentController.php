<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class AppointmentController extends Controller
{
    public function index(): JsonResponse
    {
        $appointments = Appointment::with($this->relations())
            ->orderByDesc('appointment_date')
            ->paginate(15);

        return response()->json($appointments);
    }

    public function store(Request $request): JsonResponse
    {
        $appointment = Appointment::create($this->validatedData($request));

        return response()->json($appointment->load($this->relations()), 201);
    }

    public function show(Appointment $appointment): JsonResponse
    {
        return response()->json($appointment->load($this->relations()));
    }

    public function update(Request $request, Appointment $appointment): JsonResponse
    {
        $appointment->update($this->validatedData($request, true));

        return response()->json($appointment->fresh()->load($this->relations()));
    }

    public function destroy(Appointment $appointment): Response
    {
        $appointment->delete();

        return response()->noContent();
    }

    private function validatedData(Request $request, bool $isUpdate = false): array
    {
        $required = $isUpdate ? 'sometimes' : 'required';

        return $request->validate([
            'patient_id' => [$required, 'integer', Rule::exists('patients', 'patient_id')],
            'doctor_id' => [$required, 'integer', Rule::exists('doctors', 'doctor_id')],
            'appointment_date' => [$required, 'date'],
            'preferred_time' => [$required, 'date_format:H:i'],
            'appointment_type' => [$required, 'string', 'max:255'],
            'reason' => ['nullable', 'string'],
            'status' => [$required, 'string', 'max:50'],
        ]);
    }

    private function relations(): array
    {
        return ['patient.user', 'doctor.user'];
    }
}
