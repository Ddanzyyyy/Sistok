<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Warehouse;
use App\Models\PurchaseOrder;
use App\Models\SalesInvoice;
use App\Models\StockLocation;
use App\Models\Supplier;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function sistok()
    {
        // KPI Cards
        $totalProducts = Product::where('is_active', true)->count();
        $totalWarehouses = Warehouse::where('is_active', true)->count();
        $lowStockProducts = StockLocation::select('stock_locations.*')
            ->join('products', 'stock_locations.product_id', '=', 'products.id')
            ->whereRaw('stock_locations.quantity_available <= products.stock_minimum')
            ->count();
        
        $totalInventoryValue = Product::join('stock_locations', 'products.id', '=', 'stock_locations.product_id')
            ->select(DB::raw('SUM(products.purchase_price * stock_locations.quantity_available) as total'))
            ->value('total') ?? 0;

        // Recent Purchase Orders
        $recentPOs = PurchaseOrder::with('supplier')
            ->latest('order_date')
            ->limit(5)
            ->get();

        // Recent Sales Invoices
        $recentSales = SalesInvoice::with('customer')
            ->latest('invoice_date')
            ->limit(5)
            ->get();

        // Stock Overview
        $stockSummary = StockLocation::select(
            DB::raw('COUNT(DISTINCT product_id) as total_products'),
            DB::raw('SUM(quantity_available) as total_available'),
            DB::raw('SUM(quantity_damaged) as total_damaged'),
            DB::raw('SUM(quantity_expired) as total_expired')
        )->first();

        // Top 5 Products by Sales
        $topProducts = SalesInvoice::selectRaw('
            products.id,
            products.name,
            products.sku,
            SUM(sales_items.quantity) as total_sold,
            SUM(sales_items.line_total) as total_revenue
        ')
            ->join('sales_items', 'sales_invoices.id', '=', 'sales_items.sales_invoice_id')
            ->join('products', 'sales_items.product_id', '=', 'products.id')
            ->groupBy('products.id', 'products.name', 'products.sku')
            ->orderBy('total_sold', 'desc')
            ->limit(5)
            ->get();

        // Profit Analysis
        $profitData = SalesInvoice::selectRaw('
            DATE_FORMAT(sales_invoices.invoice_date, "%Y-%m") as month,
            SUM(sales_invoices.total_amount) as total_sales,
            SUM(sales_invoices.total_amount - (
                SELECT SUM(sales_items.quantity * products.purchase_price)
                FROM sales_items
                JOIN products ON sales_items.product_id = products.id
                WHERE sales_items.sales_invoice_id = sales_invoices.id
            )) as profit
        ')
            ->where('sales_invoices.status', '!=', 'cancelled')
            ->groupBy('month')
            ->orderBy('month', 'desc')
            ->limit(6)
            ->get();

        return view('sistok.dashboard', compact(
            'totalProducts',
            'totalWarehouses',
            'lowStockProducts',
            'totalInventoryValue',
            'recentPOs',
            'recentSales',
            'stockSummary',
            'topProducts',
            'profitData'
        ));
    }
}
