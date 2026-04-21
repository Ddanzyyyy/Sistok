@extends('layout.app')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Log Stok</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('sistok.dashboard') }}">SiStok</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('sistok.stock.index') }}">Stok</a></li>
                    <li class="breadcrumb-item active">Log</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row mb-3">
    <div class="col-12">
        <form method="GET" action="{{ route('sistok.stock.logs') }}" class="row g-2">
            <div class="col-md-4">
                <select name="product_id" class="form-control">
                    <option value="">-- Semua Produk --</option>
                    @foreach($products as $product)
                        <option value="{{ $product->id }}" {{ request('product_id') == $product->id ? 'selected' : '' }}>
                            {{ $product->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <select name="type" class="form-control">
                    <option value="">-- Semua Tipe --</option>
                    <option value="in" {{ request('type') === 'in' ? 'selected' : '' }}>Masuk</option>
                    <option value="out" {{ request('type') === 'out' ? 'selected' : '' }}>Keluar</option>
                    <option value="adjustment" {{ request('type') === 'adjustment' ? 'selected' : '' }}>Penyesuaian</option>
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="ri-filter-line"></i> Filter
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">History Perubahan Stok</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="logsTable">
                <thead class="table-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Produk</th>
                        <th>Tipe</th>
                        <th>Keterangan</th>
                        <th class="text-end">Jumlah</th>
                        <th class="text-end">Stok Sebelum</th>
                        <th class="text-end">Stok Sesudah</th>
                        <th>User</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td>{{ $log->created_at->format('d M Y H:i') }}</td>
                            <td>
                                <strong>{{ $log->product->name }}</strong><br>
                                <small class="text-muted">{{ $log->product->sku }}</small>
                            </td>
                            <td>
                                @if($log->type === 'in')
                                    <span class="badge bg-success">Masuk</span>
                                @elseif($log->type === 'out')
                                    <span class="badge bg-danger">Keluar</span>
                                @elseif($log->type === 'adjustment')
                                    <span class="badge bg-warning">Penyesuaian</span>
                                @else
                                    <span class="badge bg-secondary">Transfer</span>
                                @endif
                            </td>
                            <td>{{ $log->description }}</td>
                            <td class="text-end">
                                @if($log->type === 'in')
                                    <span class="text-success">+{{ $log->quantity }}</span>
                                @else
                                    <span class="text-danger">-{{ $log->quantity }}</span>
                                @endif
                            </td>
                            <td class="text-end">{{ $log->stock_before }}</td>
                            <td class="text-end">{{ $log->stock_after }}</td>
                            <td>{{ $log->user->name ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                Tidak ada log stok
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
        {{ $logs->links() }}
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">

<script>
$(document).ready(function() {
    $('#logsTable').DataTable({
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
