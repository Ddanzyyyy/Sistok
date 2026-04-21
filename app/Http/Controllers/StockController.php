<?php

namespace App\Http\Controllers;

use App\Models\StockLocation;
use App\Models\Product;
use App\Models\Warehouse;
use App\Models\StockLog;
use Illuminate\Http\Request;

class StockController extends Controller
{
    public function index()
    {
        $stocks = StockLocation::with('product', 'warehouse')->paginate(20);
        $warehouses = Warehouse::where('is_active', true)->get();
        return view('sistok.stock.index', compact('stocks', 'warehouses'));
    }

    public function transfer()
    {
        $products = Product::where('is_active', true)->get();
        $warehouses = Warehouse::where('is_active', true)->get();
        return view('sistok.stock.transfer', compact('products', 'warehouses'));
    }

    public function doTransfer(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'from_warehouse_id' => 'required|exists:warehouses,id',
            'to_warehouse_id' => 'required|exists:warehouses,id|different:from_warehouse_id',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        $fromStock = StockLocation::where('product_id', $validated['product_id'])
            ->where('warehouse_id', $validated['from_warehouse_id'])
            ->first();

        if (!$fromStock || $fromStock->quantity_available < $validated['quantity']) {
            return back()->with('error', 'Stok tidak cukup untuk transfer');
        }

        $toStock = StockLocation::firstOrCreate([
            'product_id' => $validated['product_id'],
            'warehouse_id' => $validated['to_warehouse_id'],
        ]);

        // Update stocks
        $fromStock->decrement('quantity_available', $validated['quantity']);
        $toStock->increment('quantity_available', $validated['quantity']);

        // Log transfers
        StockLog::create([
            'product_id' => $validated['product_id'],
            'warehouse_id' => $validated['from_warehouse_id'],
            'type' => 'transfer',
            'quantity' => -$validated['quantity'],
            'quantity_before' => $fromStock->quantity_available + $validated['quantity'],
            'quantity_after' => $fromStock->quantity_available,
            'reference_type' => 'transfer',
            'notes' => 'Transfer ke ' . $toStock->warehouse->name . ' - ' . ($validated['notes'] ?? ''),
        ]);

        StockLog::create([
            'product_id' => $validated['product_id'],
            'warehouse_id' => $validated['to_warehouse_id'],
            'type' => 'transfer',
            'quantity' => $validated['quantity'],
            'quantity_before' => $toStock->quantity_available - $validated['quantity'],
            'quantity_after' => $toStock->quantity_available,
            'reference_type' => 'transfer',
            'notes' => 'Transfer dari ' . $fromStock->warehouse->name . ' - ' . ($validated['notes'] ?? ''),
        ]);

        return redirect()->route('stock.index')->with('success', 'Transfer stok berhasil dilakukan');
    }

    public function logs(Product $product, Warehouse $warehouse)
    {
        $logs = StockLog::where('product_id', $product->id)
            ->where('warehouse_id', $warehouse->id)
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        return view('sistok.stock.logs', compact('logs', 'product', 'warehouse'));
    }
}
