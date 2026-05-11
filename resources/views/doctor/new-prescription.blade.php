@extends('doctor.layout')

@section('content')
    <form id="new-prescription-form" method="POST" action="{{ route('doctor.prescriptions.store') }}">
        @csrf
        <input type="hidden" name="patient_id" id="patient-id-input" />
        <div class="mt-responsive-grid-aside-420">
            <div class="mt-card" style="padding:24px;">
                <div class="mt-responsive-row" style="margin-bottom:20px;">
                    <div>
                        <h2 style="font-size:18px; font-weight:700; color:#1A237E; margin-bottom:6px;">New Prescription</h2>
                        <p style="font-size:13px; color:#546E7A;">Create a prescription and add medicines to the cart.</p>
                    </div>
                    <span class="mt-badge is-approved">Ready</span>
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-bottom:18px;">
                    <div style="display:flex; flex-direction:column; gap:8px;">
                        <span style="font-size:12px; color:#546E7A;">Patient ID</span>
                        <select id="patient-select" style="padding:12px 14px; border:1.5px solid #BBDEFB; border-radius:12px; background:#F8FBFF; color:#1A237E; font-size:14px;">
                            @foreach ($patients as $patient)
                                <option value="{{ $patient->patient_id }}">{{ $patient->portal_code }} — {{ $patient->user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div style="display:flex; flex-direction:column; gap:8px;">
                        <span style="font-size:12px; color:#546E7A;">Doctor ID</span>
                        <input type="text" value="{{ $doctor->portal_code }}" readonly style="padding:12px 14px; border:1.5px solid #BBDEFB; border-radius:12px; background:#F8FBFF; color:#1A237E; font-size:14px;" />
                    </div>
                </div>

                <div style="display:flex; flex-direction:column; gap:10px; margin-bottom:18px;">
                    <span style="font-size:12px; color:#546E7A;">Prescription Date</span>
                    <input id="sale-date" name="prescription_date" type="date" value="{{ now()->format('Y-m-d') }}" style="padding:12px 14px; border:1.5px solid #BBDEFB; border-radius:12px; background:#F8FBFF; color:#1A237E; font-size:14px;" />
                </div>

                <div style="background:#F8FBFF; border:1px solid #BBDEFB; border-radius:16px; padding:18px;">
                    <div style="font-size:14px; font-weight:700; color:#1A237E; margin-bottom:12px;">Medicine Table</div>
                    <div style="display:grid; grid-template-columns:1fr 2fr 1fr; gap:12px; font-size:12px; color:#546E7A; padding-bottom:8px; border-bottom:1px solid #E3F2FD; margin-bottom:10px;">
                        <span>ID</span><span>Medicine</span><span>Action</span>
                    </div>
                    @foreach ($medicines as $medicine)
                        <div style="display:grid; grid-template-columns:1fr 2fr 1fr; gap:12px; align-items:center; padding:10px 0; border-bottom:1px solid #E3F2FD; font-size:14px; color:#1A237E;">
                            <span>{{ $medicine->portal_code ?? 'M-'.str_pad($medicine->medicine_id, 3, '0', STR_PAD_LEFT) }}</span>
                            <span>{{ $medicine->medicine_name }}</span>
                            <button type="button" class="mt-btn-primary mt-btn-sm mt-btn-table add-medicine-btn"
                                data-id="{{ $medicine->medicine_id }}"
                                data-code="{{ $medicine->portal_code ?? 'M-'.str_pad($medicine->medicine_id, 3, '0', STR_PAD_LEFT) }}"
                                data-name="{{ $medicine->medicine_name }}"
                            >
                                + Add
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="mt-card" style="padding:24px;">
                <div class="mt-responsive-row" style="margin-bottom:14px;">
                    <h3 style="font-size:16px; font-weight:700; color:#1A237E; margin:0;">Medicine Cart</h3>
                    <span id="cart-summary" style="font-size:13px; color:#546E7A;">0 items</span>
                </div>

                <div id="cart-items" style="display:flex; flex-direction:column; gap:14px; margin-bottom:24px;">
                    <div style="text-align:center; color:#90A4AE;">Select medicines from the table to build the cart.</div>
                </div>

                <div id="prescription-details" style="display:none;"></div>

                <div class="mt-button-row">
                    <button type="button" id="clear-cart" class="mt-btn-secondary">Clear</button>
                    <button type="submit" id="issue-prescription" class="mt-btn-primary">Issue Prescription</button>
                </div>
            </div>
        </div>
    </form>
@endsection

@section('modal')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const cart = [];
        const cartItems = document.getElementById('cart-items');
        const cartSummary = document.getElementById('cart-summary');
        const patientSelect = document.getElementById('patient-select');

        function renderCart() {
            cartItems.innerHTML = '';

            if (cart.length === 0) {
                cartItems.innerHTML = '<div style="text-align:center; color:#90A4AE;">Select medicines from the table to build the cart.</div>';
                cartSummary.textContent = '0 items';
                return;
            }

            cart.forEach((item, index) => {
                const card = document.createElement('div');
                card.className = 'mt-card';
                card.style.cssText = 'padding:16px; background:#F8FBFF; border:1px solid #BBDEFB;';
                card.innerHTML = `
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;">
                        <div>
                            <div style="font-size:14px; font-weight:700; color:#1A237E;">${item.name}</div>
                            <div style="font-size:12px; color:#546E7A;">${item.code}</div>
                        </div>
                        <button type="button" class="mt-btn-danger mt-btn-sm remove-medicine-btn" data-index="${index}">×</button>
                    </div>
                    <div style="font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:0.05em; color:#546E7A; margin-bottom:6px;">Dosage Instructions</div>
                    <textarea
                        class="cart-notes-input"
                        data-index="${index}"
                        placeholder="e.g. Take 1 tablet 3× a day after meals"
                        style="width:100%; padding:10px 12px; border:1.5px solid #BBDEFB; border-radius:10px; background:#fff; font-size:13px; color:#1A237E; resize:vertical; min-height:60px; box-sizing:border-box; font-family:inherit;"
                    >${item.notes || ''}</textarea>
                `;
                cartItems.appendChild(card);
            });

            cartSummary.textContent = `${cart.length} item(s)`;
        }

        function addMedicine(medicine) {
            const existing = cart.find(item => item.id === medicine.id);
            if (existing) {
                alert(`${medicine.name} is already in the cart.`);
                return;
            }
            cart.push({ ...medicine, quantity: 1, notes: '' });

            // Mark button as added
            document.querySelectorAll('.add-medicine-btn').forEach(btn => {
                if (btn.dataset.id === medicine.id) {
                    btn.textContent = '✓ Added';
                    btn.disabled = true;
                }
            });

            renderCart();
        }

        function removeMedicine(index) {
            const removed = cart[index];
            cart.splice(index, 1);

            // Re-enable the add button for removed medicine
            document.querySelectorAll('.add-medicine-btn').forEach(btn => {
                if (btn.dataset.id === removed.id) {
                    btn.textContent = '+ Add';
                    btn.disabled = false;
                }
            });

            renderCart();
        }

        document.querySelectorAll('.add-medicine-btn').forEach(button => {
            button.addEventListener('click', function () {
                addMedicine({
                    id: this.dataset.id,
                    code: this.dataset.code,
                    name: this.dataset.name,
                });
            });
        });

        document.getElementById('clear-cart').addEventListener('click', function () {
            cart.length = 0;
            document.querySelectorAll('.add-medicine-btn').forEach(btn => {
                btn.textContent = '+ Add';
                btn.disabled = false;
            });
            renderCart();
        });

        // Capture notes as user types
        cartItems.addEventListener('input', function (event) {
            if (event.target.matches('.cart-notes-input')) {
                const index = Number(event.target.dataset.index);
                cart[index].notes = event.target.value;
            }
        });

        cartItems.addEventListener('click', function (event) {
            if (event.target.matches('.remove-medicine-btn')) {
                removeMedicine(Number(event.target.dataset.index));
            }
        });

        const form = document.getElementById('new-prescription-form');
        const detailsContainer = document.getElementById('prescription-details');

        form.addEventListener('submit', function (event) {
            if (cart.length === 0) {
                alert('Please add at least one medicine before issuing a prescription.');
                event.preventDefault();
                return;
            }

            detailsContainer.innerHTML = '';
            cart.forEach((item, index) => {
                detailsContainer.insertAdjacentHTML('beforeend', `
                    <input type="hidden" name="details[${index}][medicine_id]" value="${item.id}" />
                    <input type="hidden" name="details[${index}][quantity]" value="${item.quantity}" />
                    <input type="hidden" name="details[${index}][instructions]" value="${item.notes || ''}" />
                `);
            });

            document.getElementById('patient-id-input').value = patientSelect.value;
        });

        renderCart();
    });
</script>
@endsection
