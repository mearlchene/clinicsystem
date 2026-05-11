<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Medicine;
use App\Models\Patient;
use App\Models\Prescription;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DoctorPortalController extends Controller
{
    public function dashboard(Request $request): View
    {
        $doctor = $this->doctor();

        $pending = $doctor->appointments()->where('status', 'pending')->count();
        $confirmed = $doctor->appointments()->where('status', 'confirmed')->count();
        $declined = $doctor->appointments()->where('status', 'declined')->count();
        $patientCount = $doctor->appointments()->distinct('patient_id')->count('patient_id');

        $latestUnreadNotification = $doctor->appointments()
            ->where('status', 'pending')
            ->where('notification_read', false)
            ->with('patient.user')
            ->orderByDesc('appointment_id')
            ->first();

        $notificationAppointment = $latestUnreadNotification ?: $doctor->appointments()
            ->where('status', 'pending')
            ->with('patient.user')
            ->orderByDesc('appointment_id')
            ->first();

        $notificationAppointments = $doctor->appointments()
            ->where('status', 'pending')
            ->with('patient.user')
            ->orderByDesc('appointment_id')
            ->take(5)
            ->get();

        $notificationUnread = $latestUnreadNotification !== null;

        $latestProcessedPrescriptionNotification = $doctor->prescriptions()
            ->where('status', 'processed')
            ->where('notification_read', false)
            ->with('patient.user')
            ->orderByDesc('prescription_id')
            ->first();

        $notification = $latestProcessedPrescriptionNotification
            ? sprintf('Prescription for %s has been processed by staff and is ready for your review.', $latestProcessedPrescriptionNotification->patient->user->name)
            : ($notificationAppointment
                ? sprintf(
                    'You have %d pending appointment request%s. %s from %s.',
                    $pending,
                    $pending === 1 ? '' : 's',
                    $notificationUnread ? 'Latest unread request' : 'Latest request',
                    $notificationAppointment->patient->user->name,
                )
                : 'No new notifications at the moment.');

        return view('doctor.dashboard', [
            'doctor' => $doctor,
            'pageTitle' => 'Doctor Dashboard',
            'searchValue' => $request->input('q', ''),
            'pendingAppointments' => $pending,
            'confirmedAppointments' => $confirmed,
            'declinedAppointments' => $declined,
            'patientCount' => $patientCount,
            'notification' => $notification,
            'notificationAppointment' => $notificationAppointment,
            'notificationUnread' => $notificationUnread,
            'notificationAppointments' => $notificationAppointments,
            'notificationProcessedPrescription' => $latestProcessedPrescriptionNotification,
        ]);
    }

    public function appointments(Request $request): View
    {
        $doctor = $this->doctor();
        $search = trim((string) $request->input('q', ''));

        $pendingAppointments = $doctor->appointments()
            ->where('status', 'pending')
            ->with('patient.user')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('appointment_type', 'like', "%{$search}%")
                        ->orWhere('reason', 'like', "%{$search}%")
                        ->orWhereHas('patient.user', fn ($patientQuery) => $patientQuery->where('name', 'like', "%{$search}%"));
                });
            })
            ->orderBy('appointment_date')
            ->orderBy('preferred_time')
            ->get();

        $confirmedAppointments = $doctor->appointments()
            ->where('status', 'confirmed')
            ->with('patient.user')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('appointment_type', 'like', "%{$search}%")
                        ->orWhere('reason', 'like', "%{$search}%")
                        ->orWhereHas('patient.user', fn ($patientQuery) => $patientQuery->where('name', 'like', "%{$search}%"));
                });
            })
            ->orderBy('appointment_date')
            ->orderBy('preferred_time')
            ->get();

        $selectedViewAppointment = null;

        if ($request->filled('view')) {
            $selectedViewAppointment = $this->doctorAppointment((int) $request->integer('view'));

            if (! $selectedViewAppointment->notification_read) {
                $selectedViewAppointment->update(['notification_read' => true]);
            }

            $selectedViewAppointment->load('patient.user');
        }

        return view('doctor.appointments', [
            'doctor' => $doctor,
            'pageTitle' => 'Doctor Appointments',
            'searchValue' => $search,
            'pendingAppointments' => $pendingAppointments,
            'confirmedAppointments' => $confirmedAppointments,
            'pendingCount' => $pendingAppointments->count(),
            'confirmedCount' => $confirmedAppointments->count(),
            'declinedCount' => $doctor->appointments()->where('status', 'declined')->count(),
            'selectedViewAppointment' => $selectedViewAppointment,
        ]);
    }

    public function openAppointmentNotification(Appointment $appointment): RedirectResponse
    {
        $doctor = $this->doctor();
        abort_unless($appointment->doctor_id === $doctor->doctor_id, 403);

        if (! $appointment->notification_read) {
            $appointment->update(['notification_read' => true]);
        }

        return redirect()->route('doctor.appointments', ['view' => $appointment->appointment_id]);
    }

    public function approveAppointment(Appointment $appointment): RedirectResponse
    {
        $doctor = $this->doctor();
        abort_unless($appointment->doctor_id === $doctor->doctor_id, 403);

        if ($appointment->status === 'pending') {
            $appointment->update(['status' => 'confirmed']);
        }

        return redirect()->route('doctor.appointments')->with('success', 'Appointment approved successfully.');
    }

    private function doctorAppointment(int $appointmentId): Appointment
    {
        $doctor = $this->doctor();

        return $doctor->appointments()->where('appointment_id', $appointmentId)->firstOrFail();
    }

    public function cancelAppointment(Appointment $appointment): RedirectResponse
    {
        $doctor = $this->doctor();
        abort_unless($appointment->doctor_id === $doctor->doctor_id, 403);

        if (in_array($appointment->status, ['pending', 'confirmed'], true)) {
            $appointment->update(['status' => 'declined']);
        }

        return redirect()->route('doctor.appointments')->with('success', 'Appointment cancelled successfully.');
    }

    public function prescriptions(Request $request): View
    {
        $doctor = $this->doctor();
        $search = trim((string) $request->input('q', ''));

        $prescriptions = $doctor->prescriptions()
            ->with('patient.user')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($inner) use ($search) {
                    $inner->where('status', 'like', "%{$search}%")
                        ->orWhereHas('patient.user', fn ($patientQuery) => $patientQuery->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('details.medicine', fn ($medicineQuery) => $medicineQuery->where('medicine_name', 'like', "%{$search}%"));
                });
            })
            ->latest('prescription_date')
            ->paginate(4)
            ->appends($request->except('page'));

        return view('doctor.prescriptions', [
            'doctor' => $doctor,
            'pageTitle' => 'Doctor Prescriptions',
            'searchValue' => $search,
            'prescriptions' => $prescriptions,
        ]);
    }

    public function prescriptionView(Prescription $prescription): View
    {
        $doctor = $this->doctor();
        abort_unless($prescription->doctor_id === $doctor->doctor_id, 403);
        $prescription->load(['patient.user', 'details.medicine']);

        return view('doctor.prescription-view', [
            'doctor' => $doctor,
            'pageTitle' => 'Prescription Details',
            'prescription' => $prescription,
        ]);
    }

    public function newPrescription(Request $request): View
    {
        $doctor = $this->doctor();
        $search = trim((string) $request->input('q', ''));

        $patients = Patient::with('user')
            ->when($search !== '', function ($query) use ($search) {
                $query->whereHas('user', fn ($userQuery) => $userQuery->where('name', 'like', "%{$search}%"))
                    ->orWhere('portal_code', 'like', "%{$search}%");
            })
            ->get();

        $medicines = Medicine::when($search !== '', function ($query) use ($search) {
                $query->where('medicine_name', 'like', "%{$search}%")
                    ->orWhere('portal_code', 'like', "%{$search}%");
            })
            ->orderBy('medicine_name')
            ->get();

        return view('doctor.new-prescription', [
            'doctor' => $doctor,
            'pageTitle' => 'New Prescription',
            'searchValue' => $search,
            'patients' => $patients,
            'medicines' => $medicines,
        ]);
    }

    public function storePrescription(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'patient_id' => ['required', 'integer', 'exists:patients,patient_id'],
            'prescription_date' => ['required', 'date'],
            'details' => ['required', 'array', 'min:1'],
            'details.*.medicine_id' => ['required', 'integer', 'exists:medicines,medicine_id'],
            'details.*.quantity' => ['required', 'integer', 'min:1'],
            'details.*.instructions' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($validated) {
            $prescription = Prescription::create([
                'patient_id' => $validated['patient_id'],
                'doctor_id' => $this->doctor()->doctor_id,
                'prescription_date' => $validated['prescription_date'],
                'status' => 'pending',
                'notification_read' => false,
            ]);

            $prescription->details()->createMany(array_map(fn ($detail) => [
                'medicine_id' => $detail['medicine_id'],
                'quantity' => $detail['quantity'],
                'instructions' => $detail['instructions'] ?? null,
            ], $validated['details']));
        });

        return redirect()->route('doctor.prescriptions')->with('success', 'Prescription sent to staff for payment processing.');
    }

    public function openPrescriptionNotification(Prescription $prescription): RedirectResponse
    {
        $doctor = $this->doctor();
        abort_unless($prescription->doctor_id === $doctor->doctor_id, 403);

        if (! $prescription->notification_read) {
            $prescription->update(['notification_read' => true]);
        }

        return redirect()->route('doctor.prescription.view', ['prescription' => $prescription->prescription_id]);
    }

    public function profile(Request $request): View
    {
        $doctor = $this->doctor();

        return view('doctor.profile', [
            'doctor' => $doctor,
            'pageTitle' => 'Doctor Profile',
            'searchValue' => $request->input('q', ''),
            'prescriptionCount' => $doctor->prescriptions()->count(),
            'appointmentCount' => $doctor->appointments()->count(),
        ]);
    }

    private function doctor(): Doctor
    {
        $user = Auth::user();

        return Doctor::with('user')
            ->where('user_id', $user->user_id)
            ->firstOrFail();
    }
}
