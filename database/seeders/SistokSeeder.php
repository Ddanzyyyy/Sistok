<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use App\Models\Warehouse;
use App\Models\Supplier;
use App\Models\Customer;
use App\Models\StockLocation;

class SistokSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Categories
        $categories = [
            [
                'name' => 'Elektronik',
                'slug' => 'elektronik',
                'description' => 'Produk elektronik dan gadget',
                'parent_id' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Pakaian',
                'slug' => 'pakaian',
                'description' => 'Koleksi pakaian pria dan wanita',
                'parent_id' => null,
                'is_active' => true,
            ],
            [
                'name' => 'Makanan & Minuman',
                'slug' => 'makanan-minuman',
                'description' => 'Produk makanan dan minuman',
                'parent_id' => null,
                'is_active' => true,
            ],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }

        // Create Warehouses
        $warehouses = [
            [
                'name' => 'Gudang Pusat Jakarta',
                'address' => 'Jl. Sudirman No. 123',
                'city' => 'Jakarta',
                'province' => 'DKI Jakarta',
                'postal_code' => '12920',
                'phone' => '021-1234567',
                'is_default' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Gudang Surabaya',
                'address' => 'Jl. Ahmad Yani No. 456',
                'city' => 'Surabaya',
                'province' => 'Jawa Timur',
                'postal_code' => '60123',
                'phone' => '031-7654321',
                'is_default' => false,
                'is_active' => true,
            ],
            [
                'name' => 'Gudang Bandung',
                'address' => 'Jl. Asia Afrika No. 789',
                'city' => 'Bandung',
                'province' => 'Jawa Barat',
                'postal_code' => '40111',
                'phone' => '022-9876543',
                'is_default' => false,
                'is_active' => true,
            ],
        ];

        foreach ($warehouses as $wh) {
            Warehouse::create($wh);
        }

        // Create Suppliers
        $suppliers = [
            [
                'name' => 'PT Elektronik Indonesia',
                'contact_person' => 'Budi Santoso',
                'email' => 'budi@elektronik.com',
                'phone' => '021-5555555',
                'address' => 'Jl. Gatot Subroto No. 100',
                'city' => 'Jakarta',
                'province' => 'DKI Jakarta',
                'postal_code' => '12960',
                'tax_id' => '12.345.678.9-012.000',
                'is_active' => true,
            ],
            [
                'name' => 'CV Fashion Bandung',
                'contact_person' => 'Siti Nurhaliza',
                'email' => 'siti@fashionbdg.com',
                'phone' => '022-4444444',
                'address' => 'Jl. Diponegoro No. 200',
                'city' => 'Bandung',
                'province' => 'Jawa Barat',
                'postal_code' => '40111',
                'tax_id' => '87.654.321.0-987.000',
                'is_active' => true,
            ],
            [
                'name' => 'UD Makanan Berkah',
                'contact_person' => 'Ahmad Mustafa',
                'email' => 'ahmad@makanan.com',
                'phone' => '031-3333333',
                'address' => 'Jl. Raya Wonokromo No. 300',
                'city' => 'Surabaya',
                'province' => 'Jawa Timur',
                'postal_code' => '60234',
                'tax_id' => '11.222.333.4-444.000',
                'is_active' => true,
            ],
        ];

        foreach ($suppliers as $sup) {
            Supplier::create($sup);
        }

        // Create Customers
        $customers = [
            [
                'name' => 'PT Maju Jaya',
                'email' => 'admin@majujaya.com',
                'phone' => '021-1111111',
                'address' => 'Jl. Jend. Sudirman No. 50',
                'city' => 'Jakarta',
                'province' => 'DKI Jakarta',
                'postal_code' => '12920',
                'type' => 'corporate',
                'credit_limit' => 100000000,
                'is_active' => true,
            ],
            [
                'name' => 'Toko Elektronik Rakyat',
                'email' => 'toko@elektronik.com',
                'phone' => '022-2222222',
                'address' => 'Jl. Braga No. 75',
                'city' => 'Bandung',
                'province' => 'Jawa Barat',
                'postal_code' => '40111',
                'type' => 'wholesale',
                'credit_limit' => 50000000,
                'is_active' => true,
            ],
            [
                'name' => 'Toko Fashion Modern',
                'email' => 'info@fashionmodern.com',
                'phone' => '031-3333333',
                'address' => 'Jl. Pemuda No. 88',
                'city' => 'Surabaya',
                'province' => 'Jawa Timur',
                'postal_code' => '60123',
                'type' => 'retail',
                'credit_limit' => 25000000,
                'is_active' => true,
            ],
        ];

        foreach ($customers as $cust) {
            Customer::create($cust);
        }

        // Create Products
        $products = [
            [
                'category_id' => 1,
                'name' => 'Laptop Gaming ROG',
                'sku' => 'ASUS-ROG-001',
                'description' => 'Laptop gaming dengan spesifikasi tinggi',
                'specifications' => 'Intel i9, RTX 4090, 32GB RAM, 1TB SSD',
                'purchase_price' => 15000000,
                'selling_price' => 18000000,
                'stock_minimum' => 5,
                'stock_maximum' => 20,
                'is_active' => true,
            ],
            [
                'category_id' => 1,
                'name' => 'Monitor 4K 32 inch',
                'sku' => 'MON-4K-001',
                'description' => 'Monitor 4K untuk gaming dan design',
                'specifications' => '32 inch, 4K UHD, 144Hz',
                'purchase_price' => 5000000,
                'selling_price' => 6500000,
                'stock_minimum' => 3,
                'stock_maximum' => 10,
                'is_active' => true,
            ],
            [
                'category_id' => 2,
                'name' => 'Kemeja Premium Pria',
                'sku' => 'KMJ-PREM-001',
                'description' => 'Kemeja premium bahan berkualitas',
                'specifications' => 'Cotton 100%, Size M-XXL, Available Colors: Putih, Biru, Merah',
                'purchase_price' => 150000,
                'selling_price' => 300000,
                'stock_minimum' => 20,
                'stock_maximum' => 100,
                'is_active' => true,
            ],
            [
                'category_id' => 3,
                'name' => 'Kopi Premium 250g',
                'sku' => 'KPY-PREM-001',
                'description' => 'Kopi arabika pilihan dari Toraja',
                'specifications' => '250g per pack, Degree: Medium Roast',
                'purchase_price' => 45000,
                'selling_price' => 75000,
                'stock_minimum' => 50,
                'stock_maximum' => 300,
                'is_active' => true,
            ],
        ];

        foreach ($products as $prod) {
            $margin = (($prod['selling_price'] - $prod['purchase_price']) / $prod['purchase_price']) * 100;
            $prod['margin_percentage'] = $margin;
            Product::create($prod);
        }

        // Create Stock Locations
        $stockData = [
            ['product_id' => 1, 'warehouse_id' => 1, 'quantity_available' => 8],
            ['product_id' => 1, 'warehouse_id' => 2, 'quantity_available' => 5],
            ['product_id' => 2, 'warehouse_id' => 1, 'quantity_available' => 4],
            ['product_id' => 2, 'warehouse_id' => 3, 'quantity_available' => 6],
            ['product_id' => 3, 'warehouse_id' => 1, 'quantity_available' => 40],
            ['product_id' => 3, 'warehouse_id' => 2, 'quantity_available' => 35],
            ['product_id' => 4, 'warehouse_id' => 1, 'quantity_available' => 100],
            ['product_id' => 4, 'warehouse_id' => 3, 'quantity_available' => 80],
        ];

        foreach ($stockData as $stock) {
            StockLocation::create($stock);
        }
    }
}
