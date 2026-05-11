<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Prescription;
use App\Models\Sale;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PatientPortalController extends Controller
{
    public function dashboard(Request $request): View
    {
        $patient = $this->patient();

        $upcomingAppointment = $patient->appointments()
            ->with('doctor.user')
            ->whereNotIn('status', ['cancelled', 'completed'])
            ->whereDate('appointment_date', '>=', now()->toDateString())
            ->orderBy('appointment_date')
            ->orderBy('preferred_time')
            ->first();

        $latestPrescription = $patient->prescriptions()
            ->with(['details.medicine', 'doctor.user'])
            ->latest('prescription_date')
            ->first();

        $recentSales = $patient->sales()
            ->with('staff.user')
            ->latest('sale_date')
            ->take(5)
            ->get();

        $initials = collect(preg_split('/\s+/', trim($patient->user->name)))
            ->filter()
            ->map(fn ($part) => \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($part, 0, 1)))
            ->take(2)
            ->implode('');

        return view('patient.dashboard', [
            'patient' => $patient,
            'pageTitle' => 'Patient Dashboard',
            'searchValue' => $request->input('q', ''),
            'upcomingAppointment' => $upcomingAppointment,
            'latestPrescription' => $latestPrescription,
            'medicalRecordCount' => $patient->prescriptions()->count() + $patient->sales()->count(),
            'prescriptionCount' => $patient->prescriptions()->count(),
            'purchaseCount' => $patient->sales()->count(),
            'totalSpent' => (float) $patient->sales()->sum('total_amount'),
            'sales' => $recentSales,
            'initials' => $initials,
        ]);
    }

    public function appointments(Request $request): View
    {
        $patient = $this->patient();
        $status = strtolower($request->input('status', 'all'));
        $search = trim((string) $request->input('q', ''));

        $appointmentsQuery = $patient->appointments()
            ->with('doctor.user')
            ->when($status !== 'all', fn ($query) => $query->where('status', $status))
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('appointment_type', 'like', "%{$search}%")
                        ->orWhere('reason', 'like', "%{$search}%")
                        ->orWhereHas('doctor.user', fn ($doctorQuery) => $doctorQuery->where('name', 'like', "%{$search}%"));
                });
            })
            ->orderByDesc('appointment_date')
            ->orderByDesc('preferred_time');

        $selectedAppointment = null;
        $selectedViewAppointment = null;

        if ($request->filled('reschedule')) {
            $selectedAppointment = $this->ownedAppointment((int) $request->integer('reschedule'));
        }

        if ($request->filled('view')) {
            $selectedViewAppointment = $this->ownedAppointment((int) $request->integer('view'));
            $selectedViewAppointment->load('doctor.user');
        }

        $doctors = Doctor::query()
            ->with('user')
            ->get()
            ->sortBy(fn (Doctor $doctor) => $doctor->user?->name)
            ->values();

        return view('patient.appointments', [
            'patient' => $patient,
            'pageTitle' => 'Patient Appointments',
            'searchValue' => $search,
            'appointments' => $appointmentsQuery
                ->paginate(5)
                ->appends($request->except(['page', 'reschedule', 'view', 'book'])),
            'status' => $status,
            'doctors' => $doctors,
            'selectedAppointment' => $selectedAppointment,
            'selectedViewAppointment' => $selectedViewAppointment,
        ]);
    }

    public function storeAppointment(Request $request): RedirectResponse
    {
        $patient = $this->patient();

        $validated = $request->validate([
            'doctor_id' => ['required', 'integer', Rule::exists('doctors', 'doctor_id')],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'preferred_time' => ['required', 'date_format:H:i'],
            'appointment_type' => ['required', 'string', 'max:255'],
            'reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $patient->appointments()->create([
            ...$validated,
            'status' => 'pending',
            'notification_read' => false,
        ]);

        return redirect()->route('patient.appointments')->with('success', 'Appointment request submitted.');
    }

    public function updateAppointment(Request $request, Appointment $appointment): RedirectResponse
    {
        $appointment = $this->ownedAppointment($appointment->appointment_id);

        abort_if(in_array($appointment->status, ['completed', 'cancelled'], true), 422);

        $validated = $request->validate([
            'doctor_id' => ['required', 'integer', Rule::exists('doctors', 'doctor_id')],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'preferred_time' => ['required', 'date_format:H:i'],
            'appointment_type' => ['required', 'string', 'max:255'],
            'reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $appointment->update([
            ...$validated,
            'status' => 'pending',
            'notification_read' => false,
        ]);

        return redirect()->route('patient.appointments')->with('success', 'Appointment rescheduled successfully.');
    }

    public function cancelAppointment(Appointment $appointment): RedirectResponse
    {
        $appointment = $this->ownedAppointment($appointment->appointment_id);

        abort_if(in_array($appointment->status, ['completed', 'cancelled'], true), 422);

        $appointment->update([
            'status' => 'cancelled',
        ]);

        return redirect()->route('patient.appointments')->with('success', 'Appointment cancelled.');
    }

    public function prescriptions(Request $request): View
    {
        $patient = $this->patient();
        $search = trim((string) $request->input('q', ''));

        $prescriptions = $patient->prescriptions()
            ->with(['doctor.user', 'details.medicine'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('status', 'like', "%{$search}%")
                        ->orWhereHas('doctor.user', fn ($doctorQuery) => $doctorQuery->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('details.medicine', fn ($medicineQuery) => $medicineQuery->where('medicine_name', 'like', "%{$search}%"));
                });
            })
            ->latest('prescription_date')
            ->paginate(3)
            ->appends($request->except(['page', 'view']));

        $selectedPrescription = null;

        if ($request->filled('view')) {
            $selectedPrescription = $this->ownedPrescription((int) $request->integer('view'));
            $selectedPrescription->load(['doctor.user', 'details.medicine', 'patient.user']);
        }

        return view('patient.prescriptions', [
            'patient' => $patient,
            'pageTitle' => 'Patient Prescription',
            'searchValue' => $search,
            'prescriptions' => $prescriptions,
            'selectedPrescription' => $selectedPrescription,
        ]);
    }

    public function medicalRecords(Request $request): View
    {
        $patient = $this->patient();
        $search = trim((string) $request->input('q', ''));

        $sales = $patient->sales()
            ->with(['staff.user', 'details.medicine'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->orWhereHas('staff.user', fn ($staffQuery) => $staffQuery->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('details.medicine', fn ($medicineQuery) => $medicineQuery->where('medicine_name', 'like', "%{$search}%"));
                });
            })
            ->latest('sale_date')
            ->paginate(4)
            ->appends($request->except(['page', 'sale']));

        $selectedSale = null;

        if ($request->filled('sale')) {
            $selectedSale = $this->ownedSale((int) $request->integer('sale'));
            $selectedSale->load(['patient.user', 'staff.user', 'details.medicine']);
        }

        return view('patient.medical-records', [
            'patient' => $patient,
            'pageTitle' => 'Patient Medical Records',
            'searchValue' => $search,
            'sales' => $sales,
            'selectedSale' => $selectedSale,
            'purchaseCount' => $patient->sales()->count(),
            'prescriptionCount' => $patient->prescriptions()->count(),
            'medicineItemCount' => $patient->prescriptions()
                ->with('details')
                ->get()
                ->flatMap->details
                ->pluck('medicine_id')
                ->unique()
                ->count(),
            'totalSpent' => (float) $patient->sales()->sum('total_amount'),
        ]);
    }

    public function profile(Request $request): View
    {
        $patient = $this->patient();

        return view('patient.profile', [
            'patient' => $patient,
            'pageTitle' => 'Patient Profile',
            'searchValue' => $request->input('q', ''),
            'prescriptionCount' => $patient->prescriptions()->count(),
            'purchaseCount' => $patient->sales()->count(),
            'totalSpent' => (float) $patient->sales()->sum('total_amount'),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $patient = $this->patient();
        $user = $patient->user()->firstOrFail();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->user_id, 'user_id')],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'profile_photo' => ['nullable', 'image', 'max:2048'],
            'blood_type' => ['nullable', 'string', 'max:10'],
            'gender' => ['nullable', 'string', 'max:20'],
            'birth_date' => ['nullable', 'date', 'before:today'],
            'civil_status' => ['nullable', 'string', 'max:30'],
            'allergies' => ['nullable', 'string', 'max:255'],
            'existing_conditions' => ['nullable', 'string', 'max:255'],
            'height' => ['nullable', 'numeric', 'min:0'],
            'weight' => ['nullable', 'numeric', 'min:0'],
        ]);

        $user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
        ]);

        if ($request->hasFile('profile_photo')) {
            $photo = $request->file('profile_photo');
            $directory = public_path('profile-photos');

            if (! file_exists($directory)) {
                mkdir($directory, 0755, true);
            }

            $filename = sprintf('profile-photos/patient_%s_%s.%s', $user->user_id, time(), $photo->extension());
            $photo->move($directory, basename($filename));
            $user->update(['profile_photo' => $filename]);
        }

        $patient->update([
            'blood_type' => $validated['blood_type'] ?? null,
            'gender' => $validated['gender'] ?? null,
            'birth_date' => $validated['birth_date'] ?? null,
            'civil_status' => $validated['civil_status'] ?? null,
            'allergies' => $validated['allergies'] ?? null,
            'existing_conditions' => $validated['existing_conditions'] ?? null,
            'height' => $validated['height'] ?? null,
            'weight' => $validated['weight'] ?? null,
        ]);

        return redirect()->route('patient.profile')->with('success', 'Profile updated successfully.');
    }

    private function patient(): Patient
    {
        $user = Auth::user();

        return Patient::with('user')
            ->firstOrCreate([
                'user_id' => $user->user_id,
            ], [
                'user_id' => $user->user_id,
            ]);
    }

    private function ownedAppointment(int $appointmentId): Appointment
    {
        return $this->patient()
            ->appointments()
            ->where('appointment_id', $appointmentId)
            ->firstOrFail();
    }

    private function ownedPrescription(int $prescriptionId): Prescription
    {
        return $this->patient()
            ->prescriptions()
            ->where('prescription_id', $prescriptionId)
            ->firstOrFail();
    }

    private function ownedSale(int $saleId): Sale
    {
        return $this->patient()
            ->sales()
            ->where('sale_id', $saleId)
            ->firstOrFail();
    }
}
