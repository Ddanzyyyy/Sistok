<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Warehouse;
use App\Models\StockLocation;
use App\Models\SalesInvoice;
use App\Models\PurchaseOrder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function stockReport()
    {
        $stocks = StockLocation::with('product', 'warehouse')
            ->where('quantity_available', '>', 0)
            ->orWhere('quantity_damaged', '>', 0)
            ->orWhere('quantity_expired', '>', 0)
            ->paginate(20);

        $summary = StockLocation::select(
            DB::raw('COUNT(DISTINCT product_id) as total_products'),
            DB::raw('SUM(quantity_available) as total_available'),
            DB::raw('SUM(quantity_damaged) as total_damaged'),
            DB::raw('SUM(quantity_expired) as total_expired')
        )->first();

        return view('sistok.reports.stock', compact('stocks', 'summary'));
    }

    public function salesReport(Request $request)
    {
        $query = SalesInvoice::query()->with('customer');

        if ($request->filled('start_date')) {
            $query->whereDate('invoice_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('invoice_date', '<=', $request->end_date);
        }

        if ($request->filled('customer_id')) {
            $query->where('customer_id', $request->customer_id);
        }

        $invoices = $query->orderBy('invoice_date', 'desc')->paginate(20);

        $summary = SalesInvoice::selectRaw('
            COUNT(*) as total_invoices,
            SUM(total_amount) as total_sales,
            SUM(paid_amount) as total_received,
            SUM(total_amount - paid_amount) as total_outstanding
        ')->first();

        return view('sistok.reports.sales', compact('invoices', 'summary'));
    }

    public function profitAnalysis(Request $request)
    {
        $profitData = SalesInvoice::selectRaw('
            DATE(sales_invoices.invoice_date) as date,
            SUM(sales_invoices.total_amount) as total_revenue,
            SUM(
                SELECT SUM(sales_items.quantity * products.purchase_price)
                FROM sales_items
                JOIN products ON sales_items.product_id = products.id
                WHERE sales_items.sales_invoice_id = sales_invoices.id
            ) as total_cost,
            SUM(sales_invoices.total_amount) - SUM(
                SELECT SUM(sales_items.quantity * products.purchase_price)
                FROM sales_items
                JOIN products ON sales_items.product_id = products.id
                WHERE sales_items.sales_invoice_id = sales_invoices.id
            ) as profit
        ')
            ->where('sales_invoices.status', '!=', 'cancelled')
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->paginate(31);

        return view('sistok.reports.profit', compact('profitData'));
    }

    public function topProducts(Request $request)
    {
        $topProducts = SalesInvoice::selectRaw('
            products.id,
            products.name,
            products.sku,
            products.selling_price,
            products.purchase_price,
            SUM(sales_items.quantity) as total_sold,
            SUM(sales_items.line_total) as total_revenue
        ')
            ->join('sales_items', 'sales_invoices.id', '=', 'sales_items.sales_invoice_id')
            ->join('products', 'sales_items.product_id', '=', 'products.id')
            ->where('sales_invoices.status', '!=', 'cancelled')
            ->groupBy('products.id', 'products.name', 'products.sku', 'products.selling_price', 'products.purchase_price')
            ->orderBy('total_sold', 'desc')
            ->paginate(20);

        return view('sistok.reports.top-products', compact('topProducts'));
    }
}
