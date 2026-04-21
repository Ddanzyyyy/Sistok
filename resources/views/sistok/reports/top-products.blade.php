@extends('layout.app')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Laporan Produk Terlaris</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('sistok.dashboard') }}">SiStok</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('sistok.reports.index') }}">Laporan</a></li>
                    <li class="breadcrumb-item active">Produk Terlaris</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row mb-3">
    <div class="col-12">
        <form method="GET" class="row g-2">
            <div class="col-md-3">
                <input type="date" name="date_from" class="form-control" value="{{ request('date_from') }}" placeholder="Dari Tanggal">
            </div>
            <div class="col-md-3">
                <input type="date" name="date_to" class="form-control" value="{{ request('date_to') }}" placeholder="Sampai Tanggal">
            </div>
            <div class="col-md-3">
                <select name="limit" class="form-control">
                    <option value="10" {{ request('limit', '10') == '10' ? 'selected' : '' }}>Top 10</option>
                    <option value="20" {{ request('limit') == '20' ? 'selected' : '' }}>Top 20</option>
                    <option value="50" {{ request('limit') == '50' ? 'selected' : '' }}>Top 50</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="ri-filter-line"></i> Filter
                </button>
            </div>
        </form>
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <p class="text-muted mb-2">Total Produk Terjual</p>
                <h4>{{ $totalProductsSold }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <p class="text-muted mb-2">Total Revenue</p>
                <h4>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <p class="text-muted mb-2">Rata-rata Harga/Unit</p>
                <h4>Rp {{ number_format($averagePricePerUnit, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">Produk Terlaris</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="topProductsTable">
                <thead class="table-light">
                    <tr>
                        <th>Ranking</th>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th class="text-end">Qty Terjual</th>
                        <th class="text-end">Harga Rata-rata</th>
                        <th class="text-end">Total Revenue</th>
                        <th class="text-end">Persentase</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($topProducts as $index => $product)
                        <tr>
                            <td>
                                <span class="badge bg-primary">{{ $index + 1 }}</span>
                            </td>
                            <td>
                                <strong>{{ $product['name'] }}</strong><br>
                                <small class="text-muted">{{ $product['sku'] }}</small>
                            </td>
                            <td>{{ $product['category_name'] }}</td>
                            <td class="text-end">{{ $product['quantity'] }}</td>
                            <td class="text-end">Rp {{ number_format($product['average_price'], 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format($product['total_revenue'], 0, ',', '.') }}</td>
                            <td class="text-end">{{ round($product['percentage'], 2) }}%</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Tidak ada data produk terlaris
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card mt-3">
    <div class="card-header">
        <h5 class="card-title mb-0">Grafik Produk Terlaris</h5>
    </div>
    <div class="card-body">
        <div id="topProductsChart" style="height: 400px;"></div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">

<script>
$(document).ready(function() {
    $('#topProductsTable').DataTable({
        "pageLength": 15,
        "ordering": true,
        "searching": true,
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.19/i18n/Indonesian.json"
        }
    });
});
</script>

@endsection
