@extends('doctor.layout')

@section('content')
    <div style="display:grid; grid-template-columns:1fr; gap:16px; margin-bottom:20px;">
        @foreach ($prescriptions as $prescription)
            <div class="mt-card" style="display:flex; justify-content:space-between; gap:18px; align-items:start; padding:20px;">
                <div style="flex:1;">
                    <div style="display:flex; gap:12px; align-items:center; margin-bottom:8px;">
                        <div style="font-size:12px; font-weight:700; color:#546E7A; letter-spacing:0.08em; text-transform:uppercase;">{{ $prescription->portal_code }}</div>
                        <span class="mt-badge is-active">{{ ucfirst($prescription->status) }}</span>
                    </div>
                    <div style="font-size:16px; font-weight:700; color:#1A237E; margin-bottom:4px;">{{ $prescription->patient->user->name }}</div>
                    <div style="font-size:13px; color:#546E7A;">{{ $prescription->prescription_date->format('F d, Y') }}</div>
                </div>
                <div style="display:flex; flex-direction:column; gap:10px; align-items:flex-end;">
                    <a href="{{ route('doctor.prescription.view', ['prescription' => $prescription->prescription_id]) }}" class="mt-btn-outline">View</a>
                </div>
            </div>
        @endforeach

        @if ($prescriptions->isEmpty())
            <div class="mt-card" style="text-align:center; padding:40px; color:#90A4AE;">No prescriptions found yet.</div>
        @endif
    </div>
@endsection
