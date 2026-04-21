@extends('layout.app')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0 font-size-18">Dashboard SiStok</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">SiStok</a></li>
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<!-- KPI Cards -->
<div class="row mb-4">
    <div class="col-md-6 col-lg-3">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex align-items-end justify-content-between">
                    <div>
                        <h4 class="fs-22 fw-semibold ff-secondary mb-4">{{ $totalProducts }}</h4>
                        <span class="bg-secondary-subtle text-secondary mb-0">Total Produk</span>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        {{-- <i class="inbox-archive-line text-secondary"></i> --}}
                        {{-- <span class="avatar-title bg-secondary-subtle rounded fs-3">
                        </span>  --}}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex align-items-end justify-content-between">
                    <div>
                        <h4 class="fs-22 fw-semibold ff-secondary mb-4">{{ $totalWarehouses }}</h4>
                        <span class="bg-secondary-subtle text-secondary mb-0">Gudang Aktif</span>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        {{-- <span class="avatar-title bg-secondary-subtle rounded fs-3">
                            <i class="ri-building-line text-secondary"></i>
                        </span> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex align-items-end justify-content-between">
                    <div>
                        <h4 class="fs-22 fw-semibold ff-secondary mb-4">{{ $lowStockProducts }}</h4>
                        <span class="bg-warning-subtle text-warning mb-0">Stok Rendah</span>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                            {{-- <span class="avatar-title bg-warning-subtle rounded fs-3">
                                <i class="ri-alert-line text-warning"></i>
                            </span> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6 col-lg-3">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex align-items-end justify-content-between">
                    <div>
                        <h4 class="fs-22 fw-semibold ff-secondary mb-4">Rp {{ number_format($totalInventoryValue, 0, ',', '.') }}</h4>
                        <span class="bg-info-subtle text-info mb-0">Nilai Inventaris</span>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        {{-- <span class="avatar-title bg-info-subtle rounded fs-3">
                            <i class="ri-money-dollar-circle-line text-info"></i>
                        </span> --}}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Stock Summary -->
    {{-- <div class="col-lg-6">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Ringkasan Stok</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <tbody>
                            <tr>
                                <td><span class="badge bg-success-subtle text-success">Tersedia</span></td>
                                <td class="text-end fw-semibold">{{ $stockSummary->total_available ?? 0 }} Unit</td>
                            </tr>
                            <tr>
                                <td><span class="badge bg-danger-subtle text-danger">Rusak</span></td>
                                <td class="text-end fw-semibold">{{ $stockSummary->total_damaged ?? 0 }} Unit</td>
                            </tr>
                            <tr>
                                <td><span class="badge bg-warning-subtle text-warning">Expired</span></td>
                                <td class="text-end fw-semibold">{{ $stockSummary->total_expired ?? 0 }} Unit</td>
                            </tr>
                            <tr class="table-active">
                                <td><strong>Total Produk</strong></td>
                                <td class="text-end fw-semibold">{{ $stockSummary->total_products ?? 0 }} Jenis</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div> --}}

    <!-- Recent Purchase Orders -->
    {{-- <div class="col-lg-6">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">PO Terbaru</h4>
                <div class="flex-shrink-0">
                    <a href="{{ route('sistok.purchase-orders.index') }}" class="btn btn-sm btn-secondary">Lihat Semua</a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive table-sm">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No. PO</th>
                                <th>Supplier</th>
                                <th>Status</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentPOs as $po)
                                <tr>
                                    <td><a href="{{ route('sistok.purchase-orders.show', $po) }}">{{ $po->po_number }}</a></td>
                                    <td>{{ $po->supplier->name }}</td>
                                    <td>
                                        @if($po->status === 'pending')
                                            <span class="badge bg-warning">Pending</span>
                                        @elseif($po->status === 'received')
                                            <span class="badge bg-success">Diterima</span>
                                        @else
                                            <span class="badge bg-secondary">{{ ucfirst($po->status) }}</span>
                                        @endif
                                    </td>
                                    <td>Rp {{ number_format($po->total_amount, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Belum ada data PO</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div> --}}
</div>

{{-- <div class="row mt-4">
    <!-- Top Products by Sales -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Top 5 Produk Terlaris</h4>
            </div>
            <div class="card-body">
                <div class="table-responsive table-sm">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Produk</th>
                                <th class="text-end">Terjual</th>
                                <th class="text-end">Revenue</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topProducts as $product)
                                <tr>
                                    <td>
                                        <strong>{{ $product->name }}</strong><br>
                                        <small class="text-muted">{{ $product->sku }}</small>
                                    </td>
                                    <td class="text-end">{{ $product->total_sold }} Unit</td>
                                    <td class="text-end">Rp {{ number_format($product->total_revenue, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted">Belum ada data penjualan</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Sales -->
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Penjualan Terbaru</h4>
                <div class="flex-shrink-0">
                    <a href="{{ route('sistok.sales.index') }}" class="btn btn-sm btn-secondary">Lihat Semua</a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive table-sm">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No. Invoice</th>
                                <th>Pelanggan</th>
                                <th>Status</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentSales as $sale)
                                <tr>
                                    <td><a href="{{ route('sistok.sales.show', $sale) }}">{{ $sale->invoice_number }}</a></td>
                                    <td>{{ $sale->customer->name }}</td>
                                    <td>
                                        @if($sale->payment_status === 'paid')
                                            <span class="badge bg-success">Lunas</span>
                                        @elseif($sale->payment_status === 'partial')
                                            <span class="badge bg-warning">Sebagian</span>
                                        @else
                                            <span class="badge bg-danger">Hutang</span>
                                        @endif
                                    </td>
                                    <td>Rp {{ number_format($sale->total_amount, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Belum ada data penjualan</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div> --}}

@endsection
