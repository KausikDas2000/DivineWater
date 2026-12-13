@extends('layouts.admin')

@section('title', 'Products')
@section('page-heading', 'Product Management')

@section('content')

<div class="space-y-8">

    <!-- Page Heading -->
    <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
        <div>
            <div class="mb-2 flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-cyan-600">
                <span class="h-2 w-2 rounded-full bg-cyan-500"></span>
                Business Management
            </div>

            <h1 class="text-3xl font-black tracking-tight text-slate-900">
                Products
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Manage your water products, pricing and availability.
            </p>
        </div>

        <a href="{{ route('admin.products.create') }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-blue-200 transition hover:-translate-y-0.5 hover:shadow-xl">
            <span class="text-xl">+</span>
            Add New Product
        </a>
    </div>

    <!-- Statistics -->
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-slate-500">Total Products</p>
                    <h2 class="mt-3 text-3xl font-black text-slate-900">{{ $totalProducts }}</h2>
                    <p class="mt-2 text-xs text-slate-400">Products registered</p>
                </div>

                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-50 text-2xl text-blue-600">
                    ◉
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-slate-500">Active Products</p>
                    <h2 class="mt-3 text-3xl font-black text-emerald-600">{{ $activeProducts }}</h2>
                    <p class="mt-2 text-xs text-slate-400">Currently available</p>
                </div>

                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-50 text-2xl text-emerald-600">
                    ✓
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-slate-500">Inactive Products</p>
                    <h2 class="mt-3 text-3xl font-black text-amber-600">{{ $inactiveProducts }}</h2>
                    <p class="mt-2 text-xs text-slate-400">Currently unavailable</p>
                </div>

                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-amber-50 text-2xl text-amber-600">
                    ◷
                </div>
            </div>
        </div>

    </div>

    <!-- Products Table -->
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-100 p-6">
            <div class="flex flex-col justify-between gap-5 lg:flex-row lg:items-center">

                <div>
                    <h2 class="text-lg font-extrabold text-slate-900">Product Directory</h2>
                    <p class="mt-1 text-sm text-slate-500">View and manage all your products.</p>
                </div>

                <form action="{{ route('admin.products.index') }}" method="GET"
                    class="flex flex-col gap-3 sm:flex-row">

                    <input type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search name or SKU..."
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-cyan-400 focus:bg-white focus:ring-4 focus:ring-cyan-50 sm:w-64">

                    <select name="status"
                        class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none focus:border-cyan-400">

                        <option value="">All Status</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>

                    </select>

                    <button type="submit"
                        class="rounded-xl bg-slate-900 px-5 py-3 text-sm font-bold text-white transition hover:bg-slate-700">
                        Search
                    </button>

                    @if(request()->filled('search') || request()->filled('status'))
                        <a href="{{ route('admin.products.index') }}"
                            class="rounded-xl border border-slate-200 px-4 py-3 text-center text-sm font-bold text-slate-600 hover:bg-slate-50">
                            Reset
                        </a>
                    @endif

                </form>

            </div>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full min-w-[850px] text-left">

                <thead class="bg-slate-50">
                    <tr class="text-xs font-bold uppercase tracking-wider text-slate-500">
                        <th class="px-6 py-4">Product</th>
                        <th class="px-6 py-4">SKU</th>
                        <th class="px-6 py-4">Capacity</th>
                        <th class="px-6 py-4">Selling Price</th>
                        <th class="px-6 py-4">Purchase Price</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($products as $product)

                        <tr class="transition hover:bg-slate-50/80">

                            <td class="px-6 py-5">
                                <div class="flex items-center gap-3">

                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-cyan-50 to-blue-100 text-xl text-blue-600">
                                        💧
                                    </div>

                                    <div>
                                        <p class="font-bold text-slate-900">{{ $product->name }}</p>
                                        <p class="mt-1 text-xs text-slate-400">
                                            Added {{ $product->created_at->format('d M Y') }}
                                        </p>
                                    </div>

                                </div>
                            </td>

                            <td class="px-6 py-5 text-sm font-medium text-slate-600">
                                {{ $product->sku ?: '—' }}
                            </td>

                            <td class="px-6 py-5 text-sm font-semibold text-slate-700">
                                {{ $product->capacity_litres }} Litres
                            </td>

                            <td class="px-6 py-5">
                                <span class="font-extrabold text-slate-900">
                                    ₹{{ number_format((float) $product->selling_price, 2) }}
                                </span>
                            </td>

                            <td class="px-6 py-5 text-sm font-semibold text-slate-600">
                                {{ $product->purchase_price !== null ? '₹'.number_format((float) $product->purchase_price, 2) : '—' }}
                            </td>

                            <td class="px-6 py-5">

                                @if($product->is_active)
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                        Active
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1.5 text-xs font-bold text-amber-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                        Inactive
                                    </span>
                                @endif

                            </td>

                            <td class="px-6 py-5">

                                <div class="flex items-center justify-end gap-2">

                                    <a href="{{ route('admin.products.edit', $product) }}"
                                        class="rounded-lg border border-blue-100 bg-blue-50 px-3 py-2 text-xs font-bold text-blue-700 transition hover:bg-blue-100">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.products.status', $product) }}"
                                        method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                            class="rounded-lg border border-amber-100 bg-amber-50 px-3 py-2 text-xs font-bold text-amber-700 transition hover:bg-amber-100">
                                            {{ $product->is_active ? 'Disable' : 'Enable' }}
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.products.destroy', $product) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this product?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="rounded-lg border border-red-100 bg-red-50 px-3 py-2 text-xs font-bold text-red-600 transition hover:bg-red-100">
                                            Delete
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center">

                                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-3xl">
                                    💧
                                </div>

                                <h3 class="mt-4 text-lg font-bold text-slate-800">
                                    No products found
                                </h3>

                                <p class="mt-2 text-sm text-slate-500">
                                    Start by adding your first water product.
                                </p>

                                <a href="{{ route('admin.products.create') }}"
                                    class="mt-5 inline-flex rounded-xl bg-blue-600 px-5 py-3 text-sm font-bold text-white hover:bg-blue-700">
                                    Add First Product
                                </a>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if($products->hasPages())
            <div class="border-t border-slate-100 px-6 py-5">
                {{ $products->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
