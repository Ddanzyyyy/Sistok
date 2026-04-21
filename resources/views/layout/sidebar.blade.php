<!-- ========== App Menu ========== -->
<div class="app-menu navbar-menu">
	<!-- LOGO -->
	<div class="navbar-brand-box">
		<!-- Dark Logo-->
		<a href="index.html" class="logo logo-dark">
			<span class="logo-sm">
				<img src="{{ asset('Admin-Template-velzone/assets/images/logo-sm.png') }}" alt="" height="22">
			</span>
			<span class="logo-lg">
				<img src="{{ asset('Admin-Template-velzone/assets/images/logo-dark.png') }}" alt="" height="17">
			</span>
		</a>
		<!-- Light Logo-->
		<a href="index.html" class="logo logo-light">
			<span class="logo-sm">
				<img src="{{ asset('Admin-Template-velzone/assets/images/logo-sm.png') }}" alt="" height="22">
			</span>
			<span class="logo-lg">
				<img src="{{ asset('Admin-Template-velzone/assets/images/logo-light.png') }}" alt="" height="17">
			</span>
		</a>
		<button type="button" class="btn btn-sm p-0 fs-20 header-item float-end btn-vertical-sm-hover"
			id="vertical-hover">
			<i class="ri-record-circle-line"></i>
		</button>
	</div>

	<div id="scrollbar">
		<div class="container-fluid">

			<div id="two-column-menu">
			</div>
			<ul class="navbar-nav" id="navbar-nav">
				<li class="menu-title"><span data-key="t-menu">SiStok - Sistem Inventaris</span></li>
				
				<!-- Dashboard -->
				<li class="nav-item">
					<a href="{{ route('sistok.dashboard') }}" class="nav-link">
						<i class="ri-dashboard-line"></i>
						<span data-key="t-dashboard">Dashboard</span>
					</a>
				</li>

				<!-- Manajemen Produk -->
				<li class="nav-item">
					<a class="nav-link menu-link" href="#sidebarProducts" data-bs-toggle="collapse" role="button"
						aria-expanded="false" aria-controls="sidebarProducts">
						<i class="ri-inbox-archive-line"></i> <span data-key="t-products">Produk & Kategori</span>
						{{-- <span class="badge badge-pill bg-info float-end">3</span> --}}
					</a>
					<div class="collapse menu-dropdown" id="sidebarProducts">
						<ul class="nav nav-sm flex-column">
							<li class="nav-item">
								<a href="{{ route('sistok.products.index') }}" class="nav-link">Daftar Produk</a>
							</li>
							<li class="nav-item">
								<a href="{{ route('sistok.products.create') }}" class="nav-link">Tambah Produk</a>
							</li>
							<li class="nav-item">
								<a href="{{ route('sistok.categories.index') }}" class="nav-link">Kategori</a>
							</li>
						</ul>
					</div>
				</li>

				<!-- Tracking Stok -->
				<li class="nav-item">
					<a class="nav-link menu-link" href="#sidebarStock" data-bs-toggle="collapse" role="button"
						aria-expanded="false" aria-controls="sidebarStock">
						<i class="ri-database-2-line"></i> <span data-key="t-stock">Tracking Stok</span>
						{{-- <span class="badge badge-pill bg-warning float-end">2</span> --}}
					</a>
					<div class="collapse menu-dropdown" id="sidebarStock">
						<ul class="nav nav-sm flex-column">
							<li class="nav-item">
								<a href="{{ route('sistok.stock.index') }}" class="nav-link">Stok Real-time</a>
							</li>
							<li class="nav-item">
								<a href="{{ route('sistok.stock.transfer') }}" class="nav-link">Transfer Stok</a>
							</li>
						</ul>
					</div>
				</li>

				<!-- Pembelian / PO -->
				<li class="nav-item">
					<a class="nav-link menu-link" href="#sidebarPurchase" data-bs-toggle="collapse" role="button"
						aria-expanded="false" aria-controls="sidebarPurchase">
						<i class="ri-shopping-cart-line"></i> <span data-key="t-purchase">Pembelian (PO)</span>
						{{-- <span class="badge badge-pill bg-success float-end">3</span> --}}
					</a>
					<div class="collapse menu-dropdown" id="sidebarPurchase">
						<ul class="nav nav-sm flex-column">
							<li class="nav-item">
								<a href="{{ route('sistok.purchase-orders.index') }}" class="nav-link">PO List</a>
							</li>
							<li class="nav-item">
								<a href="{{ route('sistok.purchase-orders.create') }}" class="nav-link">Buat PO</a>
							</li>
							<li class="nav-item">
								<a href="{{ route('sistok.suppliers.index') }}" class="nav-link">Supplier</a>
							</li>
						</ul>
					</div>
				</li>

				<!-- Penjualan / Sales -->
				<li class="nav-item">
					<a class="nav-link menu-link" href="#sidebarSales" data-bs-toggle="collapse" role="button"
						aria-expanded="false" aria-controls="sidebarSales">
						<i class="ri-store-2-line"></i> <span data-key="t-sales">Penjualan</span>
						{{-- <span class="badge badge-pill bg-danger float-end">3</span> --}}
					</a>
					<div class="collapse menu-dropdown" id="sidebarSales">
						<ul class="nav nav-sm flex-column">
							<li class="nav-item">
								<a href="{{ route('sistok.sales.index') }}" class="nav-link">Invoice Penjualan</a>
							</li>
							<li class="nav-item">
								<a href="{{ route('sistok.sales.create') }}" class="nav-link">Buat Invoice</a>
							</li>
							<li class="nav-item">
								<a href="{{ route('sistok.customers.index') }}" class="nav-link">Pelanggan</a>
							</li>
						</ul>
					</div>
				</li>

				<!-- Laporan & Analytics -->
				<li class="nav-item">
					<a class="nav-link menu-link" href="#sidebarReports" data-bs-toggle="collapse" role="button"
						aria-expanded="false" aria-controls="sidebarReports">
						<i class="ri-bar-chart-line"></i> <span data-key="t-reports">Laporan & Analytics</span>
						{{-- <span class="badge badge-pill bg-primary float-end">4</span> --}}
					</a>
					<div class="collapse menu-dropdown" id="sidebarReports">
						<ul class="nav nav-sm flex-column">
							<li class="nav-item">
								<a href="{{ route('sistok.reports.stock') }}" class="nav-link">Laporan Stok</a>
							</li>
							<li class="nav-item">
								<a href="{{ route('sistok.reports.sales') }}" class="nav-link">Laporan Penjualan</a>
							</li>
							<li class="nav-item">
								<a href="{{ route('sistok.reports.profit') }}" class="nav-link">Analisa Profit</a>
							</li>
							<li class="nav-item">
								<a href="{{ route('sistok.reports.top-products') }}" class="nav-link">Top Produk Terlaris</a>
							</li>
						</ul>
					</div>
				</li>

			</ul>
		</div>
		<!-- Sidebar -->
	</div>

	<div class="sidebar-background"></div>
</div>
<!-- Left Sidebar End -->
<!-- Vertical Overlay-->
{{-- <div class="vertical-overlay"></div> --}}