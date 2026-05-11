@extends('staff.layout')

@section('content')
    @php
        $categoryOptions = collect([
            'Antibiotic',
            'Analgesic',
            'Supplement',
            'Antipyretic',
            'Antihistamine',
            'Vitamins',
        ])->merge($medicines->pluck('category'))
            ->filter()
            ->unique()
            ->values();
    @endphp

    <div class="mt-responsive-row" style="margin-bottom:20px;">
        <div>
            <p style="font-size:14px; color:#546E7A; margin-bottom:8px;">Medicine Inventory</p>
            <h1 style="font-size:28px; font-weight:700; color:#1A237E; margin-bottom:6px;">Stock management</h1>
            <p style="font-size:13px; color:#546E7A; line-height:1.6; max-width:680px;">Monitor medicine stock counts, expiry dates, and low inventory warnings in a polished staff dashboard.</p>
        </div>
        <button type="button" id="open-add-medicine" class="mt-btn-primary">Add medicine</button>
    </div>

    @if ($errors->any())
        <div class="mt-flash" style="background:#FFEBEE; color:#B71C1C; border-color:#EF9A9A;">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="mt-card">
        <div class="mt-table-wrap is-scroll-5">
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
                            <td>&#8369;{{ number_format((float) $medicine->price, 2) }}</td>
                            <td>{{ $medicine->expiry_date?->format('M d, Y') }}</td>
                            <td>
                                <span class="mt-badge {{ $medicine->stock_qty <= 10 ? 'is-low-stock' : 'is-stock-safe' }}">{{ $medicine->stock_qty }}</span>
                            </td>
                            <td>
                                <button
                                    type="button"
                                    class="mt-btn-secondary mt-btn-sm js-edit-medicine"
                                    data-medicine-id="{{ $medicine->medicine_id }}"
                                    data-medicine-name="{{ $medicine->medicine_name }}"
                                    data-stock-qty="{{ $medicine->stock_qty }}"
                                    data-update-action="{{ route('staff.medicine.update-stock', ['medicine' => $medicine->medicine_id]) }}"
                                >
                                    Edit
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@section('modal')
    <div id="add-medicine-modal" class="mt-modal-backdrop" style="display:none;">
        <div class="mt-modal mt-modal-wide">
            <div class="mt-modal-header">
                <h2>Add medicine</h2>
                <button type="button" class="mt-modal-close" data-close-add>&times;</button>
            </div>
            <div class="mt-modal-body">
                <form method="POST" action="{{ route('staff.medicine.store') }}">
                    @csrf
                    <input type="hidden" name="_form" value="add">

                    <div class="mt-form-grid">
                        <label class="mt-form-field">
                            <span>Medicine Name</span>
                            <input type="text" name="medicine_name" value="{{ old('medicine_name') }}" required>
                        </label>

                        <label class="mt-form-field">
                            <span>Category</span>
                            <select name="category" required>
                                <option value="" disabled {{ old('category') ? '' : 'selected' }}>Select category</option>
                                @foreach ($categoryOptions as $category)
                                    <option value="{{ $category }}" @selected(old('category') === $category)>{{ $category }}</option>
                                @endforeach
                            </select>
                        </label>

                        <label class="mt-form-field">
                            <span>Price</span>
                            <input type="number" min="0" step="0.01" name="price" value="{{ old('price') }}" required>
                        </label>

                        <label class="mt-form-field">
                            <span>Stock Quantity</span>
                            <input type="number" min="0" step="1" name="stock_qty" value="{{ old('stock_qty') }}" required>
                        </label>

                        <label class="mt-form-field full">
                            <span>Expiry Date</span>
                            <input type="date" name="expiry_date" value="{{ old('expiry_date') }}" required>
                        </label>
                    </div>

                    <div class="mt-modal-actions">
                        <button type="button" class="mt-btn-secondary" data-close-add>Cancel</button>
                        <button type="submit" class="mt-btn-primary">Save medicine</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div id="edit-medicine-modal" class="mt-modal-backdrop" style="display:none;">
        <div class="mt-modal">
            <div class="mt-modal-header">
                <h2>Edit quantity</h2>
                <button type="button" class="mt-modal-close" data-close-edit>&times;</button>
            </div>
            <div class="mt-modal-body">
                <form id="edit-medicine-form" method="POST" action="">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="_form" value="edit">
                    <input type="hidden" name="medicine_id" id="edit-medicine-id" value="">

                    <label class="mt-form-field" style="margin-bottom:14px;">
                        <span>Medicine</span>
                        <input type="text" id="edit-medicine-name" readonly>
                    </label>

                    <label class="mt-form-field">
                        <span>Stock Quantity</span>
                        <input type="number" min="0" step="1" name="stock_qty" id="edit-stock-qty" value="0" required>
                    </label>

                    <div class="mt-modal-actions">
                        <button type="button" class="mt-btn-secondary" data-close-edit>Cancel</button>
                        <button type="submit" class="mt-btn-primary">Update quantity</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const addModal = document.getElementById('add-medicine-modal');
            const editModal = document.getElementById('edit-medicine-modal');
            const openAddButton = document.getElementById('open-add-medicine');
            const closeAddButtons = document.querySelectorAll('[data-close-add]');
            const closeEditButtons = document.querySelectorAll('[data-close-edit]');
            const editButtons = document.querySelectorAll('.js-edit-medicine');
            const editForm = document.getElementById('edit-medicine-form');
            const editMedicineId = document.getElementById('edit-medicine-id');
            const editMedicineName = document.getElementById('edit-medicine-name');
            const editStockQty = document.getElementById('edit-stock-qty');

            const openAddModal = () => { addModal.style.display = 'flex'; };
            const closeAddModal = () => { addModal.style.display = 'none'; };
            const openEditModal = () => { editModal.style.display = 'flex'; };
            const closeEditModal = () => { editModal.style.display = 'none'; };

            const openEditFromButton = (button, stockOverride) => {
                editForm.action = button.dataset.updateAction;
                editMedicineId.value = button.dataset.medicineId;
                editMedicineName.value = button.dataset.medicineName;
                editStockQty.value = stockOverride ?? button.dataset.stockQty;
                openEditModal();
            };

            openAddButton?.addEventListener('click', openAddModal);
            closeAddButtons.forEach((button) => button.addEventListener('click', closeAddModal));
            closeEditButtons.forEach((button) => button.addEventListener('click', closeEditModal));

            editButtons.forEach((button) => {
                button.addEventListener('click', () => openEditFromButton(button));
            });

            addModal?.addEventListener('click', (event) => {
                if (event.target === addModal) {
                    closeAddModal();
                }
            });

            editModal?.addEventListener('click', (event) => {
                if (event.target === editModal) {
                    closeEditModal();
                }
            });

            const oldForm = @json(old('_form'));
            const oldMedicineId = @json(old('medicine_id'));
            const oldStockQty = @json(old('stock_qty'));

            if (oldForm === 'add') {
                openAddModal();
            }

            if (oldForm === 'edit' && oldMedicineId) {
                const selectedButton = Array.from(editButtons).find((button) => button.dataset.medicineId === String(oldMedicineId));
                if (selectedButton) {
                    openEditFromButton(selectedButton, oldStockQty);
                }
            }
        });
    </script>
@endsection
