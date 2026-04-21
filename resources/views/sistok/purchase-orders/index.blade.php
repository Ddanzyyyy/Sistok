@extends('layout.app')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Daftar Purchase Order</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('sistok.dashboard') }}">SiStok</a></li>
                    <li class="breadcrumb-item active">PO</li>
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
        <a href="{{ route('sistok.purchase-orders.create') }}" class="btn btn-primary">
            <i class="ri-add-line"></i> Buat PO Baru
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">Purchase Order</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="poTable">
                <thead class="table-light">
                    <tr>
                        <th>No. PO</th>
                        <th>Supplier</th>
                        <th>Tgl Order</th>
                        <th>Gudang</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($purchaseOrders as $po)
                        <tr>
                            <td><strong>{{ $po->po_number }}</strong></td>
                            <td>{{ $po->supplier->name }}</td>
                            <td>{{ $po->order_date->format('d M Y') }}</td>
                            <td>{{ $po->warehouse->name }}</td>
                            <td>Rp {{ number_format($po->total_amount, 0, ',', '.') }}</td>
                            <td>
                                @if($po->status === 'pending')
                                    <span class="badge bg-warning">Pending</span>
                                @elseif($po->status === 'confirmed')
                                    <span class="badge bg-info">Confirmed</span>
                                @elseif($po->status === 'received')
                                    <span class="badge bg-success">Received</span>
                                @elseif($po->status === 'partial')
                                    <span class="badge bg-warning">Partial</span>
                                @else
                                    <span class="badge bg-danger">{{ ucfirst($po->status) }}</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('sistok.purchase-orders.show', $po) }}" class="btn btn-sm btn-info" title="Detail">
                                    <i class="ri-eye-line"></i>
                                </a>
                                @if($po->status !== 'cancelled')
                                    <form action="{{ route('sistok.purchase-orders.destroy', $po) }}" method="POST" style="display:inline;">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus PO ini?')" title="Hapus">
                                            <i class="ri-delete-bin-line"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Belum ada PO. <a href="{{ route('sistok.purchase-orders.create') }}">Buat sekarang</a>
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
        {{ $purchaseOrders->links() }}
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">

<script>
$(document).ready(function() {
    $('#poTable').DataTable({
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
