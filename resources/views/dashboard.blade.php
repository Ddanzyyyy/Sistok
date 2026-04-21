@extends('layout.app')

@section('content')
<!-- Alert Messages -->
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<!-- Welcome Card -->
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-1">
                        <h5 class="card-title mb-1">Selamat Datang, {{ Auth::user()->name }}!</h5>
                        <p class="text-muted mb-0">Anda berhasil login ke sistem Velzone Admin Dashboard</p>
                    </div>
                    <div class="badge bg-success-subtle text-success p-3 rounded-circle">
                        <i class="mdi mdi-check-circle fs-20"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Content Grid -->
{{-- <div class="row mt-4">
    <div class="col-md-6 col-lg-3">
        <div class="card card-animate">
            <div class="card-body">
                <div class="d-flex align-items-end justify-content-between">
                    <div>
                        <h4 class="fs-22 fw-semibold ff-secondary mb-4"><span class="counter-value" data-target="7585">0</span></h4>
                        <span class="badge bg-light text-dark mb-0">Total Orders</span>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-info-subtle rounded fs-3">
                            <i class="bi bi-cart-fill text-info"></i>
                        </span>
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
                        <h4 class="fs-22 fw-semibold ff-secondary mb-4"><span class="counter-value" data-target="2548">0</span></h4>
                        <span class="badge bg-light text-dark mb-0">Total Revenue</span>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-success-subtle rounded fs-3">
                            <i class="bi bi-coin text-success"></i>
                        </span>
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
                        <h4 class="fs-22 fw-semibold ff-secondary mb-4"><span class="counter-value" data-target="3264">0</span></h4>
                        <span class="badge bg-light text-dark mb-0">Total Users</span>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-warning-subtle rounded fs-3">
                            <i class="bi bi-people-fill text-warning"></i>
                        </span>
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
                        <h4 class="fs-22 fw-semibold ff-secondary mb-4"><span class="counter-value" data-target="1385">0</span></h4>
                        <span class="badge bg-light text-dark mb-0">Growth Rate</span>
                    </div>
                    <div class="avatar-sm flex-shrink-0">
                        <span class="avatar-title bg-danger-subtle rounded fs-3">
                            <i class="bi bi-graph-up text-danger"></i>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> --}}
@endsection
