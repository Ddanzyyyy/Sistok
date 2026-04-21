<?php

namespace App\Http\Controllers;

use App\Models\PurchaseOrder;
use App\Models\POItem;
use App\Models\Supplier;
use App\Models\Product;
use App\Models\Warehouse;
use App\Models\StockLocation;
use App\Models\StockLog;
use Illuminate\Http\Request;

class PurchaseOrderController extends Controller
{
    public function index()
    {
        $purchaseOrders = PurchaseOrder::with('supplier', 'warehouse')
            ->orderBy('order_date', 'desc')
            ->paginate(15);
        return view('sistok.purchase-orders.index', compact('purchaseOrders'));
    }

    public function create()
    {
        $suppliers = Supplier::where('is_active', true)->get();
        $products = Product::where('is_active', true)->get();
        $warehouses = Warehouse::where('is_active', true)->get();
        return view('sistok.purchase-orders.create', compact('suppliers', 'products', 'warehouses'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'warehouse_id' => 'required|exists:warehouses,id',
            'order_date' => 'required|date',
            'expected_delivery_date' => 'nullable|date',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'tax_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $poNumber = 'PO-' . date('Ymd') . '-' . str_pad(PurchaseOrder::count() + 1, 4, '0', STR_PAD_LEFT);

        $subtotal = 0;
        foreach ($validated['items'] as $item) {
            $subtotal += $item['quantity'] * $item['unit_price'];
        }

        $po = PurchaseOrder::create([
            'po_number' => $poNumber,
            'supplier_id' => $validated['supplier_id'],
            'warehouse_id' => $validated['warehouse_id'],
            'order_date' => $validated['order_date'],
            'expected_delivery_date' => $validated['expected_delivery_date'],
            'status' => 'pending',
            'subtotal' => $subtotal,
            'tax_amount' => $validated['tax_amount'] ?? 0,
            'total_amount' => $subtotal + ($validated['tax_amount'] ?? 0),
            'notes' => $validated['notes'],
        ]);

        foreach ($validated['items'] as $item) {
            $lineTotal = $item['quantity'] * $item['unit_price'];
            POItem::create([
                'purchase_order_id' => $po->id,
                'product_id' => $item['product_id'],
                'quantity_ordered' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'line_total' => $lineTotal,
            ]);
        }

        return redirect()->route('purchase-orders.show', $po)->with('success', 'PO berhasil dibuat');
    }

    public function show(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load('supplier', 'warehouse', 'items.product');
        return view('sistok.purchase-orders.show', compact('purchaseOrder'));
    }

    public function updateStatus(Request $request, PurchaseOrder $purchaseOrder)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,confirmed,received,partial,cancelled',
        ]);

        $purchaseOrder->update($validated);

        if ($validated['status'] === 'received') {
            $purchaseOrder->update(['delivery_date' => now()]);

            foreach ($purchaseOrder->items as $item) {
                $stock = StockLocation::firstOrCreate([
                    'product_id' => $item->product_id,
                    'warehouse_id' => $purchaseOrder->warehouse_id,
                ]);

                $stock->increment('quantity_available', $item->quantity_ordered);

                StockLog::create([
                    'product_id' => $item->product_id,
                    'warehouse_id' => $purchaseOrder->warehouse_id,
                    'type' => 'in',
                    'quantity' => $item->quantity_ordered,
                    'quantity_before' => $stock->quantity_available - $item->quantity_ordered,
                    'quantity_after' => $stock->quantity_available,
                    'reference_type' => 'purchase_order',
                    'reference_id' => $purchaseOrder->id,
                    'notes' => 'Penerimaan PO ' . $purchaseOrder->po_number,
                ]);
            }
        }

        return back()->with('success', 'Status PO berhasil diperbarui');
    }

    public function destroy(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->delete();
        return redirect()->route('purchase-orders.index')->with('success', 'PO berhasil dihapus');
    }
}
