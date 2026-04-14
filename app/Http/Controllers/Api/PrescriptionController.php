<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Prescription;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PrescriptionController extends Controller
{
    public function index(): JsonResponse
    {
        $prescriptions = Prescription::with($this->relations())
            ->orderByDesc('prescription_date')
            ->paginate(15);

        return response()->json($prescriptions);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validatedData($request);

        $prescription = DB::transaction(function () use ($validated) {
            $details = $validated['details'];
            unset($validated['details']);

            $prescription = Prescription::create($validated);
            $prescription->details()->createMany($details);

            return $prescription;
        });

        return response()->json($prescription->load($this->relations()), 201);
    }

    public function show(Prescription $prescription): JsonResponse
    {
        return response()->json($prescription->load($this->relations()));
    }

    public function update(Request $request, Prescription $prescription): JsonResponse
    {
        $validated = $this->validatedData($request, true);

        DB::transaction(function () use ($validated, $prescription) {
            $details = $validated['details'];
            unset($validated['details']);

            $prescription->update($validated);
            $prescription->details()->delete();
            $prescription->details()->createMany($details);
        });

        return response()->json($prescription->fresh()->load($this->relations()));
    }

    public function destroy(Prescription $prescription): Response
    {
        $prescription->delete();

        return response()->noContent();
    }

    private function validatedData(Request $request, bool $isUpdate = false): array
    {
        $required = $isUpdate ? 'sometimes' : 'required';

        return $request->validate([
            'patient_id' => [$required, 'integer', Rule::exists('patients', 'patient_id')],
            'doctor_id' => [$required, 'integer', Rule::exists('doctors', 'doctor_id')],
            'prescription_date' => [$required, 'date'],
            'status' => [$required, 'string', 'max:50'],
            'details' => [$required, 'array', 'min:1'],
            'details.*.medicine_id' => ['required', 'integer', Rule::exists('medicines', 'medicine_id')],
            'details.*.quantity' => ['required', 'integer', 'min:1'],
        ]);
    }

    private function relations(): array
    {
        return ['patient.user', 'doctor.user', 'details.medicine'];
    }
}
