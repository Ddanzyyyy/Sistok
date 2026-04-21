@extends('layout.app')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Detail Produk</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('sistok.dashboard') }}">SiStok</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('sistok.products.index') }}">Produk</a></li>
                    <li class="breadcrumb-item active">Detail</li>
                </ol>
            </div>
        </div>
    </div>
</div>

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
                <h5 class="card-title mb-0">Informasi Produk</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="text-muted mb-1">SKU/Barcode</p>
                        <h6>{{ $product->sku }}</h6>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted mb-1">Nama Produk</p>
                        <h6>{{ $product->name }}</h6>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="text-muted mb-1">Kategori</p>
                        <h6>{{ $product->category->name }}</h6>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted mb-1">Status</p>
                        <div>
                            @if($product->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-danger">Nonaktif</span>
                            @endif
                        </div>
                    </div>
                </div>

                <hr class="my-4">
                <h6 class="mb-3">Harga</h6>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="text-muted mb-1">Harga Beli</p>
                        <h6>Rp {{ number_format($product->purchase_price, 0, ',', '.') }}</h6>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted mb-1">Harga Jual</p>
                        <h6>Rp {{ number_format($product->selling_price, 0, ',', '.') }}</h6>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="text-muted mb-1">Margin Keuntungan</p>
                        <h6>{{ round($product->margin_percentage, 2) }}%</h6>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted mb-1">Total Margin</p>
                        <h6>Rp {{ number_format($product->selling_price - $product->purchase_price, 0, ',', '.') }}</h6>
                    </div>
                </div>

                <hr class="my-4">
                <h6 class="mb-3">Manajemen Stok</h6>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="text-muted mb-1">Stok Minimum</p>
                        <h6>{{ $product->stock_minimum }}</h6>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted mb-1">Stok Maksimum</p>
                        <h6>{{ $product->stock_maximum }}</h6>
                    </div>
                </div>

                @if($product->description)
                    <hr class="my-4">
                    <h6 class="mb-2">Deskripsi</h6>
                    <p class="text-muted">{{ $product->description }}</p>
                @endif

                @if($product->specifications)
                    <hr class="my-4">
                    <h6 class="mb-2">Spesifikasi</h6>
                    <p class="text-muted">{{ $product->specifications }}</p>
                @endif

                @if($product->images->count() > 0)
                    <hr class="my-4">
                    <h6 class="mb-3">Foto Produk</h6>
                    <div class="row">
                        @foreach($product->images as $image)
                            <div class="col-md-4 mb-3">
                                <img src="{{ asset('storage/' . $image->image_path) }}" class="img-fluid rounded" alt="Foto produk">
                            </div>
                        @endforeach
                    </div>
                @endif

                <hr class="my-4">
                <div class="d-flex gap-2">
                    <a href="{{ route('sistok.products.edit', $product) }}" class="btn btn-warning">
                        <i class="ri-edit-line"></i> Edit
                    </a>
                    <a href="{{ route('sistok.products.index') }}" class="btn btn-secondary">
                        <i class="ri-arrow-left-line"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Informasi Tambahan</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <p class="text-muted mb-1">Tanggal Dibuat</p>
                    <h6>{{ $product->created_at->format('d M Y H:i') }}</h6>
                </div>

                <div class="mb-3">
                    <p class="text-muted mb-1">Terakhir Diperbarui</p>
                    <h6>{{ $product->updated_at->format('d M Y H:i') }}</h6>
                </div>

                <hr class="my-3">

                <form action="{{ route('sistok.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus produk ini? Aksi ini tidak dapat dibatalkan.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger w-100">
                        <i class="ri-delete-bin-line"></i> Hapus Produk
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
