@extends('staff.layout')

@section('content')
    <div class="mt-responsive-row" style="margin-bottom:20px;">
        <div>
            <p style="font-size:14px; color:#546E7A; margin-bottom:8px;">Sales Record</p>
            <h1 style="font-size:28px; font-weight:700; color:#1A237E; margin-bottom:6px;">Transaction history</h1>
            <p style="font-size:13px; color:#546E7A; line-height:1.6; max-width:680px;">Review completed sales, patient details, and staff activity in one unified record table.</p>
        </div>
        <a href="{{ route('staff.process-sales') }}" class="mt-btn-primary">New Sale</a>
    </div>

    <div class="mt-card">
        <div class="mt-table-wrap is-scroll-5">
            <table class="mt-table">
                <thead>
                    <tr>
                        <th>Sale ID</th>
                        <th>Patient</th>
                        <th>Staff</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sales as $sale)
                        <tr>
                            <td>{{ $sale->portal_code }}</td>
                            <td>{{ $sale->patient?->user?->name ?? 'Unknown' }}</td>
                            <td>{{ $sale->staff?->user?->name ?? 'Unknown' }}</td>
                            <td>{{ $sale->sale_date?->format('M d, Y') }}</td>
                            <td style="font-weight:600; color:#1A237E;">₱{{ number_format((float) $sale->total_amount, 2) }}</td>
                            <td>
                                <a href="{{ route('staff.sale.view', ['sale' => $sale->sale_id]) }}" class="mt-btn-outline">View Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; padding:40px; color:#90A4AE;">No sales records available.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @include('partials.portal-pagination', ['paginator' => $sales])
@endsection
