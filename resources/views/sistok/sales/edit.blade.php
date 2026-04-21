@extends('layout.app')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Edit Penjualan</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('sistok.dashboard') }}">SiStok</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('sistok.sales.index') }}">Penjualan</a></li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </div>
        </div>
    </div>
</div>

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Error!</strong>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row">
    <div class="col-lg-10">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Informasi Penjualan</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('sistok.sales.update', $sale) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Pelanggan <span class="text-danger">*</span></label>
                            <select name="customer_id" class="form-control @error('customer_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Pelanggan --</option>
                                @foreach($customers as $customer)
                                    <option value="{{ $customer->id }}" {{ old('customer_id', $sale->customer_id) == $customer->id ? 'selected' : '' }}>
                                        {{ $customer->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('customer_id') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Penjualan <span class="text-danger">*</span></label>
                            <input type="date" name="sale_date" class="form-control @error('sale_date') is-invalid @enderror" 
                                   value="{{ old('sale_date', $sale->sale_date->format('Y-m-d')) }}" required>
                            @error('sale_date') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tipe Pembayaran <span class="text-danger">*</span></label>
                            <select name="payment_method" class="form-control @error('payment_method') is-invalid @enderror" required>
                                <option value="">-- Pilih Tipe --</option>
                                <option value="cash" {{ old('payment_method', $sale->payment_method) === 'cash' ? 'selected' : '' }}>Tunai</option>
                                <option value="transfer" {{ old('payment_method', $sale->payment_method) === 'transfer' ? 'selected' : '' }}>Transfer</option>
                                <option value="credit" {{ old('payment_method', $sale->payment_method) === 'credit' ? 'selected' : '' }}>Kredit</option>
                            </select>
                            @error('payment_method') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Catatan</label>
                            <input type="text" name="notes" class="form-control @error('notes') is-invalid @enderror" 
                                   value="{{ old('notes', $sale->notes) }}">
                            @error('notes') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>

                    <hr class="my-4">
                    <h6 class="mb-3">Detail Produk</h6>

                    <div class="table-responsive mb-3">
                        <table class="table table-sm table-bordered" id="itemsTable">
                            <thead class="table-light">
                                <tr>
                                    <th>Produk</th>
                                    <th style="width: 100px;">Qty</th>
                                    <th style="width: 120px;">Harga Satuan</th>
                                    <th style="width: 100px;">Diskon %</th>
                                    <th style="width: 120px;">Total</th>
                                    <th style="width: 60px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($sale->items as $index => $item)
                                    <tr class="item-row">
                                        <td>
                                            <select name="items[{{ $index }}][product_id]" class="form-control form-control-sm product-select" required>
                                                <option value="">-- Pilih Produk --</option>
                                                @foreach($products as $product)
                                                    <option value="{{ $product->id }}" 
                                                        data-price="{{ $product->selling_price }}" 
                                                        data-stock="{{ $product->current_stock ?? 0 }}"
                                                        {{ old("items.$index.product_id", $item->product_id) == $product->id ? 'selected' : '' }}>
                                                        {{ $product->name }} (Stok: {{ $product->current_stock ?? 0 }})
                                                    </option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td><input type="number" name="items[{{ $index }}][quantity]" class="form-control form-control-sm quantity" value="{{ old("items.$index.quantity", $item->quantity) }}" min="1" required></td>
                                        <td><input type="number" name="items[{{ $index }}][unit_price]" class="form-control form-control-sm unit-price" value="{{ old("items.$index.unit_price", $item->unit_price) }}" step="0.01" min="0" required></td>
                                        <td><input type="number" name="items[{{ $index }}][discount_percent]" class="form-control form-control-sm discount" value="{{ old("items.$index.discount_percent", $item->discount_percent) }}" min="0" max="100"></td>
                                        <td><input type="text" class="form-control form-control-sm total-price" readonly></td>
                                        <td><button type="button" class="btn btn-sm btn-danger remove-row"><i class="ri-delete-bin-line"></i></button></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <button type="button" class="btn btn-sm btn-success mb-3" id="addRow">
                        <i class="ri-add-line"></i> Tambah Produk
                    </button>

                    <div class="row justify-content-end">
                        <div class="col-md-4">
                            <div class="row mb-3">
                                <div class="col-6">
                                    <p class="text-muted mb-1">Subtotal:</p>
                                </div>
                                <div class="col-6">
                                    <h6 id="subtotal">Rp 0</h6>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col-6">
                                    <p class="text-muted mb-1">Total Diskon:</p>
                                </div>
                                <div class="col-6">
                                    <h6 id="totalDiscount">Rp 0</h6>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <p class="text-muted mb-1">Total:</p>
                                </div>
                                <div class="col-6">
                                    <h6 id="totalAmount">Rp 0</h6>
                                </div>
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="total_amount" id="totalAmountInput" value="0">

                    <hr class="my-4">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="ri-save-line"></i> Perbarui
                        </button>
                        <a href="{{ route('sistok.sales.index') }}" class="btn btn-secondary">
                            <i class="ri-close-line"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    let rowCount = {{ $sale->items->count() }};

    function updateCalculations() {
        let subtotal = 0;
        let totalDiscount = 0;

        document.querySelectorAll('.item-row').forEach(row => {
            const qty = parseFloat(row.querySelector('.quantity').value) || 0;
            const price = parseFloat(row.querySelector('.unit-price').value) || 0;
            const discountPercent = parseFloat(row.querySelector('.discount').value) || 0;
            
            const itemSubtotal = qty * price;
            const discount = itemSubtotal * (discountPercent / 100);
            const total = itemSubtotal - discount;

            row.querySelector('.total-price').value = total > 0 ? total.toLocaleString('id-ID', { minimumFractionDigits: 2 }) : '';
            subtotal += itemSubtotal;
            totalDiscount += discount;
        });

        const totalAmount = subtotal - totalDiscount;

        document.getElementById('subtotal').textContent = 'Rp ' + subtotal.toLocaleString('id-ID', { minimumFractionDigits: 2 });
        document.getElementById('totalDiscount').textContent = 'Rp ' + totalDiscount.toLocaleString('id-ID', { minimumFractionDigits: 2 });
        document.getElementById('totalAmount').textContent = 'Rp ' + totalAmount.toLocaleString('id-ID', { minimumFractionDigits: 2 });
        document.getElementById('totalAmountInput').value = totalAmount;
    }

    function attachRowListeners(row) {
        const productSelect = row.querySelector('.product-select');
        const unitPrice = row.querySelector('.unit-price');
        const quantity = row.querySelector('.quantity');
        const discount = row.querySelector('.discount');
        const removeBtn = row.querySelector('.remove-row');

        productSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            unitPrice.value = selectedOption.getAttribute('data-price') || '';
            updateCalculations();
        });

        quantity.addEventListener('change', updateCalculations);
        unitPrice.addEventListener('change', updateCalculations);
        discount.addEventListener('change', updateCalculations);

        removeBtn.addEventListener('click', function() {
            if (document.querySelectorAll('.item-row').length > 1) {
                row.remove();
                updateCalculations();
            } else {
                alert('Minimal harus ada satu produk');
            }
        });
    }

    document.getElementById('addRow').addEventListener('click', function() {
        const table = document.querySelector('#itemsTable tbody');
        const newRow = document.createElement('tr');
        newRow.className = 'item-row';
        newRow.innerHTML = `
            <td>
                <select name="items[${rowCount}][product_id]" class="form-control form-control-sm product-select" required>
                    <option value="">-- Pilih Produk --</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" data-price="{{ $product->selling_price }}" data-stock="{{ $product->current_stock ?? 0 }}">
                            {{ $product->name }} (Stok: {{ $product->current_stock ?? 0 }})
                        </option>
                    @endforeach
                </select>
            </td>
            <td><input type="number" name="items[${rowCount}][quantity]" class="form-control form-control-sm quantity" value="1" min="1" required></td>
            <td><input type="number" name="items[${rowCount}][unit_price]" class="form-control form-control-sm unit-price" step="0.01" min="0" required></td>
            <td><input type="number" name="items[${rowCount}][discount_percent]" class="form-control form-control-sm discount" value="0" min="0" max="100"></td>
            <td><input type="text" class="form-control form-control-sm total-price" readonly></td>
            <td><button type="button" class="btn btn-sm btn-danger remove-row"><i class="ri-delete-bin-line"></i></button></td>
        `;
        table.appendChild(newRow);
        attachRowListeners(newRow);
        rowCount++;
    });

    document.querySelectorAll('.item-row').forEach(row => {
        attachRowListeners(row);
    });

    updateCalculations();
});
</script>

@endsection
