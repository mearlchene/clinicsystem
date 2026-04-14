@extends('staff.layout')

@section('content')
    <div class="mt-card" style="padding:24px; max-width:860px; margin:auto;">
        <div style="display:flex; justify-content:space-between; align-items:center; gap:16px; margin-bottom:20px; flex-wrap:wrap;">
            <div>
                <h2 style="font-size:20px; font-weight:700; color:#1A237E; margin-bottom:6px;">{{ $prescription->portal_code }}</h2>
                <p style="font-size:13px; color:#546E7A;">Prescription for {{ $prescription->patient->user->name }}</p>
            </div>
            <div class="mt-button-row" style="gap:10px;">
                <a href="{{ route('staff.prescriptions') }}" class="mt-btn-secondary">Back</a>
                <form method="POST" action="{{ route('staff.prescription.process', ['prescription' => $prescription->prescription_id]) }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="mt-btn-primary" {{ $prescription->status === 'processed' ? 'disabled' : '' }}>
                        {{ $prescription->status === 'processed' ? 'Payment completed' : 'Process payment' }}
                    </button>
                </form>
            </div>
        </div>

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:24px;">
            <div style="display:grid; gap:10px;">
                <div><span style="font-size:12px; color:#546E7A;">Patient</span><strong style="display:block; color:#1A237E;">{{ $prescription->patient->user->name }}</strong></div>
                <div><span style="font-size:12px; color:#546E7A;">Prescription Date</span><strong style="display:block; color:#1A237E;">{{ $prescription->prescription_date->format('F d, Y') }}</strong></div>
            </div>
            <div style="display:grid; gap:10px; text-align:right;">
                <div><span style="font-size:12px; color:#546E7A;">Doctor</span><strong style="display:block; color:#1A237E;">Dr. {{ $prescription->doctor->user->name }}</strong></div>
                <div><span style="font-size:12px; color:#546E7A;">Status</span><strong style="display:block; color:#1A237E;">{{ ucfirst($prescription->status) }}</strong></div>
            </div>
        </div>

        <div style="background:#F8FBFF; border:1px solid #BBDEFB; border-radius:16px; padding:18px;">
            <div style="display:grid; grid-template-columns:1fr 1fr 1fr 1fr; gap:10px; font-size:12px; color:#546E7A; font-weight:700; margin-bottom:12px; text-transform:uppercase; letter-spacing:0.05em;">
                <span>Detail ID</span>
                <span>Medicine ID</span>
                <span>Medicine Name</span>
                <span>Qty</span>
            </div>
            @foreach ($prescription->details as $detail)
                <div style="display:grid; grid-template-columns:1fr 1fr 1fr 1fr; gap:10px; align-items:center; padding:12px 0; border-top:1px solid #E3F2FD; color:#1A237E;">
                    <span>{{ $detail->presc_detail_id }}</span>
                    <span>{{ $detail->medicine->portal_code ?? 'M-'.str_pad($detail->medicine_id, 3, '0', STR_PAD_LEFT) }}</span>
                    <span>{{ $detail->medicine->medicine_name }}</span>
                    <span>{{ $detail->quantity }}</span>
                </div>
            @endforeach
        </div>

        @if ($prescription->status !== 'processed')
            <div style="margin-top:20px; color:#1A237E; font-size:13px;">
                Use the button above to complete payment processing for this prescription.
            </div>
        @else
            <div style="margin-top:20px; color:#546E7A; font-size:13px;">This prescription payment has already been completed.</div>
        @endif
    </div>
@endsection
