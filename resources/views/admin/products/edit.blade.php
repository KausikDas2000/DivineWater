@extends('layouts.admin')

@section('title', 'Edit Product')
@section('page-heading', 'Edit Product')

@section('content')

<div class="mx-auto max-w-5xl space-y-8">

    {{-- Header --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <div class="flex items-center gap-2 text-sm text-slate-500">
                <a href="{{ route('admin.products.index') }}"
                   class="transition hover:text-cyan-600">
                    Products
                </a>
                <span>/</span>
                <span>Edit Product</span>
            </div>

            <h1 class="mt-2 text-2xl font-black tracking-tight text-slate-900 sm:text-3xl">
                Edit Product
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Update product information and pricing.
            </p>
        </div>

        <a href="{{ route('admin.products.index') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-bold text-slate-600 shadow-sm transition hover:bg-slate-50">
            <span>←</span>
            Back to Products
        </a>
    </div>


    {{-- Product Status --}}
    <div class="flex flex-col justify-between gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center">

        <div>
            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                Current Product Status
            </p>

            <div class="mt-2 flex items-center gap-2">
                <span class="h-2.5 w-2.5 rounded-full {{ $product->is_active ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>

                <span class="text-lg font-black {{ $product->is_active ? 'text-emerald-700' : 'text-slate-600' }}">
                    {{ $product->is_active ? 'Active Product' : 'Inactive Product' }}
                </span>
            </div>
        </div>

        <span class="w-fit rounded-xl px-4 py-2 text-xs font-bold {{ $product->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
            {{ $product->is_active ? 'AVAILABLE' : 'DISABLED' }}
        </span>

    </div>


    {{-- Validation Errors --}}
    @if ($errors->any())
        <div class="rounded-2xl border border-red-200 bg-red-50 p-5">
            <h3 class="font-bold text-red-700">
                Please correct the following errors:
            </h3>

            <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-red-600">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    {{-- Edit Form --}}
    <form action="{{ route('admin.products.update', $product) }}"
          method="POST"
          class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">

        @csrf
        @method('PUT')

        {{-- Form Header --}}
        <div class="border-b border-slate-100 bg-gradient-to-r from-slate-50 to-cyan-50/50 px-6 py-6 sm:px-8">
            <div class="flex items-center gap-3">
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-cyan-100 text-xl text-cyan-700">
                    ◈
                </div>

                <div>
                    <h2 class="text-lg font-black text-slate-900">
                        Product Information
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Modify the details below.
                    </p>
                </div>
            </div>
        </div>


        {{-- Form Fields --}}
        <div class="space-y-7 p-6 sm:p-8">

            {{-- Product Name --}}
            <div>
                <label for="name" class="mb-2 block text-sm font-bold text-slate-700">
                    Product Name <span class="text-red-500">*</span>
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $product->name) }}"
                    placeholder="Example: 20 Litre Water Jar"
                    required
                    class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-cyan-500 focus:bg-white focus:ring-4 focus:ring-cyan-500/10"
                >
            </div>


            {{-- SKU and Capacity --}}
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

                <div>
                    <label for="sku" class="mb-2 block text-sm font-bold text-slate-700">
                        Product SKU
                    </label>

                    <input
                        type="text"
                        id="sku"
                        name="sku"
                        value="{{ old('sku', $product->sku) }}"
                        placeholder="Example: DW-001"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-cyan-500 focus:bg-white focus:ring-4 focus:ring-cyan-500/10"
                    >

                    <p class="mt-2 text-xs text-slate-400">
                        Optional unique product code.
                    </p>
                </div>


                <div>
                    <label for="capacity_litres" class="mb-2 block text-sm font-bold text-slate-700">
                        Capacity (Litres) <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="number"
                        id="capacity_litres"
                        name="capacity_litres"
                        value="{{ old('capacity_litres', $product->capacity_litres) }}"
                        min="1"
                        max="10000"
                        required
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-cyan-500 focus:bg-white focus:ring-4 focus:ring-cyan-500/10"
                    >
                </div>

            </div>


            {{-- Pricing --}}
            <div class="border-t border-slate-100 pt-7">
                <h3 class="mb-5 text-sm font-black uppercase tracking-wider text-slate-400">
                    Pricing Details
                </h3>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

                    <div>
                        <label for="selling_price" class="mb-2 block text-sm font-bold text-slate-700">
                            Selling Price (₹) <span class="text-red-500">*</span>
                        </label>

                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 font-bold text-slate-400">
                                ₹
                            </span>

                            <input
                                type="number"
                                id="selling_price"
                                name="selling_price"
                                value="{{ old('selling_price', $product->selling_price) }}"
                                step="0.01"
                                min="0"
                                required
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-9 pr-4 text-sm outline-none transition focus:border-cyan-500 focus:bg-white focus:ring-4 focus:ring-cyan-500/10"
                            >
                        </div>

                        <p class="mt-2 text-xs text-slate-400">
                            Price charged to customers.
                        </p>
                    </div>


                    <div>
                        <label for="purchase_price" class="mb-2 block text-sm font-bold text-slate-700">
                            Purchase Price (₹)
                        </label>

                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 font-bold text-slate-400">
                                ₹
                            </span>

                            <input
                                type="number"
                                id="purchase_price"
                                name="purchase_price"
                                value="{{ old('purchase_price', $product->purchase_price) }}"
                                step="0.01"
                                min="0"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-9 pr-4 text-sm outline-none transition focus:border-cyan-500 focus:bg-white focus:ring-4 focus:ring-cyan-500/10"
                            >
                        </div>

                        <p class="mt-2 text-xs text-slate-400">
                            Optional product cost.
                        </p>
                    </div>

                </div>
            </div>


            {{-- Description --}}
            <div class="border-t border-slate-100 pt-7">
                <label for="description" class="mb-2 block text-sm font-bold text-slate-700">
                    Product Description
                </label>

                <textarea
                    id="description"
                    name="description"
                    rows="4"
                    maxlength="2000"
                    placeholder="Write a short description about this product..."
                    class="w-full resize-y rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-cyan-500 focus:bg-white focus:ring-4 focus:ring-cyan-500/10"
                >{{ old('description', $product->description) }}</textarea>

                <p class="mt-2 text-xs text-slate-400">
                    Maximum 2000 characters.
                </p>
            </div>

        </div>


        {{-- Footer Actions --}}
        <div class="flex flex-col-reverse justify-between gap-3 border-t border-slate-100 bg-slate-50/70 px-6 py-5 sm:flex-row sm:items-center sm:px-8">

            <a href="{{ route('admin.products.index') }}"
               class="inline-flex justify-center rounded-xl border border-slate-200 bg-white px-6 py-3 text-sm font-bold text-slate-600 transition hover:bg-slate-100">
                Cancel
            </a>

            <button
                type="submit"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-cyan-600 to-blue-600 px-7 py-3 text-sm font-black text-white shadow-lg shadow-cyan-600/20 transition hover:-translate-y-0.5 hover:shadow-xl hover:shadow-cyan-600/30 active:translate-y-0"
            >
                <span>✓</span>
                Update Product
            </button>

        </div>

    </form>

</div>

@endsection
