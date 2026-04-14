@extends('doctor.layout')

@section('content')
    <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:16px; margin-bottom:20px;">
        <div class="mt-card" style="padding:20px; text-align:center;">
            <div style="font-size:12px; color:#546E7A; text-transform:uppercase; letter-spacing:0.08em; margin-bottom:12px;">Pending</div>
            <div style="font-size:36px; font-weight:700; color:#1A237E;">{{ $pendingCount }}</div>
        </div>
        <div class="mt-card" style="padding:20px; text-align:center; background:#E8F5E9; border-color:#C8E6C9;">
            <div style="font-size:12px; color:#546E7A; text-transform:uppercase; letter-spacing:0.08em; margin-bottom:12px;">Confirmed</div>
            <div style="font-size:36px; font-weight:700; color:#2E7D32;">{{ $confirmedCount }}</div>
        </div>
        <div class="mt-card" style="padding:20px; text-align:center; background:#FFEBEE; border-color:#FFCDD2;">
            <div style="font-size:12px; color:#546E7A; text-transform:uppercase; letter-spacing:0.08em; margin-bottom:12px;">Declined</div>
            <div style="font-size:36px; font-weight:700; color:#C62828;">{{ $declinedCount }}</div>
        </div>
    </div>

    <div class="mt-card" style="padding:24px; margin-bottom:20px;">
        <h2 style="font-size:18px; font-weight:700; color:#1A237E; margin-bottom:14px;">Pending Appointments</h2>
        <div class="mt-table-wrap">
            <table class="mt-table">
                <thead>
                    <tr>
                        <th>Appt ID</th>
                        <th>Patient</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pendingAppointments as $appointment)
                        <tr>
                            <td>{{ $appointment->portal_code }}</td>
                            <td>{{ $appointment->patient->user->name }}</td>
                            <td>{{ $appointment->appointment_date->format('M d, Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($appointment->preferred_time)->format('h:i A') }}</td>
                            <td>{{ $appointment->reason ?? 'No note' }}</td>
                            <td>
                                <span class="mt-badge is-pending">Pending</span>
                                @if (! $appointment->notification_read)
                                    <span class="mt-unread-dot" title="Unread"></span>
                                @endif
                            </td>
                            <td style="display:flex; gap:8px; align-items:center;">
                                <a href="{{ route('doctor.appointments', ['view' => $appointment->appointment_id]) }}" class="mt-btn-outline mt-btn-sm">View</a>
                                <form method="POST" action="{{ route('doctor.appointments.approve', ['appointment' => $appointment->appointment_id]) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="mt-btn-primary mt-btn-sm">Approve</button>
                                </form>
                                <form method="POST" action="{{ route('doctor.appointments.cancel', ['appointment' => $appointment->appointment_id]) }}">
                                    @csrf
                                    <button type="submit" class="mt-btn-danger mt-btn-sm">Cancel</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center; padding:24px; color:#90A4AE;">No pending appointments.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-card" style="padding:24px;">
        <h2 style="font-size:18px; font-weight:700; color:#1A237E; margin-bottom:14px;">Confirmed Appointments</h2>
        <div class="mt-table-wrap">
            <table class="mt-table">
                <thead>
                    <tr>
                        <th>Appt ID</th>
                        <th>Patient</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Reason</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($confirmedAppointments as $appointment)
                        <tr>
                            <td>{{ $appointment->portal_code }}</td>
                            <td>{{ $appointment->patient->user->name }}</td>
                            <td>{{ $appointment->appointment_date->format('M d, Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($appointment->preferred_time)->format('h:i A') }}</td>
                            <td>{{ $appointment->reason ?? 'No note' }}</td>
                            <td><span class="mt-badge is-active">Confirmed</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; padding:24px; color:#90A4AE;">No confirmed appointments.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@section('modal')
    @if ($selectedViewAppointment)
        <div class="mt-modal-backdrop">
            <div class="mt-modal">
                <div class="mt-modal-header">
                    <div>
                        <h2>{{ $selectedViewAppointment->portal_code }}</h2>
                        <p style="font-size:13px; color:#546E7A; margin-top:6px;">Booking details for {{ $selectedViewAppointment->patient->user->name }}</p>
                    </div>
                    <a href="{{ route('doctor.appointments') }}" class="mt-modal-close">×</a>
                </div>
                <div class="mt-modal-body">
                    <div class="mt-detail-grid">
                        <div>
                            <span>Patient</span>
                            <strong>{{ $selectedViewAppointment->patient->user->name }}</strong>
                        </div>
                        <div>
                            <span>Date</span>
                            <strong>{{ $selectedViewAppointment->appointment_date->format('F d, Y') }}</strong>
                        </div>
                        <div>
                            <span>Time</span>
                            <strong>{{ \Carbon\Carbon::parse($selectedViewAppointment->preferred_time)->format('h:i A') }}</strong>
                        </div>
                        <div>
                            <span>Type</span>
                            <strong>{{ $selectedViewAppointment->appointment_type }}</strong>
                        </div>
                        <div>
                            <span>Status</span>
                            <strong><span class="mt-badge is-{{ $selectedViewAppointment->status }}">{{ ucfirst($selectedViewAppointment->status) }}</span></strong>
                        </div>
                        <div class="full">
                            <span>Reason / Notes</span>
                            <strong>{{ $selectedViewAppointment->reason ?: 'No additional notes provided.' }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection
