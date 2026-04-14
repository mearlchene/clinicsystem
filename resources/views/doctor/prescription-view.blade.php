@extends('doctor.layout')

@section('content')
    <div class="mt-card" style="padding:24px; max-width:760px; margin:auto;">
        <div style="display:flex; justify-content:space-between; align-items:center; gap:16px; margin-bottom:20px;">
            <div>
                <h2 style="font-size:20px; font-weight:700; color:#1A237E;">{{ $prescription->portal_code }}</h2>
                <p style="font-size:13px; color:#546E7A;">Prescription details for {{ $prescription->patient->user->name }}</p>
            </div>
            <div class="mt-button-row">
                <a href="{{ route('doctor.prescriptions') }}" class="mt-btn-secondary">Close</a>
                <button class="mt-btn-primary">Print</button>
            </div>
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:24px;">
            <div style="display:grid; gap:10px;">
                <div><span style="font-size:12px; color:#546E7A;">Patient</span><strong style="display:block; color:#1A237E;">{{ $prescription->patient->user->name }}</strong></div>
                <div><span style="font-size:12px; color:#546E7A;">Prescription Date</span><strong style="display:block; color:#1A237E;">{{ $prescription->prescription_date->format('F d, Y') }}</strong></div>
            </div>
            <div style="display:grid; gap:10px; text-align:right;">
                <div><span style="font-size:12px; color:#546E7A;">Doctor</span><strong style="display:block; color:#1A237E;">Dr. {{ $prescription->doctor->user->name }}</strong></div>
                <div><span style="font-size:12px; color:#546E7A;">License</span><strong style="display:block; color:#1A237E;">{{ $prescription->doctor->license_no }}</strong></div>
            </div>
        </div>

        <div style="background:#F8FBFF; border:1px solid #BBDEFB; border-radius:16px; padding:18px;">
            <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:10px; font-size:12px; color:#546E7A; font-weight:700; margin-bottom:12px; text-transform:uppercase; letter-spacing:0.05em;">
                <span>Prescription Detail ID</span>
                <span>Medicine ID</span>
                <span>Medicine Name</span>
                <span>Qty</span>
            </div>
            @foreach ($prescription->details as $detail)
                <div style="display:grid; grid-template-columns:1fr 1fr 1fr; gap:10px; align-items:center; padding:12px 0; border-top:1px solid #E3F2FD; color:#1A237E;">
                    <span>{{ $detail->presc_detail_id }}</span>
                    <span>{{ $detail->medicine->portal_code ?? 'M-'.str_pad($detail->medicine_id, 3, '0', STR_PAD_LEFT) }}</span>
                    <span>{{ $detail->medicine->medicine_name }}</span>
                    <span>{{ $detail->quantity }}</span>
                </div>
            @endforeach
        </div>
    </div>
@endsection
