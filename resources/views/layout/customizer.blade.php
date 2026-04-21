@extends('layout.app')

@section('content')
<!-- Customizer Toggler -->
<div class="customizer-setting d-none d-md-block">
    <div class="btn-info btn-rounded shadow-lg btn btn-icon btn-lg p-2" data-bs-toggle="offcanvas" data-bs-target="#theme-settings-offcanvas" aria-controls="theme-settings-offcanvas">
        <i class='mdi mdi-spin mdi-cog-outline fs-22'></i>
    </div>
</div>

<!-- Theme Settings Offcanvas -->
<div class="offcanvas offcanvas-end border-0" tabindex="-1" id="theme-settings-offcanvas">
    <div class="d-flex align-items-center bg-secondary bg-gradient p-3 offcanvas-header">
        <h5 class="m-0 me-2 text-white">SiStok Theme Customizer</h5>
        <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body p-0">
        <div data-simplebar class="h-100">
            <div class="p-4">
                <!-- Use Secondary as Primary -->
                <h6 class="mb-0 fw-bold text-uppercase">Primary Theme Color</h6>
                <p class="text-muted">Use Secondary Color as Primary</p>
                <div class="row mb-3">
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="useSecondaryAsPrimaryCheck" checked>
                            <label class="form-check-label" for="useSecondaryAsPrimaryCheck">
                                Enable (Recommended for SiStok)
                            </label>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <!-- Dark Mode -->
                <h6 class="mb-0 fw-bold text-uppercase">Color Scheme</h6>
                <p class="text-muted">Choose your theme style</p>
                <div class="colorscheme-cardradio mb-3">
                    <div class="row">
                        <div class="col-6">
                            <div class="form-check card-radio">
                                <input class="form-check-input" type="radio" name="themeMode" id="themeLightRadio" value="light" checked>
                                <label class="form-check-label p-0 avatar-md w-100" for="themeLightRadio">
                                    <span class="d-flex h-100 flex-column justify-content-center align-items-center">
                                        <span class="d-block w-50 h-50 bg-light rounded"></span>
                                    </span>
                                </label>
                            </div>
                            <h5 class="fs-13 text-center mt-2">Light</h5>
                        </div>
                        <div class="col-6">
                            <div class="form-check card-radio">
                                <input class="form-check-input" type="radio" name="themeMode" id="themeDarkRadio" value="dark">
                                <label class="form-check-label p-0 avatar-md w-100" for="themeDarkRadio">
                                    <span class="d-flex h-100 flex-column justify-content-center align-items-center">
                                        <span class="d-block w-50 h-50 bg-dark rounded"></span>
                                    </span>
                                </label>
                            </div>
                            <h5 class="fs-13 text-center mt-2">Dark</h5>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <!-- Sidebar Compact -->
                <h6 class="mb-0 fw-bold text-uppercase">Sidebar</h6>
                <p class="text-muted">Toggle sidebar size</p>
                <div class="row mb-3">
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="sidebarCompactCheck">
                            <label class="form-check-label" for="sidebarCompactCheck">
                                Compact Sidebar
                            </label>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <!-- Actions -->
                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-primary w-50" id="saveThemeBtn">
                        <i class="mdi mdi-content-save me-1"></i> Save
                    </button>
                    <button type="button" class="btn btn-outline-secondary w-50" id="resetThemeBtn">
                        <i class="mdi mdi-refresh me-1"></i> Reset
                    </button>
                </div>

                <p class="text-muted text-center mt-3 mb-0">
                    <small>Settings saved to browser localStorage</small>
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Original Content -->
@yield('customizer_content')

@endsection
