@extends('layouts.admin')

@section('title', 'Sale Invoice')
@section('page-heading', 'Sale Details')

@section('content')

<div class="mb-8 flex flex-wrap items-center justify-between gap-4">
    <div>
        <a href="{{ route('admin.sales.index') }}"
           class="text-sm font-semibold text-blue-600 hover:text-cyan-600">
            ← Back to Sales
        </a>

        <h1 class="mt-4 text-3xl font-black text-slate-900">
            Sale Invoice
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            View transaction and customer details.
        </p>
    </div>

    <button onclick="window.print()"
            class="rounded-xl bg-gradient-to-r from-blue-700 to-cyan-600 px-5 py-3 text-sm font-bold text-white shadow-lg hover:shadow-xl">
        Print Invoice
    </button>
</div>


@if(session('success'))
    <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-semibold text-emerald-700">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm font-semibold text-rose-700">
        {{ session('error') }}
    </div>
@endif


<div id="invoice" class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">

    <!-- Invoice Header -->
    <div class="bg-gradient-to-r from-blue-950 via-blue-800 to-cyan-700 p-8 text-white">

        <div class="flex flex-wrap items-start justify-between gap-6">

            <div>
                <h2 class="text-3xl font-black tracking-wide">
                    DIVINE WATER
                </h2>

                <p class="mt-2 text-sm text-blue-100">
                    Pure Water. Trusted Quality.
                </p>

                <p class="mt-4 max-w-sm text-xs leading-6 text-blue-100">
                    167/14 RAJIB GANDI ROAD,<br>
                    KONNAGAR, HOOGHLY,<br>
                    WEST BENGAL, INDIA - 712235
                </p>

                <p class="mt-2 text-xs text-blue-100">
                    Phone: 7439058139
                </p>
            </div>

            <div class="text-left sm:text-right">
                <span class="rounded-full bg-white/15 px-4 py-2 text-xs font-bold uppercase tracking-widest">
                    Sales Invoice
                </span>

                <h3 class="mt-5 text-2xl font-black">
                    {{ $sale->invoice_number }}
                </h3>

                <p class="mt-2 text-sm text-blue-100">
                    {{ $sale->sale_date->format('d M Y, h:i A') }}
                </p>

                <span class="mt-4 inline-block rounded-full bg-emerald-400/20 px-4 py-2 text-xs font-bold uppercase text-emerald-100">
                    {{ ucfirst($sale->status) }}
                </span>
            </div>

        </div>

    </div>


    <!-- Customer Details -->
    <div class="grid grid-cols-1 gap-8 border-b border-slate-100 p-8 md:grid-cols-2">

        <div>
            <p class="text-xs font-bold uppercase tracking-widest text-slate-400">
                Billed To
            </p>

            <h3 class="mt-3 text-xl font-extrabold text-slate-900">
                {{ $sale->customer_name }}
            </h3>

            <p class="mt-2 text-sm text-slate-600">
                {{ $sale->customer_mobile }}
            </p>

            @if($sale->customer_email)
                <p class="mt-1 text-sm text-slate-600">
                    {{ $sale->customer_email }}
                </p>
            @endif

            @if(!$sale->customer_id)
                <span class="mt-3 inline-block rounded-lg bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                    Walk-in Customer
                </span>
            @endif
        </div>

        <div class="md:text-right">
            <p class="text-xs font-bold uppercase tracking-widest text-slate-400">
                Transaction Information
            </p>

            <p class="mt-3 text-sm text-slate-600">
                Invoice Number:
                <strong class="text-slate-900">{{ $sale->invoice_number }}</strong>
            </p>

            <p class="mt-2 text-sm text-slate-600">
                Sale Date:
                <strong class="text-slate-900">
                    {{ $sale->sale_date->format('d M Y') }}
                </strong>
            </p>

            <p class="mt-2 text-sm text-slate-600">
                Items:
                <strong class="text-slate-900">
                    {{ $sale->items->sum('quantity') }}
                </strong>
            </p>
        </div>

    </div>


    <!-- Items Table -->
    <div class="p-8">

        <h3 class="mb-5 text-lg font-extrabold text-slate-900">
            Purchased Products
        </h3>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] text-left">

                <thead>
                    <tr class="border-b border-slate-200 text-xs font-bold uppercase tracking-wider text-slate-400">
                        <th class="pb-4">Product</th>
                        <th class="pb-4 text-center">Quantity</th>
                        <th class="pb-4 text-right">Unit Price</th>
                        <th class="pb-4 text-right">Total</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @foreach($sale->items as $item)
                        <tr>
                            <td class="py-5">
                                <p class="font-bold text-slate-900">
                                    {{ $item->product_name }}
                                </p>

                                @if($item->product_sku)
                                    <p class="mt-1 text-xs text-slate-400">
                                        SKU: {{ $item->product_sku }}
                                    </p>
                                @endif
                            </td>

                            <td class="py-5 text-center font-semibold text-slate-700">
                                {{ $item->quantity }}
                            </td>

                            <td class="py-5 text-right text-slate-600">
                                ₹{{ number_format((float) $item->unit_price, 2) }}
                            </td>

                            <td class="py-5 text-right font-bold text-slate-900">
                                ₹{{ number_format((float) $item->line_total, 2) }}
                            </td>
                        </tr>
                    @endforeach

                </tbody>

            </table>
        </div>

    </div>


    <!-- Totals -->
    <div class="border-t border-slate-100 bg-slate-50 p-8">

        <div class="ml-auto max-w-sm space-y-4">

            <div class="flex justify-between text-sm">
                <span class="text-slate-500">Subtotal</span>
                <span class="font-bold text-slate-800">
                    ₹{{ number_format((float) $sale->subtotal, 2) }}
                </span>
            </div>

            <div class="flex justify-between text-sm">
                <span class="text-slate-500">Discount</span>
                <span class="font-bold text-rose-600">
                    - ₹{{ number_format((float) $sale->discount, 2) }}
                </span>
            </div>

            <div class="border-t border-slate-200 pt-4">
                <div class="flex items-center justify-between">
                    <span class="text-base font-extrabold text-slate-900">
                        Grand Total
                    </span>

                    <span class="text-3xl font-black text-blue-700">
                        ₹{{ number_format((float) $sale->total_amount, 2) }}
                    </span>
                </div>
            </div>

        </div>

    </div>


    <!-- Notes -->
    @if($sale->notes)
        <div class="border-t border-slate-100 p-8">
            <h3 class="text-sm font-bold text-slate-800">Notes</h3>

            <p class="mt-2 text-sm leading-6 text-slate-600">
                {{ $sale->notes }}
            </p>
        </div>
    @endif


    <!-- Footer -->
    <div class="border-t border-slate-100 p-8 text-center">
        <h3 class="text-lg font-black text-slate-900">
            Thank You for Choosing Divine Water!
        </h3>

        <p class="mt-2 text-sm text-slate-500">
            We appreciate your trust and support.
        </p>

        <p class="mt-4 text-xs font-semibold uppercase tracking-widest text-blue-600">
            Pure Water. Trusted Quality.
        </p>
    </div>

</div>


<style>
@media print {

    body {
        background: white !important;
    }

    aside,
    nav,
    header,
    button,
    a,
    .sidebar,
    #sidebar {
        display: none !important;
    }

    main {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
    }

    #invoice {
        border: none !important;
        box-shadow: none !important;
        border-radius: 0 !important;
    }

    @page {
        size: A4;
        margin: 12mm;
    }
}
</style>

@endsection
