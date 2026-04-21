@extends('layout.app')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Transfer Stok Antar Lokasi</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('sistok.dashboard') }}">SiStok</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('sistok.stock.index') }}">Stok</a></li>
                    <li class="breadcrumb-item active">Transfer</li>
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

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Transfer Stok</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('sistok.stock.transfer.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label class="form-label">Produk <span class="text-danger">*</span></label>
                        <select name="product_id" class="form-control @error('product_id') is-invalid @enderror" required id="productSelect">
                            <option value="">-- Pilih Produk --</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" 
                                    data-current-stock="{{ $product->current_stock ?? 0 }}"
                                    {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                    {{ $product->name }} (SKU: {{ $product->sku }}) - Stok: {{ $product->current_stock ?? 0 }}
                                </option>
                            @endforeach
                        </select>
                        @error('product_id') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Lokasi Asal <span class="text-danger">*</span></label>
                            <select name="from_location" class="form-control @error('from_location') is-invalid @enderror" required>
                                <option value="">-- Pilih Lokasi --</option>
                                @if($warehouses)
                                    @foreach($warehouses as $warehouse)
                                        <option value="{{ $warehouse->id }}" {{ old('from_location') == $warehouse->id ? 'selected' : '' }}>
                                            {{ $warehouse->name }}
                                        </option>
                                    @endforeach
                                @else
                                    <option value="main">Gudang Utama</option>
                                    <option value="branch">Cabang</option>
                                @endif
                            </select>
                            @error('from_location') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Lokasi Tujuan <span class="text-danger">*</span></label>
                            <select name="to_location" class="form-control @error('to_location') is-invalid @enderror" required>
                                <option value="">-- Pilih Lokasi --</option>
                                @if($warehouses)
                                    @foreach($warehouses as $warehouse)
                                        <option value="{{ $warehouse->id }}" {{ old('to_location') == $warehouse->id ? 'selected' : '' }}>
                                            {{ $warehouse->name }}
                                        </option>
                                    @endforeach
                                @else
                                    <option value="main">Gudang Utama</option>
                                    <option value="branch">Cabang</option>
                                @endif
                            </select>
                            @error('to_location') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Jumlah Transfer <span class="text-danger">*</span></label>
                        <input type="number" name="quantity" class="form-control @error('quantity') is-invalid @enderror" 
                               value="{{ old('quantity') }}" min="1" required id="quantityInput">
                        <small class="text-muted" id="stockInfo">Stok tersedia: -</small>
                        @error('quantity') <small class="text-danger d-block">{{ $message }}</small> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Referensi/Catatan</label>
                        <textarea name="reference_note" class="form-control @error('reference_note') is-invalid @enderror" rows="3">{{ old('reference_note') }}</textarea>
                        @error('reference_note') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="ri-arrow-right-line"></i> Proses Transfer
                        </button>
                        <a href="{{ route('sistok.stock.index') }}" class="btn btn-secondary">
                            <i class="ri-close-line"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Info Produk</h5>
            </div>
            <div class="card-body" id="productInfo">
                <p class="text-muted text-center">Pilih produk terlebih dahulu</p>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('productSelect').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    const currentStock = selectedOption.getAttribute('data-current-stock') || '0';
    const productName = selectedOption.textContent;
    
    document.getElementById('stockInfo').textContent = 'Stok tersedia: ' + currentStock;
    document.getElementById('productInfo').innerHTML = `
        <div class="mb-3">
            <p class="text-muted mb-1">Produk Dipilih</p>
            <h6>${productName}</h6>
        </div>
        <div class="mb-3">
            <p class="text-muted mb-1">Stok Saat Ini</p>
            <h6>${currentStock}</h6>
        </div>
    `;
});

const initialOption = document.getElementById('productSelect').options[document.getElementById('productSelect').selectedIndex];
if (initialOption && initialOption.value) {
    const currentStock = initialOption.getAttribute('data-current-stock') || '0';
    document.getElementById('stockInfo').textContent = 'Stok tersedia: ' + currentStock;
}
</script>

@endsection
