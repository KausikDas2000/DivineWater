<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Inventory;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SaleController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Sales Listing
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $query = Sale::with('items')->latest('sale_date');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_mobile', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $sales = $query->paginate(15)->withQueryString();

        $totalSales = Sale::where('status', 'completed')->count();

        $totalRevenue = Sale::where('status', 'completed')
            ->sum('total_amount');

        $todaySales = Sale::where('status', 'completed')
            ->whereDate('sale_date', today())
            ->sum('total_amount');

        return view('admin.sales.index', compact(
            'sales',
            'totalSales',
            'totalRevenue',
            'todaySales'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | Create Sale Form
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        $customers = Customer::orderBy('name')->get();

        $products = Product::where('is_active', true)
            ->with('inventory')
            ->orderBy('name')
            ->get();

        return view('admin.sales.create', compact(
            'customers',
            'products'
        ));
    }


    /*
    |--------------------------------------------------------------------------
    | Store New Sale
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $validated = $request->validate([

            'customer_id' => [
                'nullable',
                'exists:customers,id',
            ],

            'customer_name' => [
                'required',
                'string',
                'max:255',
            ],

            'customer_mobile' => [
                'required',
                'string',
                'max:20',
            ],

            'customer_email' => [
                'nullable',
                'email',
                'max:255',
            ],

            'discount' => [
                'nullable',
                'numeric',
                'min:0',
            ],

            'notes' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'items' => [
                'required',
                'array',
                'min:1',
            ],

            'items.*.product_id' => [
                'required',
                'integer',
                'distinct',
                'exists:products,id',
            ],

            'items.*.quantity' => [
                'required',
                'integer',
                'min:1',
            ],

        ]);

        try {

            $sale = DB::transaction(function () use ($validated) {

                $subtotal = 0;
                $saleItems = [];

                /*
                 * Validate products and lock inventory.
                 */

                foreach ($validated['items'] as $item) {

                    $product = Product::whereKey($item['product_id'])
                        ->where('is_active', true)
                        ->first();

                    if (!$product) {
                        throw ValidationException::withMessages([
                            'items' => 'One of the selected products is unavailable.',
                        ]);
                    }

                    $inventory = Inventory::where(
                        'product_id',
                        $product->id
                    )
                        ->lockForUpdate()
                        ->first();

                    if (!$inventory) {
                        throw ValidationException::withMessages([
                            'items' => "Inventory record missing for {$product->name}.",
                        ]);
                    }

                    $quantity = (int) $item['quantity'];

                    if ($inventory->quantity_on_hand < $quantity) {
                        throw ValidationException::withMessages([
                            'items' => "Insufficient stock for {$product->name}. Available stock: {$inventory->quantity_on_hand}.",
                        ]);
                    }

                    // Always calculate using the database selling price.
                    $unitPrice = (float) $product->selling_price;

                    $lineTotal = round(
                        $unitPrice * $quantity,
                        2
                    );

                    $subtotal += $lineTotal;

                    $saleItems[] = [
                        'product' => $product,
                        'inventory' => $inventory,
                        'quantity' => $quantity,
                        'unit_price' => $unitPrice,
                        'line_total' => $lineTotal,
                    ];
                }

                $subtotal = round($subtotal, 2);

                /*
                 * Calculate discount and final amount.
                 */

                $discount = round(
                    (float) ($validated['discount'] ?? 0),
                    2
                );

                if ($discount > $subtotal) {
                    throw ValidationException::withMessages([
                        'discount' => 'Discount cannot exceed the subtotal.',
                    ]);
                }

                $total = round($subtotal - $discount, 2);

                /*
                 * Generate invoice number.
                 */

                $invoiceNumber = 'INV-'
                    . now()->format('Ymd')
                    . '-'
                    . strtoupper(Str::random(6));

                /*
                 * Create Sale.
                 */

                $sale = Sale::create([

                    'invoice_number' => $invoiceNumber,

                    'customer_id' => $validated['customer_id'] ?? null,

                    'customer_name' => $validated['customer_name'],

                    'customer_mobile' => $validated['customer_mobile'],

                    'customer_email' => $validated['customer_email'] ?? null,

                    'subtotal' => $subtotal,

                    'discount' => $discount,

                    'total_amount' => $total,

                    'status' => 'completed',

                    'sale_date' => now(),

                    'notes' => $validated['notes'] ?? null,

                ]);

                /*
                 * Save Sale Items and Deduct Inventory.
                 */

                foreach ($saleItems as $item) {

                    $product = $item['product'];

                    $inventory = $item['inventory'];

                    $quantityBefore = (int) $inventory->quantity_on_hand;

                    $quantityAfter = $quantityBefore - $item['quantity'];

                    // Create sale item.
                    SaleItem::create([

                        'sale_id' => $sale->id,

                        'product_id' => $product->id,

                        'product_name' => $product->name,

                        'product_sku' => $product->sku,

                        'quantity' => $item['quantity'],

                        'unit_price' => $item['unit_price'],

                        'line_total' => $item['line_total'],

                    ]);

                    // Deduct stock.
                    $inventory->update([

                        'quantity_on_hand' => $quantityAfter,

                    ]);

                    // Record stock movement.
                    StockMovement::create([

                        'product_id' => $product->id,

                        'type' => 'stock_out',

                        'quantity' => $item['quantity'],

                        'quantity_before' => $quantityBefore,

                        'quantity_after' => $quantityAfter,

                        'reference' => $invoiceNumber,

                        'notes' => 'Stock deducted for sale ' . $invoiceNumber,

                    ]);
                }

                return $sale;

            }, 3);

            return redirect()
                ->route('admin.sales.show', $sale)
                ->with(
                    'success',
                    'Sale completed successfully! Invoice: ' . $sale->invoice_number
                );

        } catch (ValidationException $e) {

            throw $e;

        } catch (\Throwable $e) {

            report($e);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Unable to process this sale. Please check the details and try again.'
                );
        }
    }


    /*
    |--------------------------------------------------------------------------
    | Sale Details / Invoice
    |--------------------------------------------------------------------------
    */

    public function show(Sale $sale)
    {
        $sale->load([
            'items.product',
            'customer',
        ]);

        return view('admin.sales.show', compact('sale'));
    }


    /*
    |--------------------------------------------------------------------------
    | Edit Sale
    |--------------------------------------------------------------------------
    */

    public function edit(Sale $sale)
    {
        return redirect()
            ->route('admin.sales.show', $sale)
            ->with(
                'info',
                'Sales editing is managed through a controlled workflow.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | Update Sale
    |--------------------------------------------------------------------------
    */

    public function update(Request $request, Sale $sale)
    {
        return back()->with(
            'error',
            'Completed sales cannot be edited directly.'
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Delete Sale
    |--------------------------------------------------------------------------
    */

    public function destroy(Sale $sale)
    {
        return back()->with(
            'error',
            'Sales deletion is disabled to preserve financial records.'
        );
    }
}
