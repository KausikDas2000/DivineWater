<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
    
        $inventories = Inventory::with('product')
            ->when($request->search, function ($query, $search) {
                $query->whereHas('product', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('sku', 'like', "%{$search}%");
                });
            })
            ->when($request->status === 'low', function ($query) {
                $query->whereColumn(
                    'quantity_on_hand',
                    '<=',
                    'low_stock_threshold'
                );
            })
            ->when($request->status === 'available', function ($query) {
                $query->whereColumn(
                    'quantity_on_hand',
                    '>',
                    'low_stock_threshold'
                );
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalProducts = Inventory::count();

        $totalStock = Inventory::sum('quantity_on_hand');

        $lowStockCount = Inventory::whereColumn(
            'quantity_on_hand',
            '<=',
            'low_stock_threshold'
        )->count();

        $outOfStockCount = Inventory::where(
            'quantity_on_hand',
            0
        )->count();

        $products = Product::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('admin.inventory.index', compact(
            'inventories',
            'totalProducts',
            'totalStock',
            'lowStockCount',
            'outOfStockCount',
            'products'
        ));


        }

    public function stockIn(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1|max:1000000',
            'reference' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:2000',
        ]);

        DB::transaction(function () use ($validated) {
            $inventory = Inventory::firstOrCreate(
                ['product_id' => $validated['product_id']],
                ['quantity_on_hand' => 0, 'low_stock_threshold' => 10]
            );

            $inventory = Inventory::whereKey($inventory->id)
                ->lockForUpdate()
                ->firstOrFail();

            $before = $inventory->quantity_on_hand;
            $after = $before + $validated['quantity'];

            $inventory->update([
                'quantity_on_hand' => $after,
            ]);

            StockMovement::create([
                'product_id' => $validated['product_id'],
                'type' => 'stock_in',
                'quantity' => $validated['quantity'],
                'quantity_before' => $before,
                'quantity_after' => $after,
                'reference' => $validated['reference'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        return back()->with('success', 'Stock added successfully.');
    }

    public function stockOut(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1|max:1000000',
            'reference' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:2000',
        ]);

        $result = DB::transaction(function () use ($validated) {
            $inventory = Inventory::where(
                'product_id',
                $validated['product_id']
            )->lockForUpdate()->first();

            if (!$inventory || $inventory->quantity_on_hand < $validated['quantity']) {
                return false;
            }

            $before = $inventory->quantity_on_hand;
            $after = $before - $validated['quantity'];

            $inventory->update([
                'quantity_on_hand' => $after,
            ]);

            StockMovement::create([
                'product_id' => $validated['product_id'],
                'type' => 'stock_out',
                'quantity' => $validated['quantity'],
                'quantity_before' => $before,
                'quantity_after' => $after,
                'reference' => $validated['reference'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);

            return true;
        });

        if (!$result) {
            return back()->withInput()->withErrors([
                'quantity' => 'Insufficient stock. Please check available quantity.',
            ]);
        }

        return back()->with('success', 'Stock removed successfully.');
    }

    public function adjust(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity_after' => 'required|integer|min:0|max:1000000',
            'notes' => 'required|string|max:2000',
        ]);

        DB::transaction(function () use ($validated) {
            $inventory = Inventory::firstOrCreate(
                ['product_id' => $validated['product_id']],
                ['quantity_on_hand' => 0, 'low_stock_threshold' => 10]
            );

            $inventory = Inventory::whereKey($inventory->id)
                ->lockForUpdate()
                ->firstOrFail();

            $before = $inventory->quantity_on_hand;
            $after = $validated['quantity_after'];

            $inventory->update([
                'quantity_on_hand' => $after,
            ]);

            StockMovement::create([
                'product_id' => $validated['product_id'],
                'type' => 'adjustment',
                'quantity' => abs($after - $before),
                'quantity_before' => $before,
                'quantity_after' => $after,
                'notes' => $validated['notes'],
            ]);
        });

        return back()->with('success', 'Stock adjusted successfully.');
    }

    public function history(Request $request)
    {
        $movements = StockMovement::with('product')
            ->when($request->search, function ($query, $search) {
                $query->whereHas('product', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('sku', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.inventory.history', compact('movements'));
    }

    public function updateThreshold(Request $request, Inventory $inventory)
    {
        $validated = $request->validate([
            'low_stock_threshold' => 'required|integer|min:0|max:1000000',
        ]);

        $inventory->update($validated);

        return back()->with('success', 'Low stock threshold updated.');
    }
}
