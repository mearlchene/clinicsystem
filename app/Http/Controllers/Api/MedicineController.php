<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class MedicineController extends Controller
{
    public function index(): JsonResponse
    {
        $medicines = Medicine::orderBy('medicine_name')
            ->paginate(15);

        return response()->json($medicines);
    }

    public function store(Request $request): JsonResponse
    {
        $medicine = Medicine::create($this->validatedData($request));

        return response()->json($medicine, 201);
    }

    public function show(Medicine $medicine): JsonResponse
    {
        return response()->json($medicine->load($this->relations()));
    }

    public function update(Request $request, Medicine $medicine): JsonResponse
    {
        $medicine->update($this->validatedData($request, true));

        return response()->json($medicine->fresh()->load($this->relations()));
    }

    public function destroy(Medicine $medicine): Response
    {
        $medicine->delete();

        return response()->noContent();
    }

    private function validatedData(Request $request, bool $isUpdate = false): array
    {
        $required = $isUpdate ? 'sometimes' : 'required';

        return $request->validate([
            'medicine_name' => [$required, 'string', 'max:255'],
            'category' => [$required, 'string', 'max:255'],
            'price' => [$required, 'numeric', 'min:0'],
            'stock_qty' => [$required, 'integer', 'min:0'],
            'expiry_date' => [$required, 'date'],
        ]);
    }

    private function relations(): array
    {
        return [
            'prescriptionDetails.prescription.patient.user',
            'prescriptionDetails.prescription.doctor.user',
            'saleDetails.sale.patient.user',
            'saleDetails.sale.staff.user',
        ];
    }
}
