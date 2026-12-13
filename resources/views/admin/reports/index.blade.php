@extends('layouts.admin')

@section('title', 'Business Reports')
@section('page-heading', 'Business Reports')

@section('content')

@php
    $paymentLabels = [
        'cash' => 'Cash',
        'upi' => 'UPI',
        'bank_transfer' => 'Bank Transfer',
        'card' => 'Card',
        'other' => 'Other',
    ];

    $maxPayment = max((float) $paymentMethods->max('total'), 1);
    $maxProduct = max((float) $topProducts->max('total_quantity'), 1);
@endphp

<div class="space-y-7">

    {{-- Header --}}
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Business Overview</h2>
            <p class="text-sm text-slate-500 mt-1">
                Track sales, revenue, collections and business performance.
            </p>
        </div>

        <button onclick="window.print()"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white hover:bg-slate-700 transition">
            <span>🖨️</span> Print Report
        </button>
    </div>

    {{-- Date Filter --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
        <form method="GET" action="{{ route('admin.reports') }}"
            class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    From Date
                </label>
                <input type="date" name="from"
                    value="{{ $from->format('Y-m-d') }}"
                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-cyan-500 focus:ring-cyan-500">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    To Date
                </label>
                <input type="date" name="to"
                    value="{{ $to->format('Y-m-d') }}"
                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-cyan-500 focus:ring-cyan-500">
            </div>

            <div class="flex gap-2">
                <button type="submit"
                    class="flex-1 rounded-xl bg-cyan-600 px-5 py-3 text-sm font-bold text-white hover:bg-cyan-700 transition">
                    Apply Filter
                </button>

                <a href="{{ route('admin.reports') }}"
                    class="rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition">
                    Reset
                </a>
            </div>
        </form>

        <p class="text-xs text-slate-400 mt-3">
            Showing report from {{ $from->format('d M Y') }}
            to {{ $to->format('d M Y') }}.
        </p>
    </div>

    {{-- Main Statistics --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

        <div class="rounded-2xl bg-gradient-to-br from-blue-950 to-blue-700 p-6 text-white shadow-lg">
            <p class="text-sm text-blue-200 font-medium">Total Revenue</p>
            <h3 class="text-3xl font-bold mt-3">
                ₹{{ number_format((float) $totalRevenue, 2) }}
            </h3>
            <p class="text-xs text-blue-200 mt-3">From completed sales</p>
        </div>

        <div class="rounded-2xl bg-gradient-to-br from-emerald-700 to-green-500 p-6 text-white shadow-lg">
            <p class="text-sm text-green-100 font-medium">Payments Collected</p>
            <h3 class="text-3xl font-bold mt-3">
                ₹{{ number_format((float) $totalCollected, 2) }}
            </h3>
            <p class="text-xs text-green-100 mt-3">
                {{ $totalTransactions }} payment transactions
            </p>
        </div>

        <div class="rounded-2xl bg-gradient-to-br from-orange-600 to-amber-500 p-6 text-white shadow-lg">
            <p class="text-sm text-orange-100 font-medium">Outstanding Balance</p>
            <h3 class="text-3xl font-bold mt-3">
                ₹{{ number_format((float) $totalOutstanding, 2) }}
            </h3>
            <p class="text-xs text-orange-100 mt-3">Unpaid amount on period sales</p>
        </div>

        <div class="rounded-2xl bg-gradient-to-br from-violet-800 to-purple-600 p-6 text-white shadow-lg">
            <p class="text-sm text-purple-100 font-medium">Completed Sales</p>
            <h3 class="text-3xl font-bold mt-3">{{ $totalSales }}</h3>
            <p class="text-xs text-purple-100 mt-3">Total discount: ₹{{ number_format((float) $totalDiscount, 2) }}</p>
        </div>

    </div>

    {{-- Payment Method Breakdown --}}
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">

        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
            <div class="mb-6">
                <h3 class="text-lg font-bold text-slate-800">Payment Breakdown</h3>
                <p class="text-sm text-slate-500 mt-1">Collection by payment method</p>
            </div>

            @forelse($paymentMethods as $method)
                @php
                    $percentage = ((float) $method->total / $maxPayment) * 100;
                @endphp

                <div class="mb-5">
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-sm font-semibold text-slate-700">
                            {{ $paymentLabels[$method->payment_method] ?? ucfirst($method->payment_method) }}
                        </span>
                        <span class="text-sm font-bold text-slate-800">
                            ₹{{ number_format((float) $method->total, 2) }}
                        </span>
                    </div>

                    <div class="h-3 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full rounded-full bg-gradient-to-r from-cyan-500 to-blue-600"
                            style="width: {{ $percentage }}%">
                        </div>
                    </div>

                    <p class="text-xs text-slate-400 mt-1">
                        {{ $method->transactions }} transactions
                    </p>
                </div>
            @empty
                <div class="py-10 text-center text-slate-400">
                    No payment records found for this period.
                </div>
            @endforelse
        </div>

        {{-- Top Products --}}
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
            <div class="mb-6">
                <h3 class="text-lg font-bold text-slate-800">Top Selling Products</h3>
                <p class="text-sm text-slate-500 mt-1">Products ranked by quantity sold</p>
            </div>

            @forelse($topProducts as $index => $product)
                @php
                    $percentage = ((float) $product->total_quantity / $maxProduct) * 100;
                @endphp

                <div class="mb-5">
                    <div class="flex justify-between items-center mb-2 gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            <span class="flex-shrink-0 w-8 h-8 rounded-lg bg-cyan-50 text-cyan-700 flex items-center justify-center text-sm font-bold">
                                {{ $index + 1 }}
                            </span>
                            <span class="text-sm font-semibold text-slate-700 truncate">
                                {{ $product->product_name }}
                            </span>
                        </div>

                        <span class="text-sm font-bold text-slate-800 whitespace-nowrap">
                            {{ number_format((float) $product->total_quantity) }} sold
                        </span>
                    </div>

                    <div class="h-3 rounded-full bg-slate-100 overflow-hidden">
                        <div class="h-full rounded-full bg-gradient-to-r from-violet-500 to-purple-600"
                            style="width: {{ $percentage }}%">
                        </div>
                    </div>

                    <p class="text-xs text-slate-400 mt-1">
                        Revenue: ₹{{ number_format((float) $product->total_revenue, 2) }}
                    </p>
                </div>
            @empty
                <div class="py-10 text-center text-slate-400">
                    No product sales found for this period.
                </div>
            @endforelse
        </div>

    </div>

    {{-- Recent Sales --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">

        <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h3 class="text-lg font-bold text-slate-800">Recent Sales</h3>
                <p class="text-sm text-slate-500 mt-1">Latest completed sales in the selected period</p>
            </div>

            <a href="{{ route('admin.sales.index') }}"
                class="text-sm font-bold text-cyan-600 hover:text-cyan-700">
                View All Sales →
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-4">Invoice</th>
                        <th class="px-6 py-4">Customer</th>
                        <th class="px-6 py-4">Date</th>
                        <th class="px-6 py-4">Total</th>
                        <th class="px-6 py-4">Paid</th>
                        <th class="px-6 py-4">Due</th>
                        <th class="px-6 py-4">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($recentSales as $sale)
                        @php
                            $paid = (float) ($sale->payments_sum_amount ?? 0);
                            $due = max(0, round((float) $sale->total_amount - $paid, 2));
                        @endphp

                        <tr class="hover:bg-slate-50 transition">
                            <td class="px-6 py-4 font-bold text-cyan-700">
                                {{ $sale->invoice_number }}
                            </td>

                            <td class="px-6 py-4">
                                <div class="font-semibold text-slate-800">
                                    {{ $sale->customer_name }}
                                </div>
                                <div class="text-xs text-slate-400">
                                    {{ $sale->customer_mobile }}
                                </div>
                            </td>

                            <td class="px-6 py-4 text-slate-600">
                                {{ $sale->sale_date->format('d M Y') }}
                            </td>

                            <td class="px-6 py-4 font-semibold text-slate-800">
                                ₹{{ number_format((float) $sale->total_amount, 2) }}
                            </td>

                            <td class="px-6 py-4 text-green-600 font-semibold">
                                ₹{{ number_format($paid, 2) }}
                            </td>

                            <td class="px-6 py-4 {{ $due > 0 ? 'text-orange-600' : 'text-green-600' }} font-semibold">
                                ₹{{ number_format($due, 2) }}
                            </td>

                            <td class="px-6 py-4">
                                <a href="{{ route('admin.sales.show', $sale) }}"
                                    class="font-semibold text-cyan-600 hover:text-cyan-800">
                                    View →
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-slate-400">
                                No completed sales found for this period.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

    {{-- Footer Note --}}
    <div class="rounded-2xl bg-cyan-50 border border-cyan-100 p-5">
        <h4 class="font-bold text-cyan-900">Report Information</h4>
        <p class="text-sm text-cyan-800 mt-1">
            Revenue is calculated from completed sales. Collections are calculated
            from payments received during the selected period. Outstanding balance
            represents the unpaid amount on completed sales created during that period.
        </p>
    </div>

</div>

@endsection

@push('styles')
<style>
    @media print {
        body {
            background: white !important;
        }

        aside,
        nav,
        header,
        button,
        form,
        a {
            display: none !important;
        }

        main {
            margin: 0 !important;
            padding: 0 !important;
        }

        .shadow-sm,
        .shadow-lg {
            box-shadow: none !important;
        }

        .rounded-2xl {
            break-inside: avoid;
        }
    }
</style>
@endpush
