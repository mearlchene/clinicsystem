@extends('staff.layout')

@section('content')
    <div style="display:grid; grid-template-columns:1.3fr 0.7fr; gap:16px; margin-bottom:20px;">
        <div class="mt-card" style="padding:28px;">
            <div style="display:flex; align-items:center; justify-content:space-between; gap:16px; flex-wrap:wrap; margin-bottom:22px;">
                <div>
                    <p style="font-size:14px; color:#546E7A; margin-bottom:8px;">Process Sales</p>
                    <h1 style="font-size:28px; font-weight:700; color:#1A237E; margin-bottom:6px;">Create a new transaction</h1>
                    <p style="font-size:13px; color:#546E7A; line-height:1.6; max-width:560px;">Select the patient, choose medicines, and review the sale summary before checkout.</p>
                </div>
                <div class="mt-avatar-lg" style="background:#BBDEFB; color:#0D47A1;">{{ $initials }}</div>
            </div>

            <form id="process-sale-form" action="{{ route('staff.process-sales.store') }}" method="POST">
                @csrf
                <div id="cart-hidden-fields"></div>
                @if ($errors->any())
                    <div class="mt-flash" style="background:#FFEBEE; color:#C62828; border:1px solid #EF9A9A; margin-bottom:16px;">
                        {{ $errors->first() }}
                    </div>
                @endif
                <div class="mt-form-grid" style="margin-bottom:24px;">
                    <div class="mt-form-field">
                        <label for="patient">Patient</label>
                        <select id="patient" name="patient_id" class="mt-form-field">
                            @foreach ($patients as $patient)
                                <option value="{{ $patient->patient_id }}">{{ $patient->portal_code }} — {{ $patient->user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mt-form-field">
                        <label for="staff">Staff-in-charge</label>
                        <input id="staff" type="text" value="{{ $staff->user->name }}" readonly>
                    </div>
                    <div class="mt-form-field full">
                        <label for="date">Sale’s Date</label>
                        <input id="display-date" type="text" value="{{ now()->format('M d, Y h:i A') }}" readonly>
                        <input id="sale-date" type="hidden" name="sale_date" value="{{ now()->format('Y-m-d H:i:s') }}">
                    </div>
                </div>

                <div style="display:flex; align-items:center; justify-content:space-between; gap:16px; margin-bottom:18px;">
                    <div>
                        <h2 style="font-size:16px; font-weight:700; color:#1A237E; margin:0;">Medicine Table</h2>
                        <p style="font-size:13px; color:#546E7A; margin:4px 0 0;">Click + Add to place items into the cart.</p>
                    </div>
                    <span class="mt-badge is-stock-safe">{{ $medicines->count() }} items</span>
                </div>

                <div class="mt-table-wrap">
                    <table class="mt-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Medicine</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($medicines as $medicine)
                                <tr>
                                    <td>{{ $medicine->portal_code }}</td>
                                    <td>{{ $medicine->medicine_name }}</td>
                                    <td>₱{{ number_format((float) $medicine->price, 2) }}</td>
                                    <td>
                                        <span class="mt-badge {{ $medicine->stock_qty <= 10 ? 'is-low-stock' : 'is-stock-safe' }}">{{ $medicine->stock_qty }}</span>
                                    </td>
                                    <td>
                                        <button type="button" class="mt-btn-primary mt-btn-sm mt-btn-table mt-add-medicine" data-id="{{ $medicine->medicine_id }}" data-name="{{ $medicine->medicine_name }}" data-price="{{ number_format((float) $medicine->price, 2, '.', '') }}" data-stock="{{ $medicine->stock_qty }}">+ Add</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </form>
        </div>

        <div class="mt-card" style="padding:28px; display:flex; flex-direction:column; gap:18px;">
            <div>
                <h2 style="font-size:18px; font-weight:700; color:#1A237E; margin-bottom:10px;">Medicine Cart</h2>
                <p style="font-size:13px; color:#546E7A; line-height:1.6; margin:0 0 16px;">Build the order from selected medicines and review totals before processing payment.</p>
            </div>

            <div class="mt-card" style="padding:20px; background:#F8FBFF; border:1px solid #BBDEFB;">
                <div id="cart-empty" style="font-size:13px; color:#546E7A; margin-bottom:14px;">Cart is empty. Add items from the medicine table to start a new sale.</div>
                <div class="mt-table-wrap" style="max-height:320px; overflow:auto; display:none;" id="cart-container">
                    <table class="mt-table">
                        <thead>
                            <tr>
                                <th>Medicine</th>
                                <th>Qty</th>
                                <th>Price</th>
                                <th>Subtotal</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody id="cart-items"></tbody>
                    </table>
                </div>
            </div>

            <div style="display:grid; gap:12px;">
                <div style="display:flex; justify-content:space-between; padding:14px; border-radius:14px; background:#fff; border:1px solid #E3F2FD;">
                    <span style="font-size:13px; color:#546E7A;">Total</span>
                    <strong id="cart-total" style="color:#1A237E;">₱0.00</strong>
                </div>
            </div>

            <button id="process-payment" type="button" class="mt-btn-primary">Process Payment</button>
            <button id="clear-cart" type="button" class="mt-btn-secondary">Clear Cart</button>
            <div id="cart-error" style="color:#C62828; font-size:13px; display:none;"></div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const cart = [];
            const cartItems = document.getElementById('cart-items');
            const cartTotalEl = document.getElementById('cart-total');
            const cartContainer = document.getElementById('cart-container');
            const cartEmpty = document.getElementById('cart-empty');
            const cartError = document.getElementById('cart-error');
            const patientSelect = document.getElementById('patient');
            const saleDateInput = document.getElementById('sale-date');
            const processPayment = document.getElementById('process-payment');
            const clearCart = document.getElementById('clear-cart');
            const addButtons = document.querySelectorAll('.mt-add-medicine');
            const form = document.getElementById('process-sale-form');
            const storeUrl = "{{ route('staff.process-sales.store') }}";

            function formatMoney(value) {
                return '₱' + Number(value).toFixed(2);
            }

            function updateCart() {
                cartItems.innerHTML = '';
                if (cart.length === 0) {
                    cartContainer.style.display = 'none';
                    cartEmpty.style.display = 'block';
                } else {
                    cartContainer.style.display = 'block';
                    cartEmpty.style.display = 'none';
                }

                let total = 0;

                cart.forEach((item, index) => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${item.name}</td>
                        <td>
                            <div style="display:flex; align-items:center; gap:8px;">
                                <button type="button" data-index="${index}" class="mt-btn-sm mt-btn-outline cart-decrease">-</button>
                                <span>${item.quantity}</span>
                                <button type="button" data-index="${index}" class="mt-btn-sm mt-btn-outline cart-increase">+</button>
                            </div>
                        </td>
                        <td>${formatMoney(item.price)}</td>
                        <td>${formatMoney(item.subtotal)}</td>
                        <td><button type="button" data-index="${index}" class="mt-btn-sm mt-btn-danger cart-remove">Remove</button></td>
                    `;
                    cartItems.appendChild(row);
                    total += item.subtotal;
                });

                cartTotalEl.textContent = formatMoney(total);
            }

            function findCartItem(id) {
                return cart.find(item => item.id === id);
            }

            function addToCart(medicine) {
                const existing = findCartItem(medicine.id);

                if (existing) {
                    if (existing.quantity + 1 > medicine.stock) {
                        showError(`Cannot add more than ${medicine.stock} units for ${medicine.name}.`);
                        return;
                    }
                    existing.quantity += 1;
                    existing.subtotal = Number((existing.quantity * existing.price).toFixed(2));
                } else {
                    cart.push({
                        id: medicine.id,
                        name: medicine.name,
                        price: medicine.price,
                        stock: medicine.stock,
                        quantity: 1,
                        subtotal: Number(medicine.price.toFixed(2)),
                    });
                }
                hideError();
                updateCart();
            }

            function clearCartItems() {
                cart.length = 0;
                hideError();
                updateCart();
            }

            function showError(message) {
                cartError.textContent = message;
                cartError.style.display = 'block';
            }

            function hideError() {
                cartError.textContent = '';
                cartError.style.display = 'none';
            }

            addButtons.forEach(button => {
                button.addEventListener('click', function () {
                    const medicine = {
                        id: Number(this.dataset.id),
                        name: this.dataset.name,
                        price: Number(this.dataset.price),
                        stock: Number(this.dataset.stock),
                    };
                    addToCart(medicine);
                });
            });

            cartItems.addEventListener('click', function (event) {
                const target = event.target;
                const index = Number(target.dataset.index);
                if (target.classList.contains('cart-decrease')) {
                    const item = cart[index];
                    if (item.quantity > 1) {
                        item.quantity -= 1;
                        item.subtotal = Number((item.quantity * item.price).toFixed(2));
                        hideError();
                        updateCart();
                    }
                }
                if (target.classList.contains('cart-increase')) {
                    const item = cart[index];
                    if (item.quantity + 1 > item.stock) {
                        showError(`Cannot add more than ${item.stock} units for ${item.name}.`);
                        return;
                    }
                    item.quantity += 1;
                    item.subtotal = Number((item.quantity * item.price).toFixed(2));
                    hideError();
                    updateCart();
                }
                if (target.classList.contains('cart-remove')) {
                    cart.splice(index, 1);
                    hideError();
                    updateCart();
                }
            });

            clearCart.addEventListener('click', function () {
                clearCartItems();
            });

            processPayment.addEventListener('click', function () {
                if (cart.length === 0) {
                    showError('Add at least one medicine before processing the sale.');
                    return;
                }

                const hiddenFields = document.getElementById('cart-hidden-fields');
                hiddenFields.innerHTML = '';

                cart.forEach((item, index) => {
                    const medicineId = document.createElement('input');
                    medicineId.type = 'hidden';
                    medicineId.name = `details[${index}][medicine_id]`;
                    medicineId.value = item.id;
                    hiddenFields.appendChild(medicineId);

                    const quantityInput = document.createElement('input');
                    quantityInput.type = 'hidden';
                    quantityInput.name = `details[${index}][quantity]`;
                    quantityInput.value = item.quantity;
                    hiddenFields.appendChild(quantityInput);
                });

                hideError();
                form.submit();
            });

            updateCart();
        });
    </script>
@endsection
