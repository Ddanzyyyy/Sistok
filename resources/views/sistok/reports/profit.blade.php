@extends('layout.app')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Laporan Keuntungan</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('sistok.dashboard') }}">SiStok</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('sistok.reports.index') }}">Laporan</a></li>
                    <li class="breadcrumb-item active">Keuntungan</li>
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
                <select name="category_id" class="form-control">
                    <option value="">-- Semua Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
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
                <p class="text-muted mb-2">Total Penjualan</p>
                <h4 class="text-success">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <p class="text-muted mb-2">Total Biaya Pembelian</p>
                <h4 class="text-danger">Rp {{ number_format($totalCost, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <p class="text-muted mb-2">Total Keuntungan</p>
                <h4 class="text-primary">Rp {{ number_format($totalProfit, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>
</div>

<div class="row mb-3">
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <p class="text-muted mb-2">Margin Keuntungan</p>
                <h4>{{ $profitMargin }}%</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <p class="text-muted mb-2">Total Item Terjual</p>
                <h4>{{ $totalItemsSold }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <p class="text-muted mb-2">Rata-rata Profit/Item</p>
                <h4>Rp {{ number_format($profitPerItem, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body">
                <p class="text-muted mb-2">Rata-rata Harga Jual</p>
                <h4>Rp {{ number_format($averagePrice, 0, ',', '.') }}</h4>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">Detail Keuntungan per Produk</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="profitTable">
                <thead class="table-light">
                    <tr>
                        <th>Produk</th>
                        <th class="text-end">Qty Terjual</th>
                        <th class="text-end">Harga Beli</th>
                        <th class="text-end">Harga Jual Rata-rata</th>
                        <th class="text-end">Total Biaya</th>
                        <th class="text-end">Total Penjualan</th>
                        <th class="text-end">Keuntungan</th>
                        <th class="text-end">Margin %</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($profitDetails as $detail)
                        <tr>
                            <td>
                                <strong>{{ $detail['product_name'] }}</strong><br>
                                <small class="text-muted">{{ $detail['sku'] }}</small>
                            </td>
                            <td class="text-end">{{ $detail['quantity'] }}</td>
                            <td class="text-end">Rp {{ number_format($detail['purchase_price'], 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format($detail['average_sell_price'], 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format($detail['total_cost'], 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format($detail['total_revenue'], 0, ',', '.') }}</td>
                            <td class="text-end">
                                <span class="text-success">Rp {{ number_format($detail['profit'], 0, ',', '.') }}</span>
                            </td>
                            <td class="text-end">{{ round($detail['profit_margin'], 2) }}%</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                Tidak ada data keuntungan
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">

<script>
$(document).ready(function() {
    $('#profitTable').DataTable({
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
