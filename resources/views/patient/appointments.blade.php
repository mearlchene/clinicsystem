@extends('patient.layout')

@section('content')
    @php
        $baseFilters = array_filter(['q' => $searchValue]);
        $bookOpen = request()->has('book') || $selectedAppointment;
    @endphp

    <style>
        @media (max-width: 640px) {
            .pt-appointments-toolbar-btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>

    <div class="mt-toolbar">
        <div class="mt-chips">
            @foreach ([
                'all'       => ['label' => 'All',       'class' => ''],
                'pending'   => ['label' => 'Pending',   'class' => 'is-pending'],
                'approved'  => ['label' => 'Approved',  'class' => 'is-approved'],
                'completed' => ['label' => 'Completed', 'class' => 'is-completed'],
                'cancelled' => ['label' => 'Cancelled', 'class' => 'is-cancelled'],
            ] as $filterValue => $meta)
                <a
                    href="{{ route('patient.appointments', array_filter([...$baseFilters, 'status' => $filterValue !== 'all' ? $filterValue : null])) }}"
                    class="mt-chip {{ $meta['class'] }} {{ $status === $filterValue ? 'is-active' : '' }}"
                >{{ $meta['label'] }}</a>
            @endforeach
        </div>

        <a href="{{ route('patient.appointments', [...$baseFilters, 'status' => $status !== 'all' ? $status : null, 'book' => 1]) }}"
           class="mt-btn-primary pt-appointments-toolbar-btn">
            <svg width="16" height="16" fill="currentColor" viewBox="0 0 24 24"><path d="M19 3h-1V1h-2v2H8V1H6v2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2zm-7 3h2v2h2v2h-2v2h-2v-2H8V8h2V6z"/></svg>
            Book Appointment
        </a>
    </div>

    <div class="mt-card" style="padding:0; overflow:hidden;">
        <div class="mt-table-wrap is-scroll-5">
            <table class="mt-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Doctor</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($appointments as $appointment)
                        <tr>
                            <td style="font-weight:500;">{{ $appointment->appointment_date->format('M d, Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($appointment->preferred_time)->format('h:iA') }}</td>
                            <td>{{ $appointment->doctor->user->name }}</td>
                            <td>{{ $appointment->appointment_type }}</td>
                            <td>
                                <span class="mt-badge is-{{ $appointment->status }}">
                                    {{ ucfirst($appointment->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="mt-actions">
                                    @if (! in_array($appointment->status, ['completed', 'cancelled'], true))
                                        <a href="{{ route('patient.appointments', [...$baseFilters, 'status' => $status !== 'all' ? $status : null, 'page' => $appointments->currentPage(), 'reschedule' => $appointment->appointment_id]) }}"
                                           class="mt-btn-outline">Reschedule</a>

                                        <form method="POST" action="{{ route('patient.appointments.cancel', $appointment) }}" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="mt-btn-danger">Cancel</button>
                                        </form>
                                    @endif

                                    <a href="{{ route('patient.appointments', [...$baseFilters, 'status' => $status !== 'all' ? $status : null, 'page' => $appointments->currentPage(), 'view' => $appointment->appointment_id]) }}"
                                       class="mt-btn-outline">View</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; padding:40px; color:#90A4AE;">
                                No appointments found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @include('partials.portal-pagination', ['paginator' => $appointments])
@endsection

@section('modal')
    @if ($bookOpen)
        @php
            $editing = $selectedAppointment !== null;
            $closeRoute = route('patient.appointments', array_filter(['status' => $status !== 'all' ? $status : null, 'q' => $searchValue, 'page' => $appointments->currentPage()]));
            $formAction = $editing ? route('patient.appointments.update', $selectedAppointment) : route('patient.appointments.store');
        @endphp

        <div class="mt-modal-backdrop">
            <div class="mt-modal mt-modal-wide">
                <div class="mt-modal-header">
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div style="width:36px;height:36px;border-radius:8px;background:#E3F2FD;display:flex;align-items:center;justify-content:center;">
                            <svg width="20" height="20" fill="#1565C0" viewBox="0 0 24 24"><path d="M19 3h-1V1h-2v2H8V1H6v2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V5a2 2 0 0 0-2-2z"/></svg>
                        </div>
                        <h2>{{ $editing ? 'Reschedule Appointment' : 'Book an Appointment' }}</h2>
                    </div>
                    <a href="{{ $closeRoute }}" class="mt-modal-close">×</a>
                </div>

                <div class="mt-modal-body">
                    <form method="POST" action="{{ $formAction }}">
                        @csrf
                        @if ($editing) @method('PATCH') @endif

                        <div style="margin-bottom:14px;">
                            <label class="mt-form-field">
                                <span>Doctor</span>
                                <select name="doctor_id" class="mt-select-no-arrow" required>
                                    @foreach ($doctors as $doctor)
                                        <option value="{{ $doctor->doctor_id }}"
                                            @selected(old('doctor_id', $selectedAppointment?->doctor_id) == $doctor->doctor_id)>
                                            {{ $doctor->portal_code }} - {{ $doctor->user->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </label>
                        </div>

                        <div class="mt-form-grid" style="margin-bottom:14px;">
                            <label class="mt-form-field">
                                <span>Preferred Date</span>
                                <input type="date" name="appointment_date"
                                    value="{{ old('appointment_date', optional($selectedAppointment?->appointment_date)->format('Y-m-d')) }}"
                                    required>
                            </label>
                            <label class="mt-form-field">
                                <span>Preferred Time</span>
                                <input type="time" name="preferred_time"
                                    value="{{ old('preferred_time', $selectedAppointment ? \Carbon\Carbon::parse($selectedAppointment->preferred_time)->format('H:i') : '09:00') }}"
                                    required>
                            </label>
                        </div>

                        <div style="margin-bottom:14px;">
                            <label class="mt-form-field">
                                <span>Appointment Type</span>
                                <select name="appointment_type" required>
                                    @foreach (['General Check', 'Check-up', 'Follow up', 'Consultation'] as $type)
                                        <option value="{{ $type }}" @selected(old('appointment_type', $selectedAppointment?->appointment_type) === $type)>{{ $type }}</option>
                                    @endforeach
                                </select>
                            </label>
                        </div>

                        <div style="margin-bottom:4px;">
                            <label class="mt-form-field">
                                <span>Reason for Visit/Notes (Optional)</span>
                                <textarea name="reason" rows="4" placeholder="Briefly describe your concern">{{ old('reason', $selectedAppointment?->reason) }}</textarea>
                            </label>
                        </div>

                        <div class="mt-modal-actions">
                            <a href="{{ $closeRoute }}" class="mt-btn-secondary">Cancel</a>
                            <button type="submit" class="mt-btn-primary">
                                {{ $editing ? 'Save Changes' : 'Confirm Booking' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    @if ($selectedViewAppointment)
        <div class="mt-modal-backdrop">
            <div class="mt-modal">
                <div class="mt-modal-header">
                    <h2>{{ $selectedViewAppointment->portal_code }}</h2>
                    <a href="{{ route('patient.appointments', array_filter(['status' => $status !== 'all' ? $status : null, 'q' => $searchValue, 'page' => $appointments->currentPage()])) }}"
                       class="mt-modal-close">×</a>
                </div>
                <div class="mt-modal-body">
                    <div class="mt-detail-grid">
                        <div><span>Date</span><strong>{{ $selectedViewAppointment->appointment_date->format('F d, Y') }}</strong></div>
                        <div><span>Time</span><strong>{{ \Carbon\Carbon::parse($selectedViewAppointment->preferred_time)->format('h:i A') }}</strong></div>
                        <div><span>Doctor</span><strong>{{ $selectedViewAppointment->doctor->portal_code }} — {{ $selectedViewAppointment->doctor->user->name }}</strong></div>
                        <div><span>Status</span>
                            <strong><span class="mt-badge is-{{ $selectedViewAppointment->status }}">{{ ucfirst($selectedViewAppointment->status) }}</span></strong>
                        </div>
                        <div class="full"><span>Reason / Notes</span><strong>{{ $selectedViewAppointment->reason ?: 'No additional notes provided.' }}</strong></div>
                    </div>
                    <div class="mt-modal-actions">
                        <a href="{{ route('patient.appointments', array_filter(['status' => $status !== 'all' ? $status : null, 'q' => $searchValue, 'page' => $appointments->currentPage()])) }}"
                           class="mt-btn-secondary">Close</a>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection
