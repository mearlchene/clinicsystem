@extends('staff.layout')

@section('content')
    <div class="mt-card" style="padding:24px; max-width:860px; margin:auto;">
        <div style="display:flex; justify-content:space-between; align-items:center; gap:16px; margin-bottom:20px; flex-wrap:wrap;">
            <div>
                <h2 style="font-size:20px; font-weight:700; color:#1A237E; margin-bottom:6px;">{{ $prescription->portal_code }}</h2>
                <p style="font-size:13px; color:#546E7A;">Prescription for {{ $prescription->patient->user->name }}</p>
            </div>
            <div class="mt-button-row" style="gap:10px;">
                <a href="{{ route('staff.prescriptions') }}" class="mt-btn-secondary">Back</a>
                <button type="button" id="open-prescription-payment-modal" class="mt-btn-primary" {{ $prescription->status === 'processed' ? 'disabled' : '' }}>
                    {{ $prescription->status === 'processed' ? 'Payment completed' : 'Process payment' }}
                </button>
            </div>
        </div>

        @if ($errors->any())
            <div class="mt-flash" style="background:#FFEBEE; color:#C62828; border:1px solid #EF9A9A; margin-bottom:16px;">
                {{ $errors->first() }}
            </div>
        @endif

        @php
            $prescriptionTotal = $prescription->details->sum(fn ($detail) => $detail->quantity * (float) $detail->medicine->price);
        @endphp

        <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; margin-bottom:24px;">
            <div style="display:grid; gap:10px;">
                <div><span style="font-size:12px; color:#546E7A;">Patient</span><strong style="display:block; color:#1A237E;">{{ $prescription->patient->user->name }}</strong></div>
                <div><span style="font-size:12px; color:#546E7A;">Prescription Date</span><strong style="display:block; color:#1A237E;">{{ $prescription->prescription_date->format('F d, Y') }}</strong></div>
            </div>
            <div style="display:grid; gap:10px; text-align:right;">
                <div><span style="font-size:12px; color:#546E7A;">Doctor</span><strong style="display:block; color:#1A237E;">{{ $prescription->doctor->user->name }}</strong></div>
                <div><span style="font-size:12px; color:#546E7A;">Status</span><strong style="display:block; color:#1A237E;">{{ ucfirst($prescription->status) }}</strong></div>
            </div>
        </div>

        @if ($prescription->status !== 'processed')
            <form method="POST" action="{{ route('staff.prescription.update', ['prescription' => $prescription->prescription_id]) }}">
                @csrf
                @method('PATCH')
        @endif

        <div style="background:#F8FBFF; border:1px solid #BBDEFB; border-radius:16px; padding:18px;">
            <div style="display:grid; grid-template-columns:1fr 1fr 1fr minmax(100px, 120px) 2fr; gap:10px; font-size:12px; color:#546E7A; font-weight:700; margin-bottom:12px; text-transform:uppercase; letter-spacing:0.05em;">
                <span>Detail ID</span>
                <span>Medicine ID</span>
                <span>Medicine Name</span>
                <span>Qty</span>
                <span>Doctor Instructions</span>
            </div>
            @foreach ($prescription->details as $detail)
                <div style="display:grid; grid-template-columns:1fr 1fr 1fr minmax(100px, 120px) 2fr; gap:10px; align-items:start; padding:14px 0; border-top:1px solid #E3F2FD; color:#1A237E;">
                    <span>{{ $detail->presc_detail_id }}</span>
                    <span>{{ $detail->medicine->portal_code ?? 'M-'.str_pad($detail->medicine_id, 3, '0', STR_PAD_LEFT) }}</span>
                    <span>{{ $detail->medicine->medicine_name }}</span>
                    @if ($prescription->status !== 'processed')
                        <input type="number" name="details[{{ $detail->presc_detail_id }}][quantity]" value="{{ old('details.'.$detail->presc_detail_id.'.quantity', $detail->quantity) }}" min="1" style="width:100%; padding:10px 12px; border:1.5px solid #BBDEFB; border-radius:12px; background:#FFF; color:#1A237E; font-size:14px;" required />
                    @else
                        <span>{{ $detail->quantity }}</span>
                    @endif
                    <span style="white-space:pre-wrap;">{{ $detail->instructions ?? 'No instructions provided.' }}</span>
                </div>
            @endforeach
        </div>

        @if ($prescription->status !== 'processed')
                <div style="margin-top:20px; display:flex; justify-content:flex-end; gap:12px; flex-wrap:wrap;">
                    <button type="submit" class="mt-btn-primary">Save changes</button>
                </div>
            </form>
        @endif

        <div id="prescription-payment-modal" class="mt-modal-backdrop" style="display:none;">
            <div class="mt-modal mt-modal-wide">
                <div class="mt-modal-header">
                    <h2>Process prescription payment</h2>
                    <button type="button" class="mt-modal-close" id="close-prescription-payment-modal">&times;</button>
                </div>
                <form id="prescription-payment-form" method="POST" action="{{ route('staff.prescription.process', ['prescription' => $prescription->prescription_id]) }}">
                    @csrf
                    <div class="mt-modal-body">
                        <div class="mt-form-field">
                            <label>Prescription</label>
                            <input type="text" value="{{ $prescription->portal_code }}" readonly>
                        </div>
                        <div class="mt-form-field">
                            <label>Patient</label>
                            <input type="text" value="{{ $prescription->patient->user->name }}" readonly>
                        </div>
                        <div class="mt-form-field">
                            <label>Payment method</label>
                            <select name="payment_method" id="prescription-payment-method">
                                <option value="Cash">Cash</option>
                                <option value="Card">Card</option>
                                <option value="GCash">GCash</option>
                            </select>
                        </div>
                        <div class="mt-form-field">
                            <label for="prescription-amount-paid">Amount paid</label>
                            <input id="prescription-amount-paid" name="amount_paid" type="number" min="0" step="0.01" value="{{ number_format($prescriptionTotal, 2, '.', '') }}" />
                        </div>
                        <div style="display:grid; gap:8px; margin-top:12px;">
                            <div style="display:flex; justify-content:space-between; font-size:14px; color:#546E7A;"><span>Total due</span><strong id="prescription-modal-total">₱{{ number_format($prescriptionTotal, 2) }}</strong></div>
                            <div style="display:flex; justify-content:space-between; font-size:14px; color:#546E7A;"><span>Change</span><strong id="prescription-modal-change">₱0.00</strong></div>
                        </div>
                        <div id="prescription-modal-error" style="display:none; color:#C62828; margin-top:12px; font-size:13px;"></div>
                        <input type="hidden" id="prescription-total-hidden" value="{{ number_format($prescriptionTotal, 2, '.', '') }}">
                    </div>
                    <div class="mt-modal-actions" style="justify-content:flex-end; gap:12px; flex-wrap:wrap;">
                        <button type="button" class="mt-btn-secondary" id="cancel-prescription-payment-modal" style="min-width:120px;">Cancel</button>
                        <button type="button" class="mt-btn-primary" id="confirm-prescription-payment-modal" style="min-width:160px;">Confirm payment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const paymentModal = document.getElementById('prescription-payment-modal');
            const openModalButton = document.getElementById('open-prescription-payment-modal');
            const closeModalButton = document.getElementById('close-prescription-payment-modal');
            const cancelModalButton = document.getElementById('cancel-prescription-payment-modal');
            const confirmModalButton = document.getElementById('confirm-prescription-payment-modal');
            const amountPaidInput = document.getElementById('prescription-amount-paid');
            const modalTotal = document.getElementById('prescription-modal-total');
            const modalChange = document.getElementById('prescription-modal-change');
            const modalError = document.getElementById('prescription-modal-error');
            const form = document.getElementById('prescription-payment-form');
            const totalAmount = Number(document.getElementById('prescription-total-hidden').value);

            function formatMoney(value) {
                return '₱' + Number(value).toFixed(2);
            }

            function updatePrescriptionChange() {
                const paid = Number(amountPaidInput.value) || 0;
                modalChange.textContent = formatMoney(Math.max(0, paid - totalAmount));
            }

            function showPrescriptionModal() {
                paymentModal.style.display = 'flex';
                modalError.style.display = 'none';
            }

            function hidePrescriptionModal() {
                paymentModal.style.display = 'none';
                modalError.style.display = 'none';
            }

            if (openModalButton) {
                openModalButton.addEventListener('click', function () {
                    updatePrescriptionChange();
                    showPrescriptionModal();
                });
            }

            if (closeModalButton) {
                closeModalButton.addEventListener('click', hidePrescriptionModal);
            }

            if (cancelModalButton) {
                cancelModalButton.addEventListener('click', hidePrescriptionModal);
            }

            if (amountPaidInput) {
                amountPaidInput.addEventListener('input', updatePrescriptionChange);
            }

            if (confirmModalButton) {
                confirmModalButton.addEventListener('click', function () {
                    const paid = Number(amountPaidInput.value) || 0;

                    if (paid < totalAmount) {
                        modalError.textContent = 'Amount paid must be at least the total prescription amount.';
                        modalError.style.display = 'block';
                        return;
                    }

                    form.submit();
                });
            }
        });
    </script>
@endsection
