<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Medicine;
use App\Models\Patient;
use App\Models\Sale;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $totalSales = Sale::query()->sum('total_amount');
        $upcomingAppointments = Appointment::query()
            ->whereDate('appointment_date', '>=', now()->toDateString())
            ->count();
        $lowStockMedicines = Medicine::query()
            ->where('stock_qty', '<=', 10)
            ->count();

        return view('dashboard', [
            'stats' => [
                [
                    'label' => 'Patients',
                    'value' => Patient::query()->count(),
                    'hint' => 'Registered clinic profiles',
                ],
                [
                    'label' => 'Doctors',
                    'value' => Doctor::query()->count(),
                    'hint' => 'Available medical specialists',
                ],
                [
                    'label' => 'Upcoming Appointments',
                    'value' => $upcomingAppointments,
                    'hint' => 'Scheduled from today onward',
                ],
                [
                    'label' => 'Low Stock Medicines',
                    'value' => $lowStockMedicines,
                    'hint' => 'Medicines at 10 units or less',
                ],
            ],
            'recentSales' => Sale::query()
                ->with(['patient.user', 'staff.user'])
                ->latest('sale_date')
                ->take(5)
                ->get(),
            'totalSales' => number_format((float) $totalSales, 2),
        ]);
    }
}
