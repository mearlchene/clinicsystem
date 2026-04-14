@extends('staff.layout')

@section('content')
    <div style="display:flex; align-items:center; justify-content:space-between; gap:16px; margin-bottom:20px;">
        <div>
            <p style="font-size:14px; color:#546E7A; margin-bottom:8px;">Prescription</p>
            <h1 style="font-size:28px; font-weight:700; color:#1A237E; margin-bottom:6px;">Prescription records</h1>
            <p style="font-size:13px; color:#546E7A; line-height:1.6; max-width:680px;">Browse approved prescription orders and review doctor instructions from the staff portal.</p>
        </div>
        <button type="button" class="mt-btn-primary">New prescription</button>
    </div>

    <div class="mt-card">
        <div class="mt-table-wrap">
            <table class="mt-table">
                <thead>
                    <tr>
                        <th>Prescription ID</th>
                        <th>Patient</th>
                        <th>Doctor</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($prescriptions as $prescription)
                        <tr>
                            <td>{{ $prescription->portal_code }}</td>
                            <td>{{ $prescription->patient->user->name ?? 'Unknown' }}</td>
                            <td>{{ $prescription->doctor->user->name ?? 'Unknown' }}</td>
                            <td>{{ $prescription->prescription_date?->format('M d, Y') }}</td>
                            <td>
                                @if($prescription->status === 'processed')
                                    <span style="display:inline-block; padding:6px 10px; border-radius:999px; background:#E3F2FD; color:#0D47A1; font-size:12px; font-weight:700;">Completed</span>
                                @else
                                    <span style="display:inline-block; padding:6px 10px; border-radius:999px; background:#E8F5E9; color:#1B5E20; font-size:12px; font-weight:700;">Pending</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('staff.prescription.view', ['prescription' => $prescription->prescription_id]) }}" class="mt-btn-outline">Details</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; padding:40px; color:#90A4AE;">No prescriptions available.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
