<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\Sale;
use App\Models\Staff;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StaffPortalController extends Controller
{
    public function dashboard(Request $request): View
    {
        $staff = $this->staff();

        $todaySales = $staff->sales()
            ->whereDate('sale_date', now()->toDateString())
            ->count();

        $revenueToday = $staff->sales()
            ->whereDate('sale_date', now()->toDateString())
            ->sum('total_amount');

        $lowStock = Medicine::where('stock_qty', '<=', 10)->count();
        $patientCount = Patient::count();

        $recentSales = $staff->sales()
            ->with(['patient.user'])
            ->latest('sale_date')
            ->take(5)
            ->get();

        return view('staff.dashboard', [
            'staff' => $staff,
            'pageTitle' => 'Staff Dashboard',
            'searchValue' => $request->input('q', ''),
            'initials' => $this->userInitials($staff),
            'todaySales' => $todaySales,
            'revenueToday' => $revenueToday,
            'lowStock' => $lowStock,
            'patientCount' => $patientCount,
            'recentSales' => $recentSales,
        ]);
    }

    public function processSales(Request $request): View
    {
        $staff = $this->staff();
        $search = trim((string) $request->input('q', ''));

        $patients = Patient::with('user')->orderBy('patient_id')->get();
        $medicines = Medicine::when($search !== '', function ($query) use ($search) {
                $query->where('medicine_name', 'like', "%{$search}%")
                    ->orWhere('portal_code', 'like', "%{$search}%");
            })
            ->orderByDesc('stock_qty')
            ->get();

        return view('staff.process-sales', [
            'staff' => $staff,
            'pageTitle' => 'Process Sales',
            'searchValue' => $search,
            'initials' => $this->userInitials($staff),
            'patients' => $patients,
            'medicines' => $medicines,
        ]);
    }

    public function salesRecord(Request $request): View
    {
        $staff = $this->staff();
        $search = trim((string) $request->input('q', ''));

        $sales = Sale::with(['patient.user', 'staff.user'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('sale_id', 'like', "%{$search}%")
                        ->orWhereHas('patient.user', fn ($patientQuery) => $patientQuery->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('staff.user', fn ($staffQuery) => $staffQuery->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('details.medicine', fn ($medicineQuery) => $medicineQuery->where('medicine_name', 'like', "%{$search}%"));
                });
            })
            ->latest('sale_date')
            ->paginate(4)
            ->appends($request->except('page'));

        return view('staff.sales-record', [
            'staff' => $staff,
            'pageTitle' => 'Sales Record',
            'searchValue' => $search,
            'initials' => $this->userInitials($staff),
            'sales' => $sales,
        ]);
    }

    public function saleView(Sale $sale, Request $request): View
    {
        $staff = $this->staff();

        return view('staff.sale-view', [
            'staff' => $staff,
            'pageTitle' => 'Sale Detail',
            'searchValue' => $request->input('q', ''),
            'initials' => $this->userInitials($staff),
            'sale' => $sale->load(['patient.user', 'staff.user', 'details.medicine']),
        ]);
    }

    public function storeSale(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => ['required', 'integer', 'exists:patients,patient_id'],
            'sale_date' => ['required', 'date'],
            'payment_method' => ['required', 'string', 'in:Cash,Card,GCash'],
            'amount_paid' => ['required', 'numeric', 'min:0'],
            'details' => ['required', 'array', 'min:1'],
            'details.*.medicine_id' => ['required', 'integer', 'exists:medicines,medicine_id'],
            'details.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        $detailRows = collect($validated['details'])->map(function ($detail) {
            $medicine = Medicine::findOrFail($detail['medicine_id']);
            $quantity = (int) $detail['quantity'];

            if ($medicine->stock_qty < $quantity) {
                abort(422, "Insufficient stock for {$medicine->medicine_name}.");
            }

            $medicine->stock_qty -= $quantity;
            $medicine->save();

            $price = round((float) $medicine->price, 2);
            $subtotal = round($price * $quantity, 2);

            return [
                'medicine_id' => $medicine->medicine_id,
                'quantity' => $quantity,
                'price' => $price,
                'subtotal' => $subtotal,
            ];
        });

        if ((float) $validated['amount_paid'] < $detailRows->sum('subtotal')) {
            return redirect()->back()->withErrors(['amount_paid' => 'Amount paid must be at least the total sale amount.'])->withInput();
        }

        $sale = DB::transaction(function () use ($validated, $detailRows) {
            $sale = Sale::create([
                'patient_id' => $validated['patient_id'],
                'staff_id' => $this->staff()->staff_id,
                'sale_date' => $validated['sale_date'],
                'total_amount' => $detailRows->sum('subtotal'),
            ]);

            $sale->details()->createMany($detailRows->all());

            return $sale;
        });

        return redirect()->route('staff.sale.view', ['sale' => $sale->sale_id])->with('success', 'Sale processed successfully.');
    }

    public function medicineInventory(Request $request): View
    {
        $staff = $this->staff();
        $search = trim((string) $request->input('q', ''));

        $medicines = Medicine::when($search !== '', function ($query) use ($search) {
                $query->where('medicine_name', 'like', "%{$search}%")
                    ->orWhere('portal_code', 'like', "%{$search}%");
            })
            ->orderBy('stock_qty')
            ->get();

        return view('staff.medicine-inventory', [
            'staff' => $staff,
            'pageTitle' => 'Medicine Inventory',
            'searchValue' => $search,
            'initials' => $this->userInitials($staff),
            'medicines' => $medicines,
        ]);
    }

    public function storeMedicine(Request $request)
    {
        $this->staff();

        $validated = $request->validate([
            '_form' => ['nullable', 'string'],
            'medicine_name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock_qty' => ['required', 'integer', 'min:0'],
            'expiry_date' => ['required', 'date'],
        ]);

        Medicine::create([
            'medicine_name' => $validated['medicine_name'],
            'category' => $validated['category'],
            'price' => $validated['price'],
            'stock_qty' => $validated['stock_qty'],
            'expiry_date' => $validated['expiry_date'],
        ]);

        return redirect()
            ->route('staff.medicine-inventory')
            ->with('success', 'Medicine added successfully.');
    }

    public function updateMedicineStock(Request $request, Medicine $medicine)
    {
        $this->staff();

        $validated = $request->validate([
            '_form' => ['nullable', 'string'],
            'medicine_id' => ['nullable', 'integer'],
            'stock_qty' => ['required', 'integer', 'min:0'],
        ]);

        $medicine->update([
            'stock_qty' => $validated['stock_qty'],
        ]);

        return redirect()
            ->route('staff.medicine-inventory')
            ->with('success', 'Medicine quantity updated successfully.');
    }

    public function prescriptions(Request $request): View
    {
        $staff = $this->staff();
        $search = trim((string) $request->input('q', ''));

        $prescriptions = Prescription::with(['patient.user', 'doctor.user'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('status', 'like', "%{$search}%")
                        ->orWhereHas('patient.user', fn ($patientQuery) => $patientQuery->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('doctor.user', fn ($doctorQuery) => $doctorQuery->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('details.medicine', fn ($medicineQuery) => $medicineQuery->where('medicine_name', 'like', "%{$search}%"));
                });
            })
            ->latest('prescription_date')
            ->paginate(4)
            ->appends($request->except('page'));

        return view('staff.prescriptions', [
            'staff' => $staff,
            'pageTitle' => 'Prescription',
            'searchValue' => $search,
            'initials' => $this->userInitials($staff),
            'prescriptions' => $prescriptions,
        ]);
    }

    public function prescriptionView(Prescription $prescription, Request $request): View
    {
        $staff = $this->staff();

        return view('staff.prescription-view', [
            'staff' => $staff,
            'pageTitle' => 'Prescription Detail',
            'searchValue' => $request->input('q', ''),
            'initials' => $this->userInitials($staff),
            'prescription' => $prescription->load(['patient.user', 'doctor.user', 'details.medicine']),
        ]);
    }

    public function updatePrescription(Request $request, Prescription $prescription)
    {
        $staff = $this->staff();

        if ($prescription->status === 'processed') {
            return redirect()->route('staff.prescription.view', ['prescription' => $prescription->prescription_id])
                ->with('info', 'Completed prescriptions cannot be edited.');
        }

        $validated = $request->validate([
            'details' => ['required', 'array'],
            'details.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        DB::transaction(function () use ($prescription, $validated) {
            foreach ($validated['details'] as $detailId => $detailData) {
                $detail = $prescription->details()->where('presc_detail_id', $detailId)->first();

                if (! $detail) {
                    abort(404);
                }

                $detail->update([
                    'quantity' => $detailData['quantity'],
                ]);
            }
        });

        return redirect()->route('staff.prescription.view', ['prescription' => $prescription->prescription_id])
            ->with('success', 'Prescription quantities updated.');
    }

    public function processPrescription(Request $request, Prescription $prescription)
    {
        $staff = $this->staff();

        if ($prescription->status === 'processed') {
            return redirect()->route('staff.prescription.view', ['prescription' => $prescription->prescription_id])
                ->with('info', 'This prescription has already been completed.');
        }

        $validated = $request->validate([
            'payment_method' => ['required', 'string', 'in:Cash,Card,GCash'],
            'amount_paid' => ['required', 'numeric', 'min:0'],
        ]);

        $prescription->load('details.medicine');
        $totalAmount = $prescription->details->sum(fn ($detail) => $detail->quantity * (float) $detail->medicine->price);

        if ((float) $validated['amount_paid'] < $totalAmount) {
            return redirect()->back()->withErrors(['amount_paid' => 'Amount paid must be at least the total prescription amount.'])->withInput();
        }

        $sale = DB::transaction(function () use ($prescription, $staff) {
            $details = $prescription->details;

            $saleDetails = $details->map(function ($detail) {
                $medicine = $detail->medicine()->lockForUpdate()->first();
                if (! $medicine) {
                    abort(422, 'Medicine not found for prescription item.');
                }

                if ($medicine->stock_qty < $detail->quantity) {
                    abort(422, "Insufficient stock for {$medicine->medicine_name}.");
                }

                $medicine->stock_qty -= $detail->quantity;
                $medicine->save();

                $price = round((float) $medicine->price, 2);

                return [
                    'medicine_id' => $medicine->medicine_id,
                    'quantity' => $detail->quantity,
                    'price' => $price,
                    'subtotal' => round($price * $detail->quantity, 2),
                ];
            });

            $sale = Sale::create([
                'patient_id' => $prescription->patient_id,
                'staff_id' => $staff->staff_id,
                'prescription_id' => $prescription->prescription_id,
                'sale_date' => now(),
                'total_amount' => $saleDetails->sum('subtotal'),
            ]);

            $sale->details()->createMany($saleDetails->all());

            $prescription->update([
                'status' => 'processed',
                'notification_read' => false,
            ]);

            return $sale;
        });

        return redirect()->route('staff.sale.view', ['sale' => $sale->sale_id])->with('success', 'Prescription payment completed successfully.');
    }

    private function staff(): Staff
    {
        $user = Auth::user();

        return Staff::with('user')
            ->where('user_id', $user->user_id)
            ->firstOrFail();
    }

    private function userInitials(Staff $staff): string
    {
        return collect(preg_split('/\s+/', trim($staff->user->name)))
            ->filter()
            ->map(fn ($part) => \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($part, 0, 1)))
            ->take(2)
            ->implode('');
    }
}
