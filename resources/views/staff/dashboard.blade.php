@extends('staff.layout')

@section('content')
    <div style="display:grid; grid-template-columns:2fr 1fr; gap:16px; margin-bottom:20px;">
        <div class="mt-card" style="background: linear-gradient(135deg, #E3F2FD 0%, #FFFFFF 100%); padding:28px;">
            <div style="display:flex; align-items:center; justify-content:space-between; gap:16px; flex-wrap:wrap;">
                <div>
                    <p style="font-size:14px; color:#546E7A; margin-bottom:8px;">Good day, {{ $staff->user->name }}</p>
                    <h1 style="font-size:32px; font-weight:700; color:#1A237E; margin-bottom:10px;">Welcome back</h1>
                    <p style="font-size:14px; color:#546E7A; max-width:560px; line-height:1.6;">Manage sales, inventory, and prescriptions with a clean staff workspace designed to match the rest of the MediTrack portal.</p>
                </div>
                <div class="mt-avatar-lg" style="background:#BBDEFB; color:#0D47A1;">
                    {{ $initials }}
                </div>
            </div>

            <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:16px; margin-top:28px;">
                <div class="mt-card" style="padding:18px; border-radius:16px; background:#fff; border:1px solid #E3F2FD;">
                    <div style="font-size:13px; color:#546E7A; margin-bottom:8px;">Today’s Sales</div>
                    <div style="font-size:28px; font-weight:700; color:#1A237E;">{{ $todaySales }}</div>
                    <div style="font-size:12px; color:#90A4AE; margin-top:8px;">Transactions processed today</div>
                </div>
                <div class="mt-card" style="padding:18px; border-radius:16px; background:#fff; border:1px solid #E3F2FD;">
                    <div style="font-size:13px; color:#546E7A; margin-bottom:8px;">Revenue Today</div>
                    <div style="font-size:28px; font-weight:700; color:#1A237E;">₱{{ number_format((float) $revenueToday, 2) }}</div>
                    <div style="font-size:12px; color:#90A4AE; margin-top:8px;">Recorded from your cash register</div>
                </div>
                <div class="mt-card" style="padding:18px; border-radius:16px; background:#fff; border:1px solid #E3F2FD;">
                    <div style="font-size:13px; color:#546E7A; margin-bottom:8px;">Low Stock Alerts</div>
                    <div style="font-size:28px; font-weight:700; color:#1A237E;">{{ $lowStock }}</div>
                    <div style="font-size:12px; color:#90A4AE; margin-top:8px;">Medicines below safe threshold</div>
                </div>
            </div>
        </div>

        <div class="mt-card" style="padding:24px; display:flex; flex-direction:column; justify-content:space-between; gap:16px;">
            <div>
                <h2 style="font-size:18px; font-weight:700; color:#1A237E; margin-bottom:12px;">Summary</h2>
                <p style="font-size:13px; color:#546E7A; line-height:1.6; margin-bottom:20px;">Quick access to inventory safety, current staff performance, and recent sales details for today’s operations.</p>
                <div style="display:grid; gap:12px;">
                    <div style="display:flex; justify-content:space-between; padding:16px; border-radius:16px; background:#F8FBFF; border:1px solid #BBDEFB;">
                        <span style="font-size:13px; color:#546E7A;">Your role</span>
                        <strong style="color:#1A237E;">{{ $staff->position ?? 'Staff' }}</strong>
                    </div>
                    <div style="display:flex; justify-content:space-between; padding:16px; border-radius:16px; background:#F8FBFF; border:1px solid #BBDEFB;">
                        <span style="font-size:13px; color:#546E7A;">Registered patients</span>
                        <strong style="color:#1A237E;">{{ $patientCount }}</strong>
                    </div>
                </div>
            </div>
            <a href="{{ route('staff.process-sales') }}" class="mt-btn-primary">Start a new sale</a>
        </div>
    </div>

    <div class="mt-card" style="padding:0; overflow:hidden;">
        <div style="padding:16px 20px; border-bottom:1px solid #E3F2FD; display:flex; align-items:center; justify-content:space-between; gap:16px;">
            <div>
                <h2 style="font-size:16px; font-weight:700; color:#1A237E; margin-bottom:4px;">Recent Sales</h2>
                <p style="font-size:13px; color:#546E7A; margin:0;">Latest transactions handled in your staff portal.</p>
            </div>
            <a href="{{ route('staff.sales-record') }}" class="mt-btn-outline">View all sales</a>
        </div>
        <div class="mt-table-wrap">
            <table class="mt-table">
                <thead>
                    <tr>
                        <th>Sale ID</th>
                        <th>Patient</th>
                        <th>Date</th>
                        <th>Total</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentSales as $sale)
                        <tr>
                            <td style="font-weight:500;">{{ $sale->portal_code }}</td>
                            <td>{{ $sale->patient?->user?->name ?? 'Unknown' }}</td>
                            <td>{{ $sale->sale_date?->format('M d, Y h:i A') }}</td>
                            <td style="font-weight:600; color:#1A237E;">₱{{ number_format((float) $sale->total_amount, 2) }}</td>
                            <td>
                                <button type="button" class="mt-btn-outline">Details</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center; padding:40px; color:#90A4AE;">No sales recorded yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
