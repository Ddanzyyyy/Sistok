@extends('layout.app')

@section('content')
<div class="row mb-3">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0">Detail Purchase Order</h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="{{ route('sistok.dashboard') }}">SiStok</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('sistok.purchase-orders.index') }}">Purchase Order</a></li>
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
                    <h5 class="card-title mb-0">Informasi Purchase Order</h5>
                    <div>
                        @if($purchaseOrder->status === 'draft')
                            <span class="badge bg-secondary">Draft</span>
                        @elseif($purchaseOrder->status === 'confirmed')
                            <span class="badge bg-primary">Confirmed</span>
                        @elseif($purchaseOrder->status === 'received')
                            <span class="badge bg-success">Received</span>
                        @else
                            <span class="badge bg-danger">Cancelled</span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="text-muted mb-1">Nomor PO</p>
                        <h6>{{ $purchaseOrder->po_number ?? 'N/A' }}</h6>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted mb-1">Supplier</p>
                        <h6>{{ $purchaseOrder->supplier->name }}</h6>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <p class="text-muted mb-1">Tanggal PO</p>
                        <h6>{{ $purchaseOrder->po_date->format('d M Y') }}</h6>
                    </div>
                    <div class="col-md-6">
                        <p class="text-muted mb-1">Target Kirim</p>
                        <h6>{{ $purchaseOrder->expected_delivery_date->format('d M Y') }}</h6>
                    </div>
                </div>

                @if($purchaseOrder->notes)
                    <div class="mb-3">
                        <p class="text-muted mb-1">Catatan</p>
                        <p>{{ $purchaseOrder->notes }}</p>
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
                                <th class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($purchaseOrder->items as $item)
                                <tr>
                                    <td>
                                        {{ $item->product->name }}<br>
                                        <small class="text-muted">SKU: {{ $item->product->sku }}</small>
                                    </td>
                                    <td class="text-end">{{ $item->quantity }}</td>
                                    <td class="text-end">Rp {{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                    <td class="text-end">Rp {{ number_format($item->quantity * $item->unit_price, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">Tidak ada produk</td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <th colspan="3" class="text-end">Total:</th>
                                <th class="text-end">Rp {{ number_format($purchaseOrder->total_amount, 0, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="d-flex gap-2">
                    <a href="{{ route('sistok.purchase-orders.index') }}" class="btn btn-secondary">
                        <i class="ri-arrow-left-line"></i> Kembali
                    </a>
                    @if($purchaseOrder->status === 'draft')
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#confirmModal">
                            <i class="ri-check-line"></i> Confirm
                        </button>
                    @endif
                    @if(in_array($purchaseOrder->status, ['draft', 'confirmed']))
                        <form action="{{ route('sistok.purchase-orders.destroy', $purchaseOrder) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin membatalkan PO ini?')">
                                <i class="ri-close-line"></i> Batalkan
                            </button>
                        </form>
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
                    <h6>{{ $purchaseOrder->created_at->format('d M Y') }}</h6>
                </div>
                <div class="mb-3">
                    <p class="text-muted mb-1">Diperbarui</p>
                    <h6>{{ $purchaseOrder->updated_at->format('d M Y') }}</h6>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="confirmModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Purchase Order</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('sistok.purchase-orders.update', $purchaseOrder) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body">
                    <input type="hidden" name="status" value="confirmed">
                    <p>Yakin ingin mengkonfirmasi purchase order ini? Setelah dikonfirmasi, PO tidak dapat diubah.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Ya, Konfirmasi</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
