@extends('patient.layout')

@section('content')
    {{-- Metric cards --}}
    <div class="mt-responsive-grid-stats-3" style="margin-bottom:20px;">
        @foreach ([
            ['label' => 'Purchase Records', 'value' => $purchaseCount, 'sub' => '₱'.number_format($totalSpent, 2).' total', 'icon' => 'M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2M9 5a2 2 0 0 0 2 2h2a2 2 0 0 0 2-2M9 5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2m-6 9l2 2 4-4'],
            ['label' => 'Prescriptions', 'value' => $prescriptionCount, 'sub' => 'Total prescriptions', 'icon' => 'M18.5 2h-13A2.5 2.5 0 0 0 3 4.5v15A2.5 2.5 0 0 0 5.5 22h13a2.5 2.5 0 0 0 2.5-2.5v-15A2.5 2.5 0 0 0 18.5 2zM7 7h10v2H7V7zm0 4h10v2H7v-2zm0 4h7v2H7v-2z'],
            ['label' => 'Medicine Items', 'value' => $medicineItemCount, 'sub' => 'Unique medicines', 'icon' => 'M6.5 3.5a2 2 0 0 1 4 0L12 5h4a1 1 0 0 1 0 2h-.5l-1 12H9.5l-1-12H8a1 1 0 0 1 0-2h4l-.5-1.5a2 2 0 0 1-5 0z'],
        ] as $m)
        <div class="mt-card" style="display:flex; align-items:center; gap:16px;">
            <div style="width:48px;height:48px;border-radius:12px;background:#E3F2FD;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <svg width="24" height="24" fill="#1565C0" viewBox="0 0 24 24"><path d="{{ $m['icon'] }}"/></svg>
            </div>
            <div style="flex:1; min-width:0; display:grid; grid-template-columns:1fr auto; column-gap:12px; row-gap:4px; align-items:center;">
                <div style="font-size:13px; font-weight:600; color:#546E7A;">{{ $m['label'] }}</div>
                <div style="font-size:28px; font-weight:700; color:#1A237E; line-height:1; text-align:right; grid-row:1 / span 2; grid-column:2;">{{ $m['value'] }}</div>
                <div style="font-size:12px; color:#90A4AE;">{{ $m['sub'] }}</div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Table --}}
    <div class="mt-card" style="padding:0; overflow:hidden;">
        <div style="padding:16px 20px; border-bottom:1px solid #E3F2FD;">
            <h2 style="font-size:16px; font-weight:700; color:#1A237E;">Purchase History</h2>
        </div>
        <div class="mt-table-wrap">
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
                            <td style="font-weight:600; color:#1A237E;">₱{{ number_format((float) $sale->total_amount, 2) }}</td>
                            <td>
                                <a href="{{ route('patient.medical-records', array_filter(['q' => $searchValue, 'page' => $sales->currentPage(), 'sale' => $sale->sale_id])) }}"
                                   class="mt-btn-outline">Details</a>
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

    @include('partials.portal-pagination', ['paginator' => $sales])
@endsection

@section('modal')
    @if ($selectedSale)
        <div class="mt-modal-backdrop">
            <div class="mt-modal mt-modal-wide">
                <div class="mt-modal-header">
                    <h2>{{ $selectedSale->portal_code }}</h2>
                    <a href="{{ route('patient.medical-records', array_filter(['q' => $searchValue, 'page' => $sales->currentPage()])) }}"
                       class="mt-modal-close">×</a>
                </div>
                <div class="mt-modal-body">
                    <div class="mt-detail-grid">
                        <div><span>Sale ID</span><strong>{{ $selectedSale->portal_code }}</strong></div>
                        <div><span>Patient ID</span><strong>{{ $selectedSale->patient->portal_code }} — {{ $selectedSale->patient->user->name }}</strong></div>
                        <div><span>Staff ID</span><strong>{{ $selectedSale->staff->portal_code }} — {{ $selectedSale->staff->user->name }}</strong></div>
                        <div><span>Sale Date</span><strong>{{ $selectedSale->sale_date->format('F d, Y') }}</strong></div>
                        <div class="full">
                            <span>Total Amount</span>
                            <strong style="font-size:20px; color:#1565C0;">₱{{ number_format((float) $selectedSale->total_amount, 2) }}</strong>
                        </div>
                    </div>

                    <div class="mt-table-wrap" style="border:1px solid #E3F2FD; border-radius:10px; overflow:hidden;">
                        <table class="mt-table">
                            <thead>
                                <tr>
                                    <th>Sale_Detail_ID</th>
                                    <th>Medicine_ID</th>
                                    <th>Medicine</th>
                                    <th>Qty</th>
                                    <th>Price</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($selectedSale->details as $detail)
                                    <tr>
                                        <td>{{ $detail->portal_code }}</td>
                                        <td>{{ $detail->medicine->portal_code }}</td>
                                        <td style="font-weight:500;">{{ $detail->medicine->medicine_name }}</td>
                                        <td>{{ $detail->quantity }}</td>
                                        <td>₱{{ number_format((float) $detail->price, 2) }}</td>
                                        <td style="font-weight:600;">₱{{ number_format((float) $detail->subtotal, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-modal-actions">
                        <a href="{{ route('patient.medical-records', array_filter(['q' => $searchValue, 'page' => $sales->currentPage()])) }}"
                           class="mt-btn-secondary">Close</a>
                        <button type="button" onclick="window.print()" class="mt-btn-primary">Print Receipt</button>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection
