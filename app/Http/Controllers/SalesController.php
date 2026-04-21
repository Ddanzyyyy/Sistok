<?php

namespace App\Http\Controllers;

use App\Models\SalesInvoice;
use App\Models\SalesItem;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Warehouse;
use App\Models\StockLocation;
use App\Models\StockLog;
use Illuminate\Http\Request;

class SalesController extends Controller
{
    public function index()
    {
        $invoices = SalesInvoice::with('customer', 'warehouse')
            ->orderBy('invoice_date', 'desc')
            ->paginate(15);
        return view('sistok.sales.index', compact('invoices'));
    }

    public function create()
    {
        $customers = Customer::where('is_active', true)->get();
        $products = Product::where('is_active', true)->get();
        $warehouses = Warehouse::where('is_active', true)->get();
        return view('sistok.sales.create', compact('customers', 'products', 'warehouses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'invoice_date' => 'required|date',
            'due_date' => 'nullable|date',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.discount_percent' => 'nullable|numeric|min:0|max:100',
            'tax_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $invoiceNumber = 'INV-' . date('Ymd') . '-' . str_pad(SalesInvoice::count() + 1, 5, '0', STR_PAD_LEFT);

        $subtotal = 0;
        $discountAmount = 0;

        foreach ($validated['items'] as $item) {
            $lineTotal = $item['quantity'] * $item['unit_price'];
            $discount = ($item['discount_percent'] ?? 0) / 100 * $lineTotal;
            $subtotal += $lineTotal;
            $discountAmount += $discount;
        }

        $invoice = SalesInvoice::create([
            'invoice_number' => $invoiceNumber,
            'customer_id' => $validated['customer_id'],
            'warehouse_id' => $validated['warehouse_id'],
            'invoice_date' => $validated['invoice_date'],
            'due_date' => $validated['due_date'],
            'status' => 'issued',
            'payment_status' => 'unpaid',
            'subtotal' => $subtotal,
            'discount_amount' => $discountAmount,
            'tax_amount' => $validated['tax_amount'] ?? 0,
            'total_amount' => $subtotal - $discountAmount + ($validated['tax_amount'] ?? 0),
            'notes' => $validated['notes'],
        ]);

        foreach ($validated['items'] as $item) {
            $lineTotal = $item['quantity'] * $item['unit_price'];
            $discount = ($item['discount_percent'] ?? 0) / 100 * $lineTotal;

            SalesItem::create([
                'sales_invoice_id' => $invoice->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'discount_percent' => $item['discount_percent'] ?? 0,
                'discount_amount' => $discount,
                'line_total' => $lineTotal - $discount,
            ]);

            // Reduce stock
            $stock = StockLocation::where('product_id', $item['product_id'])
                ->where('warehouse_id', $validated['warehouse_id'])
                ->first();

            if ($stock) {
                $stock->decrement('quantity_available', $item['quantity']);

                StockLog::create([
                    'product_id' => $item['product_id'],
                    'warehouse_id' => $validated['warehouse_id'],
                    'type' => 'out',
                    'quantity' => -$item['quantity'],
                    'quantity_before' => $stock->quantity_available + $item['quantity'],
                    'quantity_after' => $stock->quantity_available,
                    'reference_type' => 'sales_invoice',
                    'reference_id' => $invoice->id,
                    'notes' => 'Penjualan invoice ' . $invoiceNumber,
                ]);
            }
        }

        return redirect()->route('sales.show', $invoice)->with('success', 'Invoice berhasil dibuat');
    }

    public function show(SalesInvoice $invoice)
    {
        $invoice->load('customer', 'warehouse', 'items.product');
        return view('sistok.sales.show', compact('invoice'));
    }

    public function edit(SalesInvoice $invoice)
    {
        if ($invoice->status !== 'draft') {
            return back()->with('error', 'Hanya invoice draft yang dapat diedit');
        }
        $invoice->load('items');
        $customers = Customer::where('is_active', true)->get();
        $products = Product::where('is_active', true)->get();
        $warehouses = Warehouse::where('is_active', true)->get();
        return view('sistok.sales.edit', compact('invoice', 'customers', 'products', 'warehouses'));
    }

    public function updatePaymentStatus(Request $request, SalesInvoice $invoice)
    {
        $validated = $request->validate([
            'paid_amount' => 'required|numeric|min:0',
            'payment_status' => 'required|in:unpaid,partial,paid',
        ]);

        $invoice->update($validated);
        return back()->with('success', 'Status pembayaran berhasil diperbarui');
    }

    public function destroy(SalesInvoice $invoice)
    {
        if ($invoice->status !== 'draft') {
            return back()->with('error', 'Hanya invoice draft yang dapat dihapus');
        }
        $invoice->delete();
        return redirect()->route('sales.index')->with('success', 'Invoice berhasil dihapus');
    }
}
