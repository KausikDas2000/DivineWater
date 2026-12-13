<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    /**
     * Display all orders.
     */
    public function index(Request $request)
    {
        $query = Order::with('items')
            ->latest();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_mobile', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->paginate(15)->withQueryString();

        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'pending')->count();
        $completedOrders = Order::where('status', 'completed')->count();
        $cancelledOrders = Order::where('status', 'cancelled')->count();

        return view('admin.orders.index', compact(
            'orders',
            'totalOrders',
            'pendingOrders',
            'completedOrders',
            'cancelledOrders'
        ));
    }

    /**
     * Show the order creation form.
     */
    public function create()
    {
        $customers = Customer::all();
        $products = Product::where('is_active', true)->get();

        return view('admin.orders.create', compact(
            'customers',
            'products'
        ));
    }

    /**
     * Store a new order.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => [
                'nullable',
                'integer',
                'exists:customers,id',
            ],

            'customer_name' => ['required', 'string', 'max:255'],
            'customer_mobile' => ['required', 'string', 'max:20'],
            'customer_email' => ['nullable', 'email', 'max:255'],

            'pickup_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],

            'discount' => ['nullable', 'numeric', 'min:0'],

            'products' => ['required', 'array', 'min:1'],
            'products.*.product_id' => [
                'required',
                'integer',
                'distinct',
                'exists:products,id',
            ],
            'products.*.quantity' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        $order = DB::transaction(function () use ($validated) {

            $subtotal = 0;
            $items = [];

            foreach ($validated['products'] as $item) {
                $product = Product::where('is_active', true)
                    ->lockForUpdate()
                    ->findOrFail($item['product_id']);

                $quantity = (int) $item['quantity'];
                $unitPrice = (float) $product->selling_price;
                $lineTotal = $unitPrice * $quantity;

                $subtotal += $lineTotal;

                $items[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_sku' => $product->sku,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'line_total' => $lineTotal,
                ];
            }

            $discount = (float) ($validated['discount'] ?? 0);

            if ($discount > $subtotal) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'discount' => 'Discount cannot exceed the order subtotal.',
                ]);
            }

            $order = Order::create([
                'order_number' => 'DW-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6)),
                'customer_id' => $validated['customer_id'] ?? null,
                'customer_name' => $validated['customer_name'],
                'customer_mobile' => $validated['customer_mobile'],
                'customer_email' => $validated['customer_email'] ?? null,
                'status' => 'pending',
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total_amount' => $subtotal - $discount,
                'pickup_date' => $validated['pickup_date'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);

            $order->items()->createMany($items);

            return $order;
        });

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'Order created successfully.');
    }

    /**
     * Display order details.
     */
    public function show(Order $order)
    {
        $order->load(['items.product', 'customer']);

        return view('admin.orders.show', compact('order'));
    }

    /**
     * Show the order editing form.
     */
    public function edit(Order $order)
    {
        if (in_array($order->status, ['completed', 'cancelled'])) {
            return redirect()
                ->route('admin.orders.show', $order)
                ->with('error', 'Completed or cancelled orders cannot be edited.');
        }

        $order->load('items');

        $customers = Customer::all();
        $products = Product::where('is_active', true)->get();

        return view('admin.orders.edit', compact(
            'order',
            'customers',
            'products'
        ));
    }

    /**
     * Update an existing order.
     */
    public function update(Request $request, Order $order)
    {
        if (in_array($order->status, ['completed', 'cancelled'])) {
            return back()->with('error', 'This order can no longer be edited.');
        }

        $validated = $request->validate([
            'customer_id' => [
                'nullable',
                'integer',
                'exists:customers,id',
            ],

            'customer_name' => ['required', 'string', 'max:255'],
            'customer_mobile' => ['required', 'string', 'max:20'],
            'customer_email' => ['nullable', 'email', 'max:255'],

            'pickup_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:5000'],

            'discount' => ['nullable', 'numeric', 'min:0'],

            'products' => ['required', 'array', 'min:1'],
            'products.*.product_id' => [
                'required',
                'integer',
                'distinct',
                'exists:products,id',
            ],
            'products.*.quantity' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        DB::transaction(function () use ($validated, $order) {

            $subtotal = 0;
            $items = [];

            foreach ($validated['products'] as $item) {
                $product = Product::where('is_active', true)
                    ->lockForUpdate()
                    ->findOrFail($item['product_id']);

                $quantity = (int) $item['quantity'];
                $unitPrice = (float) $product->selling_price;
                $lineTotal = $unitPrice * $quantity;

                $subtotal += $lineTotal;

                $items[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_sku' => $product->sku,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'line_total' => $lineTotal,
                ];
            }

            $discount = (float) ($validated['discount'] ?? 0);

            if ($discount > $subtotal) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'discount' => 'Discount cannot exceed the order subtotal.',
                ]);
            }

            $order->update([
                'customer_id' => $validated['customer_id'] ?? null,
                'customer_name' => $validated['customer_name'],
                'customer_mobile' => $validated['customer_mobile'],
                'customer_email' => $validated['customer_email'] ?? null,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total_amount' => $subtotal - $discount,
                'pickup_date' => $validated['pickup_date'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ]);

            $order->items()->delete();
            $order->items()->createMany($items);
        });

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'Order updated successfully.');
    }

    /**
     * Update order status.
     */
    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => [
                'required',
                Rule::in([
                    'pending',
                    'confirmed',
                    'ready',
                    'completed',
                    'cancelled',
                ]),
            ],
        ]);

        if (in_array($order->status, ['completed', 'cancelled'])) {
            return back()->with('error', 'This order is already finalized.');
        }

        $order->update([
            'status' => $validated['status'],
        ]);

        return back()->with('success', 'Order status updated successfully.');
    }

    /**
     * Delete an order.
     */
    public function destroy(Order $order)
    {
        if ($order->status === 'completed') {
            return back()->with('error', 'Completed orders cannot be deleted.');
        }

        $order->delete();

        return redirect()
            ->route('admin.orders.index')
            ->with('success', 'Order deleted successfully.');
    }
}
