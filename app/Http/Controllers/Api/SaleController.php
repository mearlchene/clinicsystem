<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Medicine;
use App\Models\Sale;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SaleController extends Controller
{
    public function index(): JsonResponse
    {
        $sales = Sale::with($this->relations())
            ->orderByDesc('sale_date')
            ->paginate(15);

        return response()->json($sales);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $this->validatedData($request);

        $sale = DB::transaction(function () use ($validated) {
            $detailRows = $this->buildDetailRows($validated['details']);

            $sale = Sale::create([
                'patient_id' => $validated['patient_id'],
                'staff_id' => $validated['staff_id'],
                'sale_date' => $validated['sale_date'],
                'total_amount' => $detailRows->sum('subtotal'),
            ]);

            $sale->details()->createMany($detailRows->all());

            return $sale;
        });

        return response()->json($sale->load($this->relations()), 201);
    }

    public function show(Sale $sale): JsonResponse
    {
        return response()->json($sale->load($this->relations()));
    }

    public function update(Request $request, Sale $sale): JsonResponse
    {
        $validated = $this->validatedData($request, true);

        DB::transaction(function () use ($validated, $sale) {
            $detailRows = $this->buildDetailRows($validated['details'], $sale);

            $sale->update([
                'patient_id' => $validated['patient_id'],
                'staff_id' => $validated['staff_id'],
                'sale_date' => $validated['sale_date'],
                'total_amount' => $detailRows->sum('subtotal'),
            ]);

            $sale->details()->delete();
            $sale->details()->createMany($detailRows->all());
        });

        return response()->json($sale->fresh()->load($this->relations()));
    }

    public function destroy(Sale $sale): Response
    {
        DB::transaction(function () use ($sale) {
            $medicineIds = $sale->details()
                ->pluck('medicine_id')
                ->unique()
                ->values();

            $medicines = Medicine::query()
                ->whereIn('medicine_id', $medicineIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('medicine_id');

            foreach ($sale->details as $detail) {
                $medicine = $medicines->get($detail->medicine_id);
                $medicine->stock_qty += $detail->quantity;
                $medicine->save();
            }

            $sale->delete();
        });

        return response()->noContent();
    }

    private function validatedData(Request $request, bool $isUpdate = false): array
    {
        $required = $isUpdate ? 'sometimes' : 'required';

        return $request->validate([
            'patient_id' => [$required, 'integer', Rule::exists('patients', 'patient_id')],
            'staff_id' => [$required, 'integer', Rule::exists('staff', 'staff_id')],
            'sale_date' => [$required, 'date'],
            'details' => [$required, 'array', 'min:1'],
            'details.*.medicine_id' => ['required', 'integer', Rule::exists('medicines', 'medicine_id')],
            'details.*.quantity' => ['required', 'integer', 'min:1'],
        ]);
    }

    private function buildDetailRows(array $details, ?Sale $existingSale = null): Collection
    {
        $medicineIds = collect($details)
            ->pluck('medicine_id')
            ->when(
                $existingSale !== null,
                fn (Collection $ids) => $ids->merge($existingSale->details()->pluck('medicine_id'))
            )
            ->unique()
            ->values();

        $medicines = Medicine::query()
            ->whereIn('medicine_id', $medicineIds)
            ->lockForUpdate()
            ->get()
            ->keyBy('medicine_id');

        if ($existingSale !== null) {
            foreach ($existingSale->details as $detail) {
                $medicine = $medicines->get($detail->medicine_id);

                if ($medicine !== null) {
                    $medicine->stock_qty += $detail->quantity;
                }
            }
        }

        $rows = collect();

        foreach ($details as $detail) {
            /** @var \App\Models\Medicine $medicine */
            $medicine = $medicines->get($detail['medicine_id']);

            if ($medicine->stock_qty < $detail['quantity']) {
                throw ValidationException::withMessages([
                    'details' => ["Insufficient stock for {$medicine->medicine_name}."],
                ]);
            }

            $medicine->stock_qty -= $detail['quantity'];

            $price = round((float) $medicine->price, 2);
            $subtotal = round($price * $detail['quantity'], 2);

            $rows->push([
                'medicine_id' => $medicine->medicine_id,
                'quantity' => $detail['quantity'],
                'price' => $price,
                'subtotal' => $subtotal,
            ]);
        }

        foreach ($medicines as $medicine) {
            $medicine->save();
        }

        return $rows;
    }

    private function relations(): array
    {
        return ['patient.user', 'staff.user', 'details.medicine'];
    }
}
