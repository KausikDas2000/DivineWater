@extends('layouts.admin')

@section('title', 'Add Product')
@section('page-heading', 'Add New Product')

@section('content')

<div class="mx-auto max-w-4xl space-y-7">

    <!-- Header -->
    <div>
        <a href="{{ route('admin.products.index') }}"
            class="text-sm font-bold text-blue-600 hover:text-blue-800">
            ← Back to Products
        </a>

        <h1 class="mt-4 text-3xl font-black tracking-tight text-slate-900">
            Add New Product
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            Add a product and configure its pricing and availability.
        </p>
    </div>

    <!-- Form -->
    <form action="{{ route('admin.products.store') }}" method="POST"
        class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        @csrf

        <div class="border-b border-slate-100 bg-gradient-to-r from-blue-50 to-cyan-50 p-6">
            <div class="flex items-center gap-4">

                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white text-3xl shadow-sm">
                    💧
                </div>

                <div>
                    <h2 class="text-lg font-extrabold text-slate-900">Product Information</h2>
                    <p class="mt-1 text-sm text-slate-500">Enter the basic product details below.</p>
                </div>

            </div>
        </div>

        <div class="space-y-6 p-6 md:p-8">

            <div>
                <label class="mb-2 block text-sm font-bold text-slate-700">
                    Product Name <span class="text-red-500">*</span>
                </label>

                <input type="text"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    placeholder="Example: 20 Litre Water Jar"
                    class="w-full rounded-xl border border-slate-200 px-4 py-3.5 text-sm outline-none transition focus:border-cyan-400 focus:ring-4 focus:ring-cyan-50">

                @error('name')
                    <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-6 sm:grid-cols-2">

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">SKU / Product Code</label>

                    <input type="text"
                        name="sku"
                        value="{{ old('sku') }}"
                        placeholder="Example: DW-20L"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3.5 text-sm outline-none focus:border-cyan-400 focus:ring-4 focus:ring-cyan-50">

                    @error('sku')
                        <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">
                        Capacity (Litres) <span class="text-red-500">*</span>
                    </label>

                    <input type="number"
                        name="capacity_litres"
                        value="{{ old('capacity_litres', 20) }}"
                        min="1"
                        required
                        class="w-full rounded-xl border border-slate-200 px-4 py-3.5 text-sm outline-none focus:border-cyan-400 focus:ring-4 focus:ring-cyan-50">

                    @error('capacity_litres')
                        <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <div class="rounded-2xl border border-slate-100 bg-slate-50 p-5">

                <h3 class="mb-5 text-sm font-extrabold text-slate-800">
                    Product Pricing
                </h3>

                <div class="grid gap-6 sm:grid-cols-2">

                    <div>
                        <label class="mb-2 block text-sm font-bold text-slate-700">
                            Selling Price (₹) <span class="text-red-500">*</span>
                        </label>

                        <input type="number"
                            name="selling_price"
                            value="{{ old('selling_price') }}"
                            step="0.01"
                            min="0"
                            required
                            placeholder="12.00"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-sm outline-none focus:border-cyan-400 focus:ring-4 focus:ring-cyan-50">

                        @error('selling_price')
                            <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-bold text-slate-700">
                            Purchase Price (₹)
                        </label>

                        <input type="number"
                            name="purchase_price"
                            value="{{ old('purchase_price') }}"
                            step="0.01"
                            min="0"
                            placeholder="Optional"
                            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-sm outline-none focus:border-cyan-400 focus:ring-4 focus:ring-cyan-50">

                        @error('purchase_price')
                            <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

            </div>

            <div>
                <label class="mb-2 block text-sm font-bold text-slate-700">
                    Product Description
                </label>

                <textarea name="description"
                    rows="4"
                    placeholder="Enter product details..."
                    class="w-full rounded-xl border border-slate-200 px-4 py-3.5 text-sm outline-none focus:border-cyan-400 focus:ring-4 focus:ring-cyan-50">{{ old('description') }}</textarea>

                @error('description')
                    <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>
                @enderror
            </div>

        </div>

        <div class="flex flex-col-reverse justify-end gap-3 border-t border-slate-100 bg-slate-50 px-6 py-5 sm:flex-row md:px-8">

            <a href="{{ route('admin.products.index') }}"
                class="rounded-xl border border-slate-200 bg-white px-6 py-3 text-center text-sm font-bold text-slate-600 transition hover:bg-slate-100">
                Cancel
            </a>

            <button type="submit"
                class="rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 px-7 py-3 text-sm font-bold text-white shadow-lg shadow-blue-100 transition hover:-translate-y-0.5 hover:shadow-xl">
                Save Product →
            </button>

        </div>

    </form>

</div>

@endsection
