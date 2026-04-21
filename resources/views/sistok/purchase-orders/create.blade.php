@extends('layout.app')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Tambah Purchase Order</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('sistok.dashboard') }}">SiStok</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('sistok.purchase-orders.index') }}">Purchase Order</a></li>
                    <li class="breadcrumb-item active">Tambah</li>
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
                <h5 class="card-title mb-0">Informasi Purchase Order</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('sistok.purchase-orders.store') }}" method="POST">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Supplier <span class="text-danger">*</span></label>
                            <select name="supplier_id" class="form-control @error('supplier_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Supplier --</option>
                                @foreach($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                        {{ $supplier->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('supplier_id') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal PO <span class="text-danger">*</span></label>
                            <input type="date" name="po_date" class="form-control @error('po_date') is-invalid @enderror" 
                                   value="{{ old('po_date', date('Y-m-d')) }}" required>
                            @error('po_date') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Tanggal Target Kirim <span class="text-danger">*</span></label>
                            <input type="date" name="expected_delivery_date" class="form-control @error('expected_delivery_date') is-invalid @enderror" 
                                   value="{{ old('expected_delivery_date') }}" required>
                            @error('expected_delivery_date') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Catatan</label>
                            <input type="text" name="notes" class="form-control @error('notes') is-invalid @enderror" 
                                   value="{{ old('notes') }}">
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
                                    <th style="width: 120px;">Total</th>
                                    <th style="width: 60px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="item-row">
                                    <td>
                                        <select name="items[0][product_id]" class="form-control form-control-sm product-select" required>
                                            <option value="">-- Pilih Produk --</option>
                                            @foreach($products as $product)
                                                <option value="{{ $product->id }}" data-price="{{ $product->purchase_price }}">
                                                    {{ $product->name }} ({{ $product->sku }})
                                                </option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td><input type="number" name="items[0][quantity]" class="form-control form-control-sm quantity" value="1" min="1" required></td>
                                    <td><input type="number" name="items[0][unit_price]" class="form-control form-control-sm unit-price" step="0.01" min="0" required></td>
                                    <td><input type="text" class="form-control form-control-sm total-price" readonly></td>
                                    <td><button type="button" class="btn btn-sm btn-danger remove-row"><i class="ri-delete-bin-line"></i></button></td>
                                </tr>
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
                                    <p class="text-muted mb-1">Total Item:</p>
                                </div>
                                <div class="col-6">
                                    <h6 id="totalItems">0</h6>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <p class="text-muted mb-1">Total Harga:</p>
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
                            <i class="ri-save-line"></i> Simpan
                        </button>
                        <a href="{{ route('sistok.purchase-orders.index') }}" class="btn btn-secondary">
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
    let rowCount = 1;

    function updateCalculations() {
        let totalItems = 0;
        let totalAmount = 0;

        document.querySelectorAll('.item-row').forEach(row => {
            const qty = parseFloat(row.querySelector('.quantity').value) || 0;
            const price = parseFloat(row.querySelector('.unit-price').value) || 0;
            const total = qty * price;

            row.querySelector('.total-price').value = total > 0 ? total.toLocaleString('id-ID', { minimumFractionDigits: 2 }) : '';
            totalItems += qty;
            totalAmount += total;
        });

        document.getElementById('totalItems').textContent = totalItems;
        document.getElementById('totalAmount').textContent = 'Rp ' + totalAmount.toLocaleString('id-ID', { minimumFractionDigits: 2 });
        document.getElementById('totalAmountInput').value = totalAmount;
    }

    function attachRowListeners(row) {
        const productSelect = row.querySelector('.product-select');
        const unitPrice = row.querySelector('.unit-price');
        const quantity = row.querySelector('.quantity');
        const removeBtn = row.querySelector('.remove-row');

        productSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            unitPrice.value = selectedOption.getAttribute('data-price') || '';
            updateCalculations();
        });

        quantity.addEventListener('change', updateCalculations);
        unitPrice.addEventListener('change', updateCalculations);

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
                        <option value="{{ $product->id }}" data-price="{{ $product->purchase_price }}">
                            {{ $product->name }} ({{ $product->sku }})
                        </option>
                    @endforeach
                </select>
            </td>
            <td><input type="number" name="items[${rowCount}][quantity]" class="form-control form-control-sm quantity" value="1" min="1" required></td>
            <td><input type="number" name="items[${rowCount}][unit_price]" class="form-control form-control-sm unit-price" step="0.01" min="0" required></td>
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
