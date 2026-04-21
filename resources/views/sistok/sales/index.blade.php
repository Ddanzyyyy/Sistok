@extends('layout.app')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Daftar Invoice Penjualan</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('sistok.dashboard') }}">SiStok</a></li>
                    <li class="breadcrumb-item active">Penjualan</li>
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
        <a href="{{ route('sistok.sales.create') }}" class="btn btn-primary">
            <i class="ri-add-line"></i> Buat Invoice
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="card-title mb-0">Invoice Penjualan</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="salesTable">
                <thead class="table-light">
                    <tr>
                        <th>No. Invoice</th>
                        <th>Pelanggan</th>
                        <th>Tgl Invoice</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Pembayaran</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $invoice)
                        <tr>
                            <td><strong>{{ $invoice->invoice_number }}</strong></td>
                            <td>{{ $invoice->customer->name }}</td>
                            <td>{{ $invoice->invoice_date->format('d M Y') }}</td>
                            <td>Rp {{ number_format($invoice->total_amount, 0, ',', '.') }}</td>
                            <td>
                                @if($invoice->status === 'draft')
                                    <span class="badge bg-secondary">Draft</span>
                                @elseif($invoice->status === 'issued')
                                    <span class="badge bg-info">Issued</span>
                                @else
                                    <span class="badge bg-warning">{{ ucfirst($invoice->status) }}</span>
                                @endif
                            </td>
                            <td>
                                @if($invoice->payment_status === 'paid')
                                    <span class="badge bg-success">Lunas</span>
                                @elseif($invoice->payment_status === 'partial')
                                    <span class="badge bg-warning">Sebagian</span>
                                @else
                                    <span class="badge bg-danger">Hutang</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('sistok.sales.show', $invoice) }}" class="btn btn-sm btn-info" title="Detail">
                                    <i class="ri-eye-line"></i>
                                </a>
                                @if($invoice->status === 'draft')
                                    <a href="{{ route('sistok.sales.edit', $invoice) }}" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="ri-edit-line"></i>
                                    </a>
                                @endif
                                @if($invoice->status !== 'paid')
                                    <form action="{{ route('sistok.sales.destroy', $invoice) }}" method="POST" style="display:inline;">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus invoice ini?')" title="Hapus">
                                            <i class="ri-delete-bin-line"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Belum ada invoice. <a href="{{ route('sistok.sales.create') }}">Buat sekarang</a>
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
        {{ $invoices->links() }}
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
<link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">

<script>
$(document).ready(function() {
    $('#salesTable').DataTable({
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
