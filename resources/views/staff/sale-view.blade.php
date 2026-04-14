@extends('staff.layout')

@section('content')
    <div style="display:flex; align-items:center; justify-content:space-between; gap:16px; margin-bottom:20px;">
        <div>
            <p style="font-size:14px; color:#546E7A; margin-bottom:8px;">Sale Detail</p>
            <h1 style="font-size:28px; font-weight:700; color:#1A237E; margin-bottom:6px;">{{ $sale->portal_code }}</h1>
            <p style="font-size:13px; color:#546E7A; line-height:1.6; max-width:680px;">Review the completed sale, payment summary, and medicine items.</p>
        </div>
        <a href="{{ route('staff.sales-record') }}" class="mt-btn-secondary">Back to record</a>
    </div>

    <div class="mt-card" style="margin-bottom:20px;">
        <div class="mt-detail-grid">
            <div>
                <span>Patient</span>
                <strong>{{ $sale->patient?->user?->name ?? 'Unknown' }}</strong>
            </div>
            <div>
                <span>Staff</span>
                <strong>{{ $sale->staff?->user?->name ?? 'Unknown' }}</strong>
            </div>
            <div>
                <span>Sale Date</span>
                <strong>{{ $sale->sale_date?->format('M d, Y h:i A') }}</strong>
            </div>
            <div>
                <span>Total Amount</span>
                <strong>₱{{ number_format((float) $sale->total_amount, 2) }}</strong>
            </div>
        </div>
    </div>

    <div class="mt-card">
        <div style="display:flex; align-items:center; justify-content:space-between; gap:16px; margin-bottom:18px;">
            <div>
                <h2 style="font-size:18px; font-weight:700; color:#1A237E; margin:0;">Sale items</h2>
                <p style="font-size:13px; color:#546E7A; margin:6px 0 0;">Medicines included in this sale and their totals.</p>
            </div>
        </div>

        <div class="mt-table-wrap">
            <table class="mt-table">
                <thead>
                    <tr>
                        <th>Medicine</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($sale->details as $detail)
                        <tr>
                            <td>{{ $detail->medicine?->medicine_name ?? 'Unknown' }}</td>
                            <td>₱{{ number_format((float) $detail->price, 2) }}</td>
                            <td>{{ $detail->quantity }}</td>
                            <td>₱{{ number_format((float) $detail->subtotal, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
