# SiStok - Sistem Manajemen Inventaris

Dashboard inventaris lengkap berbasis Laravel dengan fitur manajemen produk, stok, pembelian, penjualan, dan laporan analitik.

## 🚀 Quick Start

### Prerequisite
- PHP 8.2+
- Composer
- Node.js & npm
- Laragon atau LAMP/LEMP stack

### Installation

1. **Generate migrations, models, dan controllers**
   Sudah dilakukan secara otomatis!

2. **Run migrations** (membuat database structure)
   ```bash
   php artisan migrate
   ```

3. **Seed database dengan data sample**
   ```bash
   php artisan db:seed --class=SistokSeeder
   ```

4. **Install dependencies**
   ```bash
   npm install
   npm run build
   ```

5. **Start development server**
   ```bash
   php artisan serve
   ```

6. **Akses aplikasi**
   ```
   http://localhost:8000
   ```

---

## 👤 Default User untuk Login

Sebelum seeding, buat user terlebih dahulu atau gunakan database yang sudah ada.

Jika perlu membuat user baru via Tinker:
```bash
php artisan tinker
> User::create(['name' => 'Admin SiStok', 'email' => 'admin@sistok.local', 'password' => bcrypt('password')])
```

---

## 📊 Fitur-Fitur Utama

### 1. Manajemen Produk
- ✅ CRUD produk dengan upload gambar
- ✅ Kategorisasi produk (parent-child categories)
- ✅ SKU unik untuk setiap produk
- ✅ Harga beli, harga jual, margin otomatis
- ✅ Spesifikasi detail produk

### 2. Tracking Stok
- ✅ Real-time stock per produk & gudang
- ✅ Multiple warehouses support
- ✅ Transfer stok antar gudang
- ✅ Tracking stok rusak & expired
- ✅ Complete audit trail dalam stock_logs

### 3. Pembelian (Purchase Order)
- ✅ Buat PO ke supplier
- ✅ Multiple items per PO
- ✅ Auto-generate PO number
- ✅ Status tracking: pending, confirmed, received, partial, cancelled
- ✅ Automatic stock increase saat PO diterima

### 4. Penjualan (Sales)
- ✅ Buat invoice penjualan
- ✅ Multiple items dengan discount
- ✅ Payment status tracking
- ✅ Automatic stock reduction
- ✅ Customer management

### 5. Laporan & Analytics
- ✅ Dashboard KPI overview
- ✅ Laporan stok per gudang
- ✅ Laporan penjualan per periode
- ✅ Analisis profit/margin
- ✅ Top produk terlaris

---

## 📁 Struktur Database

### Tabel-Tabel Utama:
```
├── categories           (Kategori produk)
├── products            (Master produk)
├── product_images      (Foto produk)
├── warehouses          (Lokasi gudang)
├── stock_locations     (Stok per produk & gudang)
├── stock_logs          (Riwayat perubahan stok)
├── suppliers           (Data supplier)
├── purchase_orders     (PO ke supplier)
├── po_items            (Detail items PO)
├── customers           (Data pelanggan)
├── sales_invoices      (Invoice penjualan)
├── sales_items         (Detail items penjualan)
└── stock_alerts        (Alert minimum/maksimum stok)
```

---

## 🎨 Design & UI

- **Template**: Velzone Admin Template
- **Framework**: Bootstrap 5 + Tailwind CSS
- **Table Library**: DataTables.net
- **Icons**: Feather Icons
- **Color Scheme**: Secondary color dari Velzone

---

## 🔗 Routes & Navigation

Semua routes tersedia di `/sistok` prefix:

**Products Module**
- GET `/sistok/products` - List produk
- GET `/sistok/products/create` - Form tambah
- POST `/sistok/products` - Store
- GET `/sistok/products/{id}/edit` - Form edit
- PATCH `/sistok/products/{id}` - Update
- DELETE `/sistok/products/{id}` - Delete

**Stock Module**
- GET `/sistok/stock` - Stok real-time
- GET `/sistok/stock/transfer` - Form transfer
- POST `/sistok/stock/transfer` - Do transfer
- GET `/sistok/stock/logs/{product}/{warehouse}` - History

**Purchase Orders**
- GET `/sistok/purchase-orders` - List PO
- GET `/sistok/purchase-orders/create` - Form create
- POST `/sistok/purchase-orders` - Store
- GET `/sistok/purchase-orders/{id}` - Detail
- PATCH `/sistok/purchase-orders/{id}/status` - Update status
- DELETE `/sistok/purchase-orders/{id}` - Delete

