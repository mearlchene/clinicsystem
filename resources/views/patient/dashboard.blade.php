@extends('patient.layout')

@section('content')
    <style>
        .pt-hero-card {
            background: linear-gradient(135deg, #E3F2FD 0%, #FFFFFF 100%);
            padding: 28px;
        }

        .pt-hero-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .pt-hero-copy {
            min-width: 0;
            flex: 1 1 280px;
        }

        .pt-hero-copy p {
            overflow-wrap: anywhere;
        }

        .pt-appointment-row,
        .pt-prescription-head,
        .pt-prescription-meta,
        .pt-recent-head {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }

        @media (max-width: 1024px) {
            .pt-hero-card {
                padding: 20px;
            }
        }

        @media (max-width: 768px) {
            .pt-hero-copy h1 {
                font-size: 30px !important;
            }

            .pt-hero-copy p {
                font-size: 13px !important;
            }

            .pt-hero-head .mt-avatar-lg {
                width: 68px;
                height: 68px;
                font-size: 22px;
            }
        }

        @media (max-width: 640px) {
            .pt-hero-copy h1 {
                font-size: 28px !important;
            }

            .pt-dashboard-grid .mt-btn-primary,
            .pt-dashboard-grid .mt-btn-secondary,
            .pt-dashboard-grid .mt-btn-outline {
                width: 100%;
                justify-content: center;
            }
        }
    </style>

    <div class="mt-responsive-grid-main pt-dashboard-grid">
        <div class="mt-card pt-hero-card">
            <div class="pt-hero-head">
                <div class="pt-hero-copy">
                    <p style="font-size:14px; color:#546E7A; margin-bottom:8px;">Good day, {{ $patient->user->name }}</p>
                    <h1 style="font-size:32px; font-weight:700; color:#1A237E; margin-bottom:10px;">Welcome back</h1>
                    <p style="font-size:14px; color:#546E7A; max-width:560px; line-height:1.6;">Review your upcoming care, recent prescriptions, and medical records from your patient portal.</p>
                </div>
                <div class="mt-avatar-lg" style="background:#BBDEFB; color:#0D47A1;">
                    @if (!empty($patient->user->profile_photo))
                        <img src="{{ asset($patient->user->profile_photo) }}" alt="{{ $patient->user->name }}">
                    @else
                        {{ $initials }}
                    @endif
                </div>
            </div>

            <div class="mt-responsive-grid-stats-3 pt-metrics-grid" style="margin-top:28px;">
                <div class="mt-card" style="padding:18px; border-radius:16px; background:#fff; border:1px solid #E3F2FD;">
                    <div style="font-size:13px; color:#546E7A; margin-bottom:8px;">Purchase Records</div>
                    <div style="font-size:28px; font-weight:700; color:#1A237E; text-align:right;">{{ $purchaseCount }}</div>
                    <div style="font-size:12px; color:#90A4AE; margin-top:8px;">&#8369;{{ number_format($totalSpent, 2) }} total spent</div>
                </div>
                <div class="mt-card" style="padding:18px; border-radius:16px; background:#fff; border:1px solid #E3F2FD;">
                    <div style="font-size:13px; color:#546E7A; margin-bottom:8px;">Prescriptions</div>
                    <div style="font-size:28px; font-weight:700; color:#1A237E; text-align:right;">{{ $prescriptionCount }}</div>
                    <div style="font-size:12px; color:#90A4AE; margin-top:8px;">Active and past prescriptions</div>
                </div>
                <div class="mt-card" style="padding:18px; border-radius:16px; background:#fff; border:1px solid #E3F2FD;">
                    <div style="font-size:13px; color:#546E7A; margin-bottom:8px;">Medical Record Items</div>
                    <div style="font-size:28px; font-weight:700; color:#1A237E; text-align:right;">{{ $medicalRecordCount }}</div>
                    <div style="font-size:12px; color:#90A4AE; margin-top:8px;">Prescriptions + purchases</div>
                </div>
            </div>
        </div>

        <div class="mt-responsive-stack">
            <div class="mt-card" style="padding:24px; min-width:0;">
                <div style="display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom:18px; flex-wrap:wrap;">
                    <div>
                        <h2 style="font-size:18px; font-weight:700; color:#1A237E; margin-bottom:4px;">Upcoming Appointment</h2>
                        <p style="font-size:13px; color:#546E7A; margin:0;">Your next scheduled visit</p>
                    </div>
                    <span class="mt-badge is-approved">{{ $upcomingAppointment ? ucfirst($upcomingAppointment->status) : 'None' }}</span>
                </div>

                @if ($upcomingAppointment)
                    <div style="display:grid; gap:12px; min-width:0;">
                        <div class="pt-appointment-row" style="padding:16px; border:1px solid #BBDEFB; border-radius:16px; background:#F8FBFF;">
                            <div>
                                <span style="font-size:12px; color:#546E7A;">Date</span>
                                <div style="font-size:16px; font-weight:700; color:#1A237E;">{{ $upcomingAppointment->appointment_date->format('F d, Y') }}</div>
                            </div>
                            <div>
                                <span style="font-size:12px; color:#546E7A;">Time</span>
                                <div style="font-size:16px; font-weight:700; color:#1A237E;">{{ \Carbon\Carbon::parse($upcomingAppointment->preferred_time)->format('h:i A') }}</div>
                            </div>
                            <div style="text-align:right;">
                                <span style="font-size:12px; color:#546E7A;">Doctor</span>
                                <div style="font-size:14px; font-weight:700; color:#1A237E;">{{ $upcomingAppointment->doctor->user->name }}</div>
                            </div>
                        </div>
                        <p style="font-size:13px; color:#546E7A; line-height:1.6;">{{ $upcomingAppointment->reason ?: 'No appointment notes provided.' }}</p>
                        <div class="mt-button-row">
                            <a href="{{ route('patient.appointments') }}" class="mt-btn-secondary">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                View details
                            </a>
                            <a href="{{ route('patient.appointments', ['book' => 1]) }}" class="mt-btn-primary">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M12 5v14m-7-7h14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                                Reschedule
                            </a>
                        </div>
                    </div>
                @else
                    <div style="padding:20px; border:1px solid #BBDEFB; border-radius:16px; background:#F8FBFF; color:#546E7A;">
                        You don't have any upcoming appointments. Book one now to stay on top of your care.
                    </div>
                    <div class="mt-button-row">
                        <a href="{{ route('patient.appointments', ['book' => 1]) }}" class="mt-btn-primary">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M12 5v14m-7-7h14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                            Book Appointment
                        </a>
                    </div>
                @endif
            </div>

            <div class="mt-card" style="padding:24px; min-width:0;">
                <h2 style="font-size:18px; font-weight:700; color:#1A237E; margin-bottom:16px;">Latest Prescription</h2>
                @if ($latestPrescription)
                    <div style="display:grid; gap:10px; min-width:0;">
                        <div class="pt-prescription-head">
                            <div>
                                <span style="font-size:12px; color:#546E7A;">Prescription ID</span>
                                <div style="font-size:15px; font-weight:700; color:#1A237E;">{{ $latestPrescription->portal_code }}</div>
                            </div>
                            <span class="mt-badge is-active">{{ ucfirst($latestPrescription->status) }}</span>
                        </div>
                        <div class="pt-prescription-meta">
                            <div>
                                <span style="font-size:12px; color:#546E7A;">Doctor</span>
                                <div style="font-size:14px; font-weight:700; color:#1A237E;">{{ $latestPrescription->doctor->user->name }}</div>
                            </div>
                            <div>
                                <span style="font-size:12px; color:#546E7A;">Date</span>
                                <div style="font-size:14px; font-weight:700; color:#1A237E;">{{ $latestPrescription->prescription_date->format('F d, Y') }}</div>
                            </div>
                        </div>
                        <div style="background:#F8FBFF; border:1px solid #BBDEFB; border-radius:16px; padding:14px;">
                            <div style="font-size:13px; color:#546E7A; margin-bottom:8px;">Medicines</div>
                            <ul style="list-style:none; padding-left:0; margin:0; display:grid; gap:8px;">
                                @foreach ($latestPrescription->details->take(3) as $detail)
                                    <li style="font-size:14px; color:#1A237E;">{{ $detail->medicine->medicine_name }} - {{ $detail->quantity }} pcs</li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="mt-button-row">
                            <a href="{{ route('patient.prescriptions', ['view' => $latestPrescription->prescription_id]) }}" class="mt-btn-outline">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="2"/></svg>
                                View Full Prescription
                            </a>
                        </div>
                    </div>
                @else
                    <div style="padding:20px; border:1px solid #BBDEFB; border-radius:16px; background:#F8FBFF; color:#546E7A;">No prescriptions found yet.</div>
                    <div class="mt-button-row">
                        <a href="{{ route('patient.prescriptions') }}" class="mt-btn-secondary">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            Browse prescriptions
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="mt-card" style="padding:0; overflow:hidden;">
        <div class="pt-recent-head" style="padding:16px 20px; border-bottom:1px solid #E3F2FD; gap:16px;">
            <div>
                <h2 style="font-size:16px; font-weight:700; color:#1A237E; margin-bottom:4px;">Recent Purchases</h2>
                <p style="font-size:13px; color:#546E7A; margin:0;">Quick access to your most recent pharmacy transactions.</p>
            </div>
            <a href="{{ route('patient.medical-records') }}" class="mt-btn-outline">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none"><path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                View all records
            </a>
        </div>
        <div class="mt-table-wrap is-scroll-5">
            <table class="mt-table">
                <thead>
                    <tr>
                        <th>Sale_ID</th>
                        <th>Staff_ID</th>
                        <th>Staff Name</th>
                        <th>Sale Date</th>
                        <th>Total Amount</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sales as $sale)
                        <tr>
                            <td style="font-weight:500;">{{ $sale->portal_code }}</td>
                            <td>{{ $sale->staff->portal_code }}</td>
                            <td>{{ $sale->staff->user->name }}</td>
                            <td>{{ $sale->sale_date->format('M d, Y') }}</td>
                            <td style="font-weight:600; color:#1A237E;">&#8369;{{ number_format((float) $sale->total_amount, 2) }}</td>
                            <td>
                                <a href="{{ route('patient.medical-records', ['sale' => $sale->sale_id]) }}" class="mt-btn-outline">Details</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; padding:40px; color:#90A4AE;">No purchase records found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

