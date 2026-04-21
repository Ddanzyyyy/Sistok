@extends('layout.app')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Detail Penjualan</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('sistok.dashboard') }}">SiStok</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('sistok.sales.index') }}">Penjualan</a></li>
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
    <div class="col-lg-10">
        <div class="card mb-3">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Informasi Penjualan</h5>
                    <div>
                        @if($sale->status === 'completed')
                            <span class="badge bg-success">Selesai</span>
                        @elseif($sale->status === 'pending')
                            <span class="badge bg-warning">Pending</span>
                        @else
                            <span class="badge bg-danger">Batal</span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="text-muted mb-1">No. Transaksi</p>
                        <h6>{{ $sale->transaction_number ?? 'N/A' }}</h6>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted mb-1">Pelanggan</p>
                        <h6>{{ $sale->customer->name }}</h6>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="text-muted mb-1">Tanggal Penjualan</p>
                        <h6>{{ $sale->sale_date->format('d M Y H:i') }}</h6>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted mb-1">Tipe Pembayaran</p>
                        <h6>
                            @if($sale->payment_method === 'cash')
                                Tunai
                            @elseif($sale->payment_method === 'transfer')
                                Transfer
                            @else
                                Kredit
                            @endif
                        </h6>
                    </div>
                </div>

                @if($sale->notes)
                    <div class="mb-3">
                        <p class="text-muted mb-1">Catatan</p>
                        <p>{{ $sale->notes }}</p>
                    </div>
                @endif
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Detail Produk</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>Produk</th>
                                <th class="text-end">Qty</th>
                                <th class="text-end">Harga Satuan</th>
                                <th class="text-end">Diskon %</th>
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($sale->items as $item)
                                <tr>
                                    <td>
                                        {{ $item->product->name }}<br>
                                        <small class="text-muted">SKU: {{ $item->product->sku }}</small>
                                    </td>
                                    <td class="text-end">{{ $item->quantity }}</td>
                                    <td class="text-end">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                    <td class="text-end">{{ $item->discount_percent }}%</td>
                                    <td class="text-end">
                                        Rp {{ number_format($item->quantity * $item->unit_price * (1 - $item->discount_percent/100), 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-3">Tidak ada produk</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6"></div>
                    <div class="col-md-6">
                        <div class="row mb-2">
                            <div class="col-6">
                                <p class="text-muted mb-0">Subtotal:</p>
                            </div>
                            <div class="col-6 text-end">
                                <p class="mb-0">Rp {{ number_format($sale->subtotal ?? $sale->total_amount, 0, ',', '.') }}</p>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <div class="col-6">
                                <p class="text-muted mb-0">Total Diskon:</p>
                            </div>
                            <div class="col-6 text-end">
                                <p class="mb-0">Rp {{ number_format($sale->discount_total ?? 0, 0, ',', '.') }}</p>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-6">
                                <h6 class="mb-0">Total:</h6>
                            </div>
                            <div class="col-6 text-end">
                                <h6 class="mb-0">Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="d-flex gap-2">
                    <a href="{{ route('sistok.sales.index') }}" class="btn btn-secondary">
                        <i class="ri-arrow-left-line"></i> Kembali
                    </a>
                    @if($sale->status === 'pending')
                        <a href="{{ route('sistok.sales.edit', $sale) }}" class="btn btn-warning">
                            <i class="ri-edit-line"></i> Edit
                        </a>
                        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#completeModal">
                            <i class="ri-check-line"></i> Selesaikan
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-2">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Info Tambahan</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <p class="text-muted mb-1">Dibuat</p>
                    <h6>{{ $sale->created_at->format('d M Y') }}</h6>
                </div>
                <div class="mb-3">
                    <p class="text-muted mb-1">Diperbarui</p>
                    <h6>{{ $sale->updated_at->format('d M Y') }}</h6>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="completeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Selesaikan Penjualan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('sistok.sales.update', $sale) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <input type="hidden" name="status" value="completed">
                    <p>Yakin ingin menyelesaikan transaksi penjualan ini? Setelah diselesaikan, stok akan dikurangi.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Ya, Selesaikan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