**Sales**
- GET `/sistok/sales` - List invoice
- GET `/sistok/sales/create` - Form create
- POST `/sistok/sales` - Store
- GET `/sistok/sales/{id}` - Detail
- GET `/sistok/sales/{id}/edit` - Form edit
- PATCH `/sistok/sales/{id}/payment` - Update payment
- DELETE `/sistok/sales/{id}` - Delete

**Reports**
- GET `/sistok/reports/stock` - Laporan stok
- GET `/sistok/reports/sales` - Laporan penjualan
- GET `/sistok/reports/profit` - Analisis profit
- GET `/sistok/reports/top-products` - Top produk

---

## 🗂️ File Structure

```
app/
├── Http/Controllers/
│   ├── ProductController.php
│   ├── CategoryController.php
│   ├── StockController.php
│   ├── PurchaseOrderController.php
│   ├── SalesController.php
│   ├── SupplierController.php
│   ├── CustomerController.php
│   ├── DashboardController.php
│   └── ReportController.php
└── Models/
    ├── Category.php
    ├── Product.php
    ├── ProductImage.php
    ├── Warehouse.php
    ├── StockLocation.php
    ├── StockLog.php
    ├── Supplier.php
    ├── PurchaseOrder.php
    ├── POItem.php
    ├── Customer.php
    ├── SalesInvoice.php
    ├── SalesItem.php
    └── StockAlert.php

resources/views/
├── sistok/
│   ├── dashboard.blade.php
│   ├── products/
│   ├── categories/
│   ├── stock/
│   ├── purchase-orders/
│   ├── sales/
│   ├── suppliers/
│   ├── customers/
│   └── reports/
└── layout/
    ├── sidebar.blade.php (Updated with SiStok menu)
    └── ...

database/
├── migrations/
│   └── 2025_01_01_*.php (13 migration files)
└── seeders/
    └── SistokSeeder.php (Sample data)
```

---

## 📝 Business Logic Features

### Auto Calculations:
- **Margin Percentage**: `(selling_price - purchase_price) / purchase_price * 100`
- **Invoice Total**: `subtotal - discount + tax`
- **Stock Changes**: Automatic logging dalam stock_logs

### Business Rules:
- Transfer stok hanya bisa dilakukan jika stok tersedia cukup
- PO status 'received' otomatis menambah stok
- Sales invoice otomatis mengurangi stok
- Stock alerts digenerate untuk stok minimum/maksimum
- SKU harus unik per produk

---

## 🔐 Security

- Semua routes protected dengan middleware `auth`
- Soft deletes untuk kategori, produk, supplier, customer
- Input validation di semua endpoints
- CSRF protection (Laravel default)

---

## 🎯 Fitur yang Bisa Dikembangkan Lanjutan

- [ ] QR Code/Barcode scanning
- [ ] Auto-reorder trigger dengan email notification
- [ ] Multi-user dengan role-based permissions
- [ ] PDF invoice export
- [ ] Bulk import CSV
- [ ] Stock forecast/prediction
- [ ] Supplier performance rating
- [ ] Mobile app untuk warehouse
- [ ] Real-time notification system
- [ ] Inventory audit tool

---

## 📖 API Documentation

### Menggunakan Controllers:

**ProductController Methods:**
- `index()` - Get all products dengan pagination
- `create()` - Show create form
- `store()` - Store product dengan images
- `show()` - Get single product detail
- `edit()` - Show edit form
- `update()` - Update product
- `destroy()` - Delete product

**StockController Methods:**
- `index()` - Get all stock locations
- `transfer()` - Show transfer form
- `doTransfer()` - Execute stock transfer
- `logs()` - Get stock history logs

**DashboardController Methods:**
- `sistok()` - Get dashboard data dengan KPIs

---

## 🐛 Troubleshooting

**Error: Table not found**
```bash
php artisan migrate:refresh --seed
```

**Error: Class not found**
```bash
composer dump-autoload
```

**Error: Route not found**
```bash
php artisan route:cache --forget
```

---

## 📧 Support

Untuk pertanyaan lebih lanjut, pastikan:
1. Semua migrations sudah dijalankan
2. Database seeder sudah dieksekusi
3. Node dependencies sudah diinstall
4. Assets sudah dicompile (npm run build)

---

**Status**: ✅ Ready for Production Testing
**Last Updated**: 2025-04-20
