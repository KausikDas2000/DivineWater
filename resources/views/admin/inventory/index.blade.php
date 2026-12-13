@extends('layouts.admin')

@section('title', 'Inventory Management')
@section('page-heading', 'Inventory Management')

@section('content')

<div class="space-y-8">

    {{-- Page Header --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-black tracking-tight text-slate-900 sm:text-3xl">
                Inventory Management
            </h1>
            <p class="mt-2 text-sm text-slate-500">
                Monitor stock levels and manage your Divine Water products.
            </p>
        </div>

        <a href="{{ route('admin.inventory.history') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-bold text-slate-700 shadow-sm transition hover:bg-slate-50">
            <span>↗</span>
            Stock History
        </a>
    </div>


    {{-- Statistics --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-semibold text-slate-500">Tracked Products</p>
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-xl text-blue-600">◈</span>
            </div>
            <h2 class="mt-4 text-3xl font-black text-slate-900">{{ number_format($totalProducts) }}</h2>
            <p class="mt-1 text-xs text-slate-400">Products with inventory records</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-semibold text-slate-500">Total Available Stock</p>
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-cyan-50 text-xl text-cyan-600">▣</span>
            </div>
            <h2 class="mt-4 text-3xl font-black text-slate-900">{{ number_format($totalStock) }}</h2>
            <p class="mt-1 text-xs text-slate-400">Total units currently available</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-semibold text-slate-500">Low Stock</p>
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-xl text-amber-600">⚠</span>
            </div>
            <h2 class="mt-4 text-3xl font-black text-amber-600">{{ number_format($lowStockCount) }}</h2>
            <p class="mt-1 text-xs text-slate-400">Products needing attention</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-semibold text-slate-500">Out of Stock</p>
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-red-50 text-xl text-red-600">!</span>
            </div>
            <h2 class="mt-4 text-3xl font-black text-red-600">{{ number_format($outOfStockCount) }}</h2>
            <p class="mt-1 text-xs text-slate-400">Products with zero stock</p>
        </div>

    </div>


    {{-- Stock Actions --}}
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

        {{-- Stock In --}}
        <div class="overflow-hidden rounded-2xl border border-emerald-100 bg-white shadow-sm">
            <div class="border-b border-emerald-100 bg-emerald-50/70 px-6 py-5">
                <div class="flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-100 text-xl text-emerald-700">＋</span>
                    <div>
                        <h3 class="font-black text-slate-900">Stock In</h3>
                        <p class="text-xs text-slate-500">Add new stock</p>
                    </div>
                </div>
            </div>

            <form action="{{ route('admin.inventory.stock-in') }}" method="POST" class="space-y-4 p-6">
                @csrf

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">Select Product</label>
                    <select name="product_id" required class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10">
                        <option value="">Choose product</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                {{ $product->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">Quantity</label>
                    <input type="number" name="quantity" min="1" max="1000000" value="{{ old('quantity') }}" required placeholder="Enter quantity" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">Reference</label>
                    <input type="text" name="reference" value="{{ old('reference') }}" placeholder="e.g. Purchase / Batch number" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">Notes</label>
                    <textarea name="notes" rows="2" placeholder="Optional notes..." class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10">{{ old('notes') }}</textarea>
                </div>

                <button type="submit" class="w-full rounded-xl bg-emerald-600 px-5 py-3 text-sm font-black text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-700">
                    + Add Stock
                </button>
            </form>
        </div>


        {{-- Stock Out --}}
        <div class="overflow-hidden rounded-2xl border border-amber-100 bg-white shadow-sm">
            <div class="border-b border-amber-100 bg-amber-50/70 px-6 py-5">
                <div class="flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-100 text-xl text-amber-700">−</span>
                    <div>
                        <h3 class="font-black text-slate-900">Stock Out</h3>
                        <p class="text-xs text-slate-500">Remove available stock</p>
                    </div>
                </div>
            </div>

            <form action="{{ route('admin.inventory.stock-out') }}" method="POST" class="space-y-4 p-6">
                @csrf

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">Select Product</label>
                    <select name="product_id" required class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-amber-500 focus:ring-4 focus:ring-amber-500/10">
                        <option value="">Choose product</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}">{{ $product->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">Quantity</label>
                    <input type="number" name="quantity" min="1" max="1000000" required placeholder="Enter quantity" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-amber-500 focus:ring-4 focus:ring-amber-500/10">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">Reference</label>
                    <input type="text" name="reference" placeholder="e.g. Damaged / Manual removal" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-amber-500 focus:ring-4 focus:ring-amber-500/10">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">Notes</label>
                    <textarea name="notes" rows="2" placeholder="Reason for stock removal..." class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-amber-500 focus:ring-4 focus:ring-amber-500/10"></textarea>
                </div>

                <button type="submit" class="w-full rounded-xl bg-amber-600 px-5 py-3 text-sm font-black text-white shadow-lg shadow-amber-600/20 transition hover:bg-amber-700">
                    − Remove Stock
                </button>
            </form>
        </div>


        {{-- Stock Adjustment --}}
        <div class="overflow-hidden rounded-2xl border border-blue-100 bg-white shadow-sm">
            <div class="border-b border-blue-100 bg-blue-50/70 px-6 py-5">
                <div class="flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-100 text-xl text-blue-700">⚙</span>
                    <div>
                        <h3 class="font-black text-slate-900">Stock Adjustment</h3>
                        <p class="text-xs text-slate-500">Correct actual stock quantity</p>
                    </div>
                </div>
            </div>

            <form action="{{ route('admin.inventory.adjust') }}" method="POST" class="space-y-4 p-6">
                @csrf

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">Select Product</label>
                    <select name="product_id" required class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                        <option value="">Choose product</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}">{{ $product->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">Actual Quantity</label>
                    <input type="number" name="quantity_after" min="0" max="1000000" required placeholder="Enter actual stock" class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">Reason for Adjustment</label>
                    <textarea name="notes" rows="3" required placeholder="Explain why stock is being adjusted..." class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"></textarea>
                </div>

                <div class="rounded-xl bg-blue-50 p-3 text-xs leading-5 text-blue-700">
                    Adjustment replaces the current quantity with the actual physical stock count.
                </div>

                <button type="submit" class="w-full rounded-xl bg-blue-600 px-5 py-3 text-sm font-black text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700">
                    Update Stock
                </button>
            </form>
        </div>

    </div>


    {{-- Inventory Table --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="flex flex-col justify-between gap-4 border-b border-slate-100 p-6 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-lg font-black text-slate-900">Current Inventory</h2>
                <p class="mt-1 text-sm text-slate-500">Review stock levels for each product.</p>
            </div>

            <form action="{{ route('admin.inventory.index') }}" method="GET" class="flex flex-col gap-2 sm:flex-row">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search product or SKU..." class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm outline-none focus:border-cyan-500">

                <select name="status" class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm outline-none focus:border-cyan-500">
                    <option value="">All Stock</option>
                    <option value="low" {{ request('status') === 'low' ? 'selected' : '' }}>Low Stock</option>
                    <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>Available</option>
                </select>

                <button class="rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-bold text-white transition hover:bg-slate-700">
                    Filter
                </button>
            </form>
        </div>


        @if($inventories->count())

            <div class="overflow-x-auto">
                <table class="w-full min-w-[850px] text-left">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-6 py-4 font-bold">Product</th>
                            <th class="px-6 py-4 font-bold">SKU</th>
                            <th class="px-6 py-4 font-bold">Capacity</th>
                            <th class="px-6 py-4 font-bold">Available Stock</th>
                            <th class="px-6 py-4 font-bold">Low Stock Limit</th>
                            <th class="px-6 py-4 font-bold">Status</th>
                            <th class="px-6 py-4 text-right font-bold">Action</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @foreach($inventories as $inventory)

                            <tr class="transition hover:bg-slate-50/70">

                                <td class="px-6 py-5">
                                    <p class="font-bold text-slate-900">
                                        {{ $inventory->product->name }}
                                    </p>
                                    <p class="mt-1 text-xs text-slate-400">
                                        Product #{{ $inventory->product_id }}
                                    </p>
                                </td>

                                <td class="px-6 py-5 text-sm text-slate-500">
                                    {{ $inventory->product->sku ?: '—' }}
                                </td>

                                <td class="px-6 py-5 text-sm text-slate-600">
                                    {{ $inventory->product->capacity_litres }} L
                                </td>

                                <td class="px-6 py-5">
                                    <span class="text-lg font-black text-slate-900">
                                        {{ number_format($inventory->quantity_on_hand) }}
                                    </span>
                                    <span class="text-xs text-slate-400">units</span>
                                </td>

                                <td class="px-6 py-5 text-sm font-semibold text-slate-600">
                                    {{ number_format($inventory->low_stock_threshold) }}
                                </td>

                                <td class="px-6 py-5">
                                    @if($inventory->quantity_on_hand == 0)
                                        <span class="rounded-full bg-red-50 px-3 py-1.5 text-xs font-bold text-red-700">
                                            Out of Stock
                                        </span>
                                    @elseif($inventory->quantity_on_hand <= $inventory->low_stock_threshold)
                                        <span class="rounded-full bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-700">
                                            Low Stock
                                        </span>
                                    @else
                                        <span class="rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">
                                            In Stock
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-5 text-right">
                                    <details class="relative inline-block text-left">
                                        <summary class="cursor-pointer list-none rounded-lg border border-slate-200 px-3 py-2 text-sm font-bold text-slate-600 transition hover:bg-slate-100">
                                            Manage ▾
                                        </summary>

                                        <div class="absolute right-0 z-20 mt-2 w-72 rounded-xl border border-slate-200 bg-white p-4 text-left shadow-xl">

                                            <form action="{{ route('admin.inventory.threshold', $inventory) }}" method="POST" class="space-y-3">
                                                @csrf
                                                @method('PATCH')

                                                <label class="block text-xs font-bold uppercase tracking-wide text-slate-500">
                                                    Low Stock Threshold
                                                </label>

                                                <input type="number" name="low_stock_threshold" min="0" max="1000000" value="{{ $inventory->low_stock_threshold }}" required class="w-full rounded-lg border border-slate-200 px-3 py-2 text-sm outline-none focus:border-cyan-500">

                                                <button class="w-full rounded-lg bg-slate-900 px-3 py-2 text-xs font-bold text-white hover:bg-slate-700">
                                                    Save Threshold
                                                </button>
                                            </form>

                                        </div>
                                    </details>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-100 p-5">
                {{ $inventories->links() }}
            </div>

        @else

            <div class="px-6 py-16 text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-cyan-50 text-3xl text-cyan-600">
                    ◈
                </div>

                <h3 class="mt-5 text-lg font-black text-slate-900">
                    No Inventory Records Found
                </h3>

                <p class="mx-auto mt-2 max-w-md text-sm text-slate-500">
                    Add stock using the Stock In form above. Your product's inventory record will be created automatically.
                </p>
            </div>

        @endif

    </div>

</div>

@endsection
