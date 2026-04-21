@extends('layout.app')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Laporan Stok</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('sistok.dashboard') }}">SiStok</a></li>
                    <li class="breadcrumb-item active">Laporan Stok</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row mb-3">
    <div class="col-lg-3">
        <div class="card">
            <div class="card-body">
                <h6 class="text-muted mb-2">Total Produk</h6>
                <h3 class="text-primary">{{ $summary->total_products ?? 0 }}</h3>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="card">
            <div class="card-body">
                <h6 class="text-muted mb-2">Stok Tersedia</h6>
                <h3 class="text-success">{{ $summary->total_available ?? 0 }} Unit</h3>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="card">
            <div class="card-body">
                <h6 class="text-muted mb-2">Stok Rusak</h6>
                <h3 class="text-danger">{{ $summary->total_damaged ?? 0 }} Unit</h3>
            </div>
        </div>
    </div>
    <div class="col-lg-3">
        <div class="card">
            <div class="card-body">
                <h6 class="text-muted mb-2">Stok Expired</h6>
                <h3 class="text-warning">{{ $summary->total_expired ?? 0 }} Unit</h3>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">Detail Stok per Lokasi</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="stockReportTable">
                <thead class="table-light">
                    <tr>
                        <th>SKU</th>
                        <th>Produk</th>
                        <th>Gudang</th>
                        <th>Tersedia</th>
                        <th>Rusak</th>
                        <th>Expired</th>
                        <th>Total</th>
                        <th>Nilai Stok</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stocks as $stock)
                        <tr>
                            <td><strong>{{ $stock->product->sku }}</strong></td>
                            <td>{{ $stock->product->name }}</td>
                            <td>{{ $stock->warehouse->name }}</td>
                            <td><span class="badge bg-success">{{ $stock->quantity_available }}</span></td>
                            <td><span class="badge bg-danger">{{ $stock->quantity_damaged }}</span></td>
                            <td><span class="badge bg-warning">{{ $stock->quantity_expired }}</span></td>
                            <td><strong>{{ $stock->quantity_available + $stock->quantity_damaged + $stock->quantity_expired }}</strong></td>
                            <td>Rp {{ number_format($stock->quantity_available * $stock->product->purchase_price, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Belum ada data stok</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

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
    $('#stockReportTable').DataTable({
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
