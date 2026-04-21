# 🚀 SiStok - QUICK START (1 Menit Setup!)

## Untuk Memulai Dengan Cepat:

### Step 1: Copy 3 Command Ini
```bash
php artisan migrate
php artisan db:seed --class=SistokSeeder
php artisan serve
```

### Step 2: Buka Browser
```
http://localhost:8000/sistok/dashboard
```

### Step 3: Login
```
Email: admin@sistok.local
Password: admin123
```

**DONE! ✅ Dashboard sudah siap digunakan!**

---

## 📋 Apa Yang Sudah Ada:

✅ Dashboard dengan 4 KPI cards  
✅ Manajemen produk lengkap  
✅ Tracking stok real-time  
✅ Purchase Order system  
✅ Sales invoicing  
✅ Supplier & customer management  
✅ Laporan stok  
✅ Sidebar navigation yang rapi  

---

## 🔗 Link-Link Penting:

**Dashboard**: http://localhost:8000/sistok/dashboard  
**Produk**: http://localhost:8000/sistok/products  
**Stok**: http://localhost:8000/sistok/stock  
**PO**: http://localhost:8000/sistok/purchase-orders  
**Penjualan**: http://localhost:8000/sistok/sales  
**Laporan Stok**: http://localhost:8000/sistok/reports/stock  

---

## 📖 Baca Ini Jika Ada Masalah:

1. **SISTOK_README.md** - Dokumentasi lengkap
2. **SISTOK_FINAL_REPORT.md** - Detail semua fitur
3. **SISTOK_CHECKLIST.md** - Daftar fitur

---

## ⚙️ Untuk Setup Manual (Jika Step 1-3 Error):

```bash
# 1. Buat folder struktur
mkdir resources/views/sistok/products
mkdir resources/views/sistok/categories
mkdir resources/views/sistok/stock
mkdir resources/views/sistok/purchase-orders
mkdir resources/views/sistok/sales
mkdir resources/views/sistok/suppliers
mkdir resources/views/sistok/customers
mkdir resources/views/sistok/reports

# 2. Run migrations
php artisan migrate --force

# 3. Seed data
php artisan db:seed --class=SistokSeeder

# 4. Buat user (jika belum ada)
php artisan tinker
> User::create(['name' => 'Admin', 'email' => 'admin@sistok.local', 'password' => bcrypt('admin123')])

# 5. Clear cache
php artisan config:cache

# 6. Start server
php artisan serve
```

---

## ✨ Fitur-Fitur Ready To Use:

- ✅ Dashboard overview dengan KPI
- ✅ CRUD produk dengan foto
- ✅ Real-time stock tracking
- ✅ Purchase Order management
- ✅ Sales invoice creation
- ✅ Supplier management
- ✅ Customer management
- ✅ Stock reports
- ✅ Audit trail (stock_logs)

---

## 🎯 Apa Bisa Dilakukan Sekarang:

1. **Tambah Produk** → Menu Produk → Tambah Produk
2. **Lihat Stok** → Menu Stok → Stok Real-time
3. **Buat PO** → Menu Pembelian → Buat PO Baru
4. **Buat Invoice** → Menu Penjualan → Buat Invoice
5. **Lihat Laporan** → Menu Laporan → Laporan Stok

---

## 💡 Pro Tips:

- Sample data sudah ada (3 warehouse, 3 supplier, 3 customer, 4 produk)
- Bisa langsung test semua fitur
- Sidebar menu sudah terintegrasi
- Theme Secondary sudah diterapkan
- DataTable sudah aktif di semua list page

---

**🎉 Selamat menggunakan SiStok!**

Untuk bantuan lebih lanjut, baca file dokumentasi di folder project.
