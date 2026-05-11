@extends('patient.layout')

@section('content')
    <div class="mt-responsive-stack">
        @forelse ($prescriptions as $prescription)
            <div class="mt-card" style="padding:0; overflow:hidden;">
                <div class="mt-responsive-row" style="padding:16px 20px; border-bottom:1px solid #E3F2FD;">
                    <div>
                        <h2 style="font-size:16px; font-weight:700; color:#1A237E;">{{ $prescription->portal_code }}</h2>
                        <p style="font-size:13px; color:#546E7A; margin-top:2px;">
                            Issued by {{ $prescription->doctor->user->name }} — {{ $prescription->prescription_date->format('F d, Y') }}
                        </p>
                    </div>
                    <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap; justify-content:flex-end;">
                        <span class="mt-badge is-{{ $prescription->status }}">{{ ucfirst($prescription->status) }}</span>
                        <a href="{{ route('patient.prescriptions', array_filter(['q' => $searchValue, 'page' => $prescriptions->currentPage(), 'view' => $prescription->prescription_id])) }}"
                           class="mt-btn-primary mt-btn-sm">View Full</a>
                    </div>
                </div>

                <div class="mt-table-wrap is-scroll-5">
                    <table class="mt-table">
                        <thead>
                            <tr>
                                <th>Presc_Detail</th>
                                <th>Medicine ID</th>
                                <th>Medicine Name</th>
                                <th>Category</th>
                                <th>Quantity</th>
                                <th>Price</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($prescription->details as $detail)
                                <tr>
                                    <td>{{ $detail->portal_code }}</td>
                                    <td>{{ $detail->medicine->portal_code }}</td>
                                    <td style="font-weight:500;">{{ $detail->medicine->medicine_name }}</td>
                                    <td>{{ $detail->medicine->category }}</td>
                                    <td>{{ $detail->quantity }} units</td>
                                    <td>₱{{ number_format((float) $detail->medicine->price, 2) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @empty
            <div class="mt-card" style="text-align:center; padding:48px;">
                <svg width="48" height="48" fill="#BBDEFB" viewBox="0 0 24 24" style="margin:0 auto 12px;"><path d="M18.5 2h-13A2.5 2.5 0 0 0 3 4.5v15A2.5 2.5 0 0 0 5.5 22h13a2.5 2.5 0 0 0 2.5-2.5v-15A2.5 2.5 0 0 0 18.5 2zM7 7h10v2H7V7zm0 4h10v2H7v-2zm0 4h7v2H7v-2z"/></svg>
                <p style="color:#90A4AE; font-size:15px;">No prescriptions found.</p>
            </div>
        @endforelse
    </div>

    @include('partials.portal-pagination', ['paginator' => $prescriptions])
@endsection

@section('modal')
    @if ($selectedPrescription)
        <div class="mt-modal-backdrop">
            <div class="mt-modal mt-modal-wide">
                <div class="mt-modal-header">
                    <h2>{{ $selectedPrescription->portal_code }}</h2>
                    <a href="{{ route('patient.prescriptions', array_filter(['q' => $searchValue, 'page' => $prescriptions->currentPage()])) }}"
                       class="mt-modal-close">×</a>
                </div>
                <div class="mt-modal-body">
                    <div class="mt-detail-grid">
                        <div><span>Prescription ID</span><strong>{{ $selectedPrescription->portal_code }}</strong></div>
                        <div><span>Patient ID</span><strong>{{ $selectedPrescription->patient->portal_code }} — {{ $selectedPrescription->patient->user->name }}</strong></div>
                        <div><span>Doctor ID</span><strong>{{ $selectedPrescription->doctor->portal_code }} — {{ $selectedPrescription->doctor->user->name }}</strong></div>
                        <div><span>License No.</span><strong>{{ $selectedPrescription->doctor->license_no }}</strong></div>
                        <div class="full"><span>Prescription Date</span><strong>{{ $selectedPrescription->prescription_date->format('F d, Y') }}</strong></div>
                    </div>

                    <div class="mt-table-wrap" style="margin-top:8px; border:1px solid #E3F2FD; border-radius:10px; overflow:hidden;">
                        <table class="mt-table">
                            <thead>
                                <tr>
                                    <th>Presc_Detail_ID</th>
                                    <th>Medicine_ID</th>
                                    <th>Medicine Name</th>
                                    <th>Qty</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($selectedPrescription->details as $detail)
                                    <tr>
                                        <td>{{ $detail->portal_code }}</td>
                                        <td>{{ $detail->medicine->portal_code }}</td>
                                        <td>
                                            <strong>{{ $detail->medicine->medicine_name }}</strong>
                                            @if ($detail->instructions)
                                                <div style="font-size:12px; color:#546E7A;">{{ $detail->instructions }}</div>
                                            @endif
                                        </td>
                                        <td>{{ $detail->quantity }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-modal-actions">
                        <a href="{{ route('patient.prescriptions', array_filter(['q' => $searchValue, 'page' => $prescriptions->currentPage()])) }}"
                           class="mt-btn-secondary">Close</a>
                        <button type="button" onclick="window.print()" class="mt-btn-primary">Print</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection
