@extends('doctor.layout')

@section('content')
    <div class="mt-card" style="padding:24px; max-width:760px; margin:auto;">

        {{-- Header --}}
        <div class="mt-responsive-row" style="align-items:flex-start; margin-bottom:24px;">
            <div>
                <h2 style="font-size:20px; font-weight:700; color:#1A237E;">{{ $prescription->portal_code }}</h2>
                <p style="font-size:13px; color:#546E7A; margin-top:4px;">Prescription details for {{ $prescription->patient->user->name }}</p>
            </div>
            <div class="mt-button-row" style="margin-top:0;">
                <a href="{{ route('doctor.prescriptions') }}" class="mt-btn-secondary">Close</a>
                <button type="button" onclick="window.print()" class="mt-btn-primary">Print</button>
            </div>
        </div>

        {{-- Patient / Doctor meta --}}
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:24px;">
            <div style="display:grid; gap:12px;">
                <div>
                    <span style="font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:0.05em; color:#546E7A;">Patient</span>
                    <strong style="display:block; font-size:15px; color:#1A237E; margin-top:3px;">{{ $prescription->patient->user->name }}</strong>
                </div>
                <div>
                    <span style="font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:0.05em; color:#546E7A;">Prescription Date</span>
                    <strong style="display:block; font-size:15px; color:#1A237E; margin-top:3px;">{{ $prescription->prescription_date->format('F d, Y') }}</strong>
                </div>
            </div>
            <div style="display:grid; gap:12px; text-align:right;">
                <div>
                    <span style="font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:0.05em; color:#546E7A;">Doctor</span>
                    <strong style="display:block; font-size:15px; color:#1A237E; margin-top:3px;">Dr. {{ $prescription->doctor->user->name }}</strong>
                </div>
                <div>
                    <span style="font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:0.05em; color:#546E7A;">License</span>
                    <strong style="display:block; font-size:15px; color:#1A237E; margin-top:3px;">{{ $prescription->doctor->license_no }}</strong>
                </div>
            </div>
        </div>

        {{-- Medicine detail table --}}
        <div style="background:#F8FBFF; border:1px solid #BBDEFB; border-radius:16px; padding:18px;">

            {{-- Table header --}}
            <div style="display:grid; grid-template-columns:90px 90px 1fr; gap:12px; font-size:11px; font-weight:600; color:#546E7A; text-transform:uppercase; letter-spacing:0.05em; padding-bottom:10px; border-bottom:1px solid #E3F2FD; margin-bottom:4px;">
                <span>Detail ID</span>
                <span>Medicine ID</span>
                <span>Medicine Name &amp; Instructions</span>
            </div>

            {{-- Table rows --}}
            @forelse ($prescription->details as $detail)
                <div style="display:grid; grid-template-columns:90px 90px 1fr; gap:12px; align-items:start; padding:14px 0; border-bottom:1px solid #E3F2FD;">

                    <span style="font-size:13px; color:#546E7A; padding-top:2px;">{{ $detail->presc_detail_id }}</span>

                    <span style="font-size:13px; color:#546E7A; padding-top:2px;">
                        {{ $detail->medicine->portal_code ?? 'M-'.str_pad($detail->medicine_id, 3, '0', STR_PAD_LEFT) }}
                    </span>

                    <div>
                        <div style="font-size:14px; font-weight:700; color:#1A237E;">{{ $detail->medicine->medicine_name }}</div>
                        @if (!empty($detail->instructions))
                            <div style="font-size:12px; color:#546E7A; margin-top:4px; line-height:1.5;">{{ $detail->instructions }}</div>
                        @else
                            <div style="font-size:12px; color:#BDBDBD; margin-top:4px;">No instructions provided.</div>
                        @endif
                    </div>

                </div>
            @empty
                <div style="text-align:center; padding:24px; color:#90A4AE; font-size:13px;">No medicines found for this prescription.</div>
            @endforelse

        </div>
    </div>
@endsection
