@extends('layout.app')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Stok Real-time</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('sistok.dashboard') }}">SiStok</a></li>
                    <li class="breadcrumb-item active">Stok</li>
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

<div class="row mb-3">
    <div class="col-12">
        <a href="{{ route('sistok.stock.transfer') }}" class="btn btn-primary">
            <i class="ri-arrow-left-right-line"></i> Transfer Stok
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">Stok per Lokasi Gudang</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="stockTable">
                <thead class="table-light">
                    <tr>
                        <th>SKU</th>
                        <th>Nama Produk</th>
                        <th>Gudang</th>
                        <th>Tersedia</th>
                        <th>Rusak</th>
                        <th>Expired</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stocks as $stock)
                        <tr>
                            <td><strong>{{ $stock->product->sku }}</strong></td>
                            <td>
                                <a href="{{ route('sistok.products.show', $stock->product) }}">
                                    {{ $stock->product->name }}
                                </a>
                            </td>
                            <td>{{ $stock->warehouse->name }}</td>
                            <td>
                                <span class="badge bg-success">{{ $stock->quantity_available }}</span>
                            </td>
                            <td>
                                <span class="badge bg-danger">{{ $stock->quantity_damaged }}</span>
                            </td>
                            <td>
                                <span class="badge bg-warning">{{ $stock->quantity_expired }}</span>
                            </td>
                            <td><strong>{{ $stock->quantity_available + $stock->quantity_damaged + $stock->quantity_expired }}</strong></td>
                            <td>
                                @if($stock->quantity_available <= $stock->product->stock_minimum)
                                    <span class="badge bg-danger">Rendah</span>
                                @elseif($stock->quantity_available >= $stock->product->stock_maximum)
                                    <span class="badge bg-warning">Penuh</span>
                                @else
                                    <span class="badge bg-success">Normal</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('sistok.stock.logs', [$stock->product, $stock->warehouse]) }}" 
                                   class="btn btn-sm btn-info" title="Riwayat">
                                    <i class="ri-history-line"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">
                                Belum ada data stok
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Pagination -->
<div class="row mt-3">
    <div class="col-12">
        {{ $stocks->links() }}
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">

<script>
$(document).ready(function() {
    $('#stockTable').DataTable({
        "pageLength": 20,
        "ordering": true,
        "searching": true,
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.19/i18n/Indonesian.json"
        }
    });
});
</script>
@endsection
