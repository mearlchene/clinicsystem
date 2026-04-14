@extends('doctor.layout')

@section('content')
    <div style="display:grid; grid-template-columns:1fr 320px; gap:16px;">
        <div class="mt-card" style="padding:24px; background:#1565C0; color:#fff; display:flex; align-items:center; gap:18px;">
            <div class="mt-avatar-lg" style="background:#fff; color:#1565C0;">
                @if (!empty($doctor->user->profile_photo))
                    <img src="{{ asset($doctor->user->profile_photo) }}" alt="{{ $doctor->user->name }}">
                @else
                    {{ collect(preg_split('/\s+/', trim($doctor->user->name)))->filter()->map(fn ($part) => \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($part, 0, 1)))->take(2)->implode('') }}
                @endif
            </div>
            <div>
                <div style="font-size:18px; font-weight:700; margin-bottom:4px;">Dr. {{ $doctor->user->name }}</div>
                <div style="font-size:13px; color:rgba(0,0,0,0.75); margin-bottom:6px;">{{ $doctor->portal_code }} • {{ $doctor->license_no }}</div>
                <div style="font-size:13px; color:rgba(0,0,0,0.75);">{{ $doctor->specialization }}</div>
            </div>
        </div>

        <div style="display:grid; gap:16px;">
            <div class="mt-card" style="padding:24px;">
                <h2 style="font-size:16px; font-weight:700; color:#1A237E; margin-bottom:16px;">Details</h2>
                <div class="mt-detail-grid">
                    <div><span>Doctor ID</span><strong>{{ $doctor->portal_code }}</strong></div>
                    <div><span>License no.</span><strong>{{ $doctor->license_no }}</strong></div>
                    <div class="full"><span>Full Name</span><strong>Dr. {{ $doctor->user->name }}</strong></div>
                </div>
            </div>
            <div class="mt-card" style="padding:24px;">
                <h2 style="font-size:16px; font-weight:700; color:#1A237E; margin-bottom:16px;">Statistics</h2>
                <div class="mt-detail-grid">
                    <div><span>Prescriptions Issued</span><strong>{{ $prescriptionCount }}</strong></div>
                    <div><span>Appointments</span><strong>{{ $appointmentCount }}</strong></div>
                </div>
            </div>
        </div>
    </div>
@endsection
