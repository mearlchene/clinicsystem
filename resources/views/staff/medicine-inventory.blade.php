@extends('staff.layout')

@section('content')
    <div style="display:flex; align-items:center; justify-content:space-between; gap:16px; margin-bottom:20px;">
        <div>
            <p style="font-size:14px; color:#546E7A; margin-bottom:8px;">Medicine Inventory</p>
            <h1 style="font-size:28px; font-weight:700; color:#1A237E; margin-bottom:6px;">Stock management</h1>
            <p style="font-size:13px; color:#546E7A; line-height:1.6; max-width:680px;">Monitor medicine stock counts, expiry dates, and low inventory warnings in a polished staff dashboard.</p>
        </div>
        <button type="button" class="mt-btn-primary">Add medicine</button>
    </div>

    <div class="mt-card">
        <div class="mt-table-wrap">
            <table class="mt-table">
                <thead>
                    <tr>
                        <th>Medicine ID</th>
                        <th>Medicine Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Expiry Date</th>
                        <th>Stock Qty</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($medicines as $medicine)
                        <tr>
                            <td>{{ $medicine->portal_code }}</td>
                            <td>{{ $medicine->medicine_name }}</td>
                            <td>{{ $medicine->category }}</td>
                            <td>₱{{ number_format((float) $medicine->price, 2) }}</td>
                            <td>{{ $medicine->expiry_date?->format('M d, Y') }}</td>
                            <td>
                                <span class="mt-badge {{ $medicine->stock_qty <= 10 ? 'is-low-stock' : 'is-stock-safe' }}">{{ $medicine->stock_qty }}</span>
                            </td>
                            <td>
                                <button type="button" class="mt-btn-secondary mt-btn-sm">Edit</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
