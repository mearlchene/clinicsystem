@extends('doctor.layout')

@section('content')
    <div style="display:grid; grid-template-columns:2fr 1fr; gap:16px; margin-bottom:20px;">
        <div class="mt-card" style="background: linear-gradient(135deg, #E3F2FD 0%, #FFFFFF 100%); padding:28px;">
            <div style="display:flex; align-items:center; justify-content:space-between; gap:16px; flex-wrap:wrap;">
                <div>
                    <p style="font-size:14px; color:#546E7A; margin-bottom:8px;">Good day, Dr. {{ $doctor->user->name }}</p>
                    <h1 style="font-size:32px; font-weight:700; color:#1A237E; margin-bottom:10px;">Welcome back</h1>
                    <p style="font-size:14px; color:#546E7A; max-width:560px; line-height:1.6;">Track appointments, review prescriptions, and manage your patients from one clean dashboard.</p>
                </div>
                <div class="mt-avatar-lg" style="background:#BBDEFB; color:#0D47A1;">
                    @if (!empty($doctor->user->profile_photo))
                        <img src="{{ asset($doctor->user->profile_photo) }}" alt="{{ $doctor->user->name }}">
                    @else
                        {{ collect(preg_split('/\s+/', trim($doctor->user->name)))->filter()->map(fn ($part) => \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($part, 0, 1)))->take(2)->implode('') }}
                    @endif
                </div>
            </div>

            <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:16px; margin-top:28px;">
                <div class="mt-card" style="padding:18px; border-radius:16px; background:#fff; border:1px solid #E3F2FD;">
                    <div style="font-size:13px; color:#546E7A; margin-bottom:8px;">Pending Appointments</div>
                    <div style="font-size:28px; font-weight:700; color:#1A237E;">{{ $pendingAppointments }}</div>
                    <div style="font-size:12px; color:#90A4AE; margin-top:8px;">Waiting your review</div>
                </div>
                <div class="mt-card" style="padding:18px; border-radius:16px; background:#fff; border:1px solid #E3F2FD;">
                    <div style="font-size:13px; color:#546E7A; margin-bottom:8px;">Confirmed Appointments</div>
                    <div style="font-size:28px; font-weight:700; color:#1A237E;">{{ $confirmedAppointments }}</div>
                    <div style="font-size:12px; color:#90A4AE; margin-top:8px;">Active consults</div>
                </div>
                <div class="mt-card" style="padding:18px; border-radius:16px; background:#fff; border:1px solid #E3F2FD;">
                    <div style="font-size:13px; color:#546E7A; margin-bottom:8px;">Total Patients</div>
                    <div style="font-size:28px; font-weight:700; color:#1A237E;">{{ $patientCount }}</div>
                    <div style="font-size:12px; color:#90A4AE; margin-top:8px;">Unique patient cases</div>
                </div>
            </div>
        </div>

        <div class="mt-card" style="padding:24px; display:flex; flex-direction:column; justify-content:space-between; gap:16px;">
            <div>
                <h2 style="font-size:18px; font-weight:700; color:#1A237E; margin-bottom:12px;">Notification</h2>
                <div style="display:flex; align-items:center; gap:12px; padding:16px; border-radius:16px; background:#F8FBFF; border:1px solid #BBDEFB;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M12 22c1.1 0 2-.9 2-2h-4a2 2 0 0 0 2 2zm6-6V11c0-3.07-1.64-5.64-4.5-6.32V4a1.5 1.5 0 0 0-3 0v.68C7.63 5.36 6 7.92 6 11v5l-1.5 1.5v.5h15v-.5L18 16z" fill="#1565C0"/></svg>
                    <div style="font-size:14px; color:#1A237E; display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
                        @if(!empty($notificationAppointment) && $notificationUnread)
                            <span class="mt-unread-dot" title="Unread notification"></span>
                        @endif
                        {{ $notification }}
                    </div>
                </div>
            </div>
            @if(! empty($notificationProcessedPrescription))
                <div style="border:1px solid #BBDEFB; border-radius:18px; background:#FFFFFF; padding:16px; margin-top:12px;">
                    <div style="font-size:13px; color:#546E7A; margin-bottom:6px;">Prescription update</div>
                    <div style="font-size:14px; color:#1A237E; margin-bottom:12px;">Prescription for {{ $notificationProcessedPrescription->patient->user->name }} has been completed by staff.</div>
                    <a href="{{ route('doctor.prescriptions.open', ['prescription' => $notificationProcessedPrescription->prescription_id]) }}" class="mt-btn-outline">View prescription</a>
                </div>
            @endif
            <div style="border:1px solid #E3F2FD; border-radius:18px; background:#fff; padding:14px;">
                <div style="font-size:14px; font-weight:700; color:#1A237E; margin-bottom:10px;">Recent booking history</div>
                @if($notificationAppointments->isEmpty())
                    <div style="font-size:13px; color:#546E7A;">No pending bookings yet.</div>
                @else
                    <div class="mt-notification-list">
                        @foreach($notificationAppointments as $notif)
                            <a href="{{ route('doctor.appointments.open', ['appointment' => $notif->appointment_id]) }}"
                               class="mt-notification-link {{ $notif->notification_read ? 'read' : 'unread' }}">
                                <div class="mt-notification-meta">
                                    <div>
                                        <div class="mt-notification-subtitle">{{ $notif->patient->user->name }}</div>
                                        <div class="mt-notification-title">{{ $notif->appointment_date->format('M d') }} · {{ \Carbon\Carbon::parse($notif->preferred_time)->format('h:i A') }}</div>
                                    </div>
                                    <div style="display:flex; align-items:center; gap:8px;">
                                        @if(! $notif->notification_read)
                                            <span class="mt-unread-dot" title="Unread booking"></span>
                                        @endif
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
