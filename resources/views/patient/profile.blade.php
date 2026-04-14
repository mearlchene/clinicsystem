@extends('patient.layout')

@section('content')
    {{-- Banner --}}
    <div style="background:linear-gradient(135deg,#1565C0 0%,#1976D2 100%); border-radius:14px; padding:28px; display:flex; align-items:center; gap:20px; margin-bottom:20px;">
        <div class="mt-avatar" style="width:80px;height:80px;font-size:28px;font-weight:700;background:rgba(255,255,255,0.25);color:#fff;flex-shrink:0;">
            @if (!empty($patient->user->profile_photo))
                <img src="{{ asset($patient->user->profile_photo) }}" alt="{{ $patient->user->name }}">
            @else
                {{ collect(explode(' ', $patient->user->name))->map(fn ($p) => \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($p, 0, 1)))->take(2)->implode('') }}
            @endif
        </div>
        <div style="flex:1;">
            <h1 style="font-size:24px; font-weight:700; color:#fff; margin-bottom:2px;">{{ $patient->user->name }}</h1>
            <p style="font-size:14px; color:rgba(255,255,255,0.8);">Patient ID: {{ $patient->portal_code }}</p>
        </div>
        <a href="{{ route('patient.profile', ['edit' => 1]) }}"
           style="background:rgba(255,255,255,0.2);color:#fff;border:1.5px solid rgba(255,255,255,0.5);border-radius:8px;padding:9px 18px;font-size:13px;font-weight:600;text-decoration:none;white-space:nowrap;transition:background .15s;"
           onmouseover="this.style.background='rgba(255,255,255,0.3)'"
           onmouseout="this.style.background='rgba(255,255,255,0.2)'">
            Edit Profile
        </a>
    </div>

    <div style="display:grid; grid-template-columns:1fr 340px; gap:16px;">

        {{-- Personal Details --}}
        <div class="mt-card">
            <h2 style="font-size:16px; font-weight:700; color:#1A237E; margin-bottom:16px; padding-bottom:10px; border-bottom:2px solid #E3F2FD;">Personal Details</h2>

            @foreach ([
                ['Patient ID', $patient->portal_code],
                ['Full Name', $patient->user->name],
                ['Age', $patient->age ?? 'N/A'],
                ['Sex', $patient->gender ?? 'N/A'],
                ['Status', $patient->civil_status ?? 'N/A'],
            ] as [$label, $value])
            <div style="display:flex; justify-content:space-between; align-items:center; padding:10px 0; border-bottom:1px solid #F0F7FF;">
                <span style="font-size:13px; color:#546E7A;">{{ $label }}</span>
                <strong style="font-size:14px; color:#1A237E;">{{ $value }}</strong>
            </div>
            @endforeach

            <h3 style="font-size:15px; font-weight:700; color:#1A237E; margin:20px 0 12px; padding-top:8px; border-top:2px solid #E3F2FD;">Contact Information</h3>

            @foreach ([
                ['Contact No.', $patient->user->phone ?? 'N/A'],
                ['Email', $patient->user->email],
                ['Address', $patient->user->address ?? 'N/A'],
            ] as [$label, $value])
            <div style="display:flex; justify-content:space-between; align-items:center; padding:10px 0; border-bottom:1px solid #F0F7FF;">
                <span style="font-size:13px; color:#546E7A;">{{ $label }}</span>
                <strong style="font-size:14px; color:#1A237E;">{{ $value }}</strong>
            </div>
            @endforeach
        </div>

        <div style="display:flex; flex-direction:column; gap:16px;">
            {{-- Medical Info --}}
            <div class="mt-card">
                <h2 style="font-size:16px; font-weight:700; color:#1A237E; margin-bottom:16px; padding-bottom:10px; border-bottom:2px solid #E3F2FD;">Medical Information</h2>
                @foreach ([
                    ['Blood Type', $patient->blood_type ?? 'N/A'],
                    ['Allergies', $patient->allergies ?: 'None listed'],
                    ['Height', $patient->height ? number_format((float)$patient->height, 2).' cm' : 'N/A'],
                    ['Weight', $patient->weight ? number_format((float)$patient->weight, 2).' kg' : 'N/A'],
                    ['Existing Conditions', $patient->existing_conditions ?: 'None listed'],
                ] as [$label, $value])
                <div style="display:flex; justify-content:space-between; align-items:center; padding:10px 0; border-bottom:1px solid #F0F7FF;">
                    <span style="font-size:13px; color:#546E7A;">{{ $label }}</span>
                    <strong style="font-size:14px; color:#1A237E;">{{ $value }}</strong>
                </div>
                @endforeach
            </div>

            {{-- Summary --}}
            <div class="mt-card">
                <h2 style="font-size:16px; font-weight:700; color:#1A237E; margin-bottom:16px; padding-bottom:10px; border-bottom:2px solid #E3F2FD;">Summary</h2>
                @foreach ([
                    ['Total Prescription', $prescriptionCount],
                    ['Total Purchase', $purchaseCount],
                    ['Total Spent', '₱'.number_format($totalSpent, 2)],
                ] as [$label, $value])
                <div style="display:flex; justify-content:space-between; align-items:center; padding:10px 0; border-bottom:1px solid #F0F7FF;">
                    <span style="font-size:13px; color:#546E7A;">{{ $label }}</span>
                    <strong style="font-size:15px; color:#1565C0; font-weight:700;">{{ $value }}</strong>
                </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection

@section('modal')
    @if (request()->has('edit'))
        <div class="mt-modal-backdrop">
            <div class="mt-modal mt-modal-wide">
                <div class="mt-modal-header">
                    <h2>Edit Profile</h2>
                    <a href="{{ route('patient.profile') }}" class="mt-modal-close">×</a>
                </div>
                <div class="mt-modal-body">
                    <form method="POST" action="{{ route('patient.profile.update') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')

                        <div class="mt-form-grid">
                            <label class="mt-form-field full">
                                <span>Profile Photo</span>
                                <input type="file" name="profile_photo" accept="image/*">
                            </label>
                            <label class="mt-form-field">
                                <span>Full Name</span>
                                <input type="text" name="name" value="{{ old('name', $patient->user->name) }}" required>
                            </label>
                            <label class="mt-form-field">
                                <span>Age</span>
                                <input type="number" value="{{ $patient->age ?? '' }}" disabled style="opacity:.6;cursor:not-allowed;">
                            </label>

                            <label class="mt-form-field">
                                <span>Sex</span>
                                <select name="gender">
                                    @foreach (['Female', 'Male', 'Prefer not to say'] as $g)
                                        <option value="{{ $g }}" @selected(old('gender', $patient->gender) === $g)>{{ $g }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <label class="mt-form-field">
                                <span>Status</span>
                                <select name="civil_status">
                                    @foreach (['Single', 'Married', 'Widowed', 'Separated'] as $cs)
                                        <option value="{{ $cs }}" @selected(old('civil_status', $patient->civil_status) === $cs)>{{ $cs }}</option>
                                    @endforeach
                                </select>
                            </label>

                            <label class="mt-form-field full">
                                <span>Contact No.</span>
                                <input type="text" name="phone" value="{{ old('phone', $patient->user->phone) }}">
                            </label>
                            <label class="mt-form-field full">
                                <span>Email</span>
                                <input type="email" name="email" value="{{ old('email', $patient->user->email) }}" required>
                            </label>
                            <label class="mt-form-field full">
                                <span>Address</span>
                                <input type="text" name="address" value="{{ old('address', $patient->user->address) }}">
                            </label>
                            <label class="mt-form-field full">
                                <span>Blood Type</span>
                                <input type="text" name="blood_type" value="{{ old('blood_type', $patient->blood_type) }}">
                            </label>
                            <label class="mt-form-field full">
                                <span>Allergies</span>
                                <input type="text" name="allergies" value="{{ old('allergies', $patient->allergies) }}">
                            </label>
                            <label class="mt-form-field full">
                                <span>Existing Conditions</span>
                                <input type="text" name="existing_conditions" value="{{ old('existing_conditions', $patient->existing_conditions) }}">
                            </label>
                            <label class="mt-form-field">
                                <span>Birth Date</span>
                                <input type="date" name="birth_date" value="{{ old('birth_date', optional($patient->birth_date)->format('Y-m-d')) }}">
                            </label>
                            <label class="mt-form-field">
                                <span>Height (cm)</span>
                                <input type="number" step="0.01" name="height" value="{{ old('height', $patient->height) }}">
                            </label>
                            <label class="mt-form-field">
                                <span>Weight (kg)</span>
                                <input type="number" step="0.01" name="weight" value="{{ old('weight', $patient->weight) }}">
                            </label>
                        </div>

                        <div class="mt-modal-actions">
                            <a href="{{ route('patient.profile') }}" class="mt-btn-secondary">Close</a>
                            <button type="submit" class="mt-btn-primary">Save Changes</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endsection