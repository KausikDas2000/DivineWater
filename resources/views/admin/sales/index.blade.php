@extends('layouts.admin')

@section('title', 'Sales Management')
@section('page-heading', 'Sales Management')

@section('content')

<!-- Header -->
<div class="mb-8 flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
    <div>
        <span class="rounded-full bg-blue-100 px-4 py-2 text-xs font-bold uppercase tracking-wider text-blue-700">
            Business Operations
        </span>

        <h1 class="mt-5 text-3xl font-black text-slate-900">
            Sales Management
        </h1>

        <p class="mt-2 text-sm text-slate-500">
            Monitor transactions, manage invoices and track your daily sales.
        </p>
    </div>

    <a href="{{ route('admin.sales.create') }}"
       class="inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-blue-700 to-cyan-600 px-6 py-3 text-sm font-bold text-white shadow-lg transition hover:-translate-y-0.5 hover:shadow-xl">
        + Create New Sale
    </a>
</div>


<!-- Statistics -->
<div class="mb-8 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-500">Total Sales</p>
                <h2 class="mt-3 text-3xl font-black text-slate-900">
                    {{ number_format($totalSales) }}
                </h2>
            </div>
            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-100 text-2xl text-blue-600">
                🧾
            </div>
        </div>
        <p class="mt-4 text-xs text-slate-400">Completed transactions</p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-500">Total Revenue</p>
                <h2 class="mt-3 text-3xl font-black text-slate-900">
                    ₹{{ number_format($totalRevenue, 2) }}
                </h2>
            </div>
            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-100 text-2xl text-emerald-600">
                ₹
            </div>
        </div>
        <p class="mt-4 text-xs text-slate-400">Total completed sales value</p>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-slate-500">Today's Revenue</p>
                <h2 class="mt-3 text-3xl font-black text-slate-900">
                    ₹{{ number_format($todaySales, 2) }}
                </h2>
            </div>
            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-cyan-100 text-2xl text-cyan-600">
                📈
            </div>
        </div>
        <p class="mt-4 text-xs text-slate-400">Sales recorded today</p>
    </div>

</div>


<!-- Flash Messages -->
@if(session('success'))
    <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-semibold text-emerald-700">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm font-semibold text-rose-700">
        {{ session('error') }}
    </div>
@endif


<!-- Sales Table -->
<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

    <div class="border-b border-slate-100 p-6">
        <h3 class="text-lg font-extrabold text-slate-900">
            Sales History
        </h3>
        <p class="mt-1 text-sm text-slate-500">
            Search and review your recorded transactions.
        </p>
    </div>

    <!-- Search and Filter -->
    <form method="GET" action="{{ route('admin.sales.index') }}"
          class="flex flex-col gap-3 border-b border-slate-100 bg-slate-50 p-5 sm:flex-row">

        <input type="text"
               name="search"
               value="{{ request('search') }}"
               placeholder="Search invoice, customer or mobile..."
               class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

        <select name="status"
                class="rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-blue-500">
            <option value="">All Status</option>
            <option value="completed" @selected(request('status') === 'completed')>Completed</option>
            <option value="cancelled" @selected(request('status') === 'cancelled')>Cancelled</option>
        </select>

        <button type="submit"
                class="rounded-xl bg-blue-700 px-6 py-3 text-sm font-bold text-white transition hover:bg-blue-800">
            Search
        </button>

        <a href="{{ route('admin.sales.index') }}"
           class="rounded-xl border border-slate-200 bg-white px-6 py-3 text-center text-sm font-bold text-slate-600 transition hover:bg-slate-100">
            Reset
        </a>

    </form>


    <!-- Table -->
    <div class="overflow-x-auto">

        <table class="w-full text-left text-sm">

            <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                <tr>
                    <th class="px-6 py-4">Invoice</th>
                    <th class="px-6 py-4">Customer</th>
                    <th class="px-6 py-4">Products</th>
                    <th class="px-6 py-4">Amount</th>
                    <th class="px-6 py-4">Date</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-right">Action</th>
                </tr>
            </thead>

            <tbody class="divide-y divide-slate-100">

                @forelse($sales as $sale)

                    <tr class="transition hover:bg-blue-50/40">

                        <td class="px-6 py-5">
                            <span class="font-bold text-blue-700">
                                {{ $sale->invoice_number }}
                            </span>
                        </td>

                        <td class="px-6 py-5">
                            <p class="font-semibold text-slate-800">
                                {{ $sale->customer_name }}
                            </p>
                            <p class="mt-1 text-xs text-slate-400">
                                {{ $sale->customer_mobile }}
                            </p>
                        </td>

                        <td class="px-6 py-5">
                            <span class="font-semibold text-slate-700">
                                {{ $sale->items->sum('quantity') }} Units
                            </span>
                        </td>

                        <td class="px-6 py-5 font-bold text-slate-900">
                            ₹{{ number_format((float) $sale->total_amount, 2) }}
                        </td>

                        <td class="px-6 py-5 text-slate-600">
                            {{ $sale->sale_date?->format('d M Y') }}
                        </td>

                        <td class="px-6 py-5">
                            @if($sale->status === 'completed')
                                <span class="rounded-full bg-emerald-100 px-3 py-1.5 text-xs font-bold text-emerald-700">
                                    Completed
                                </span>
                            @else
                                <span class="rounded-full bg-rose-100 px-3 py-1.5 text-xs font-bold text-rose-700">
                                    Cancelled
                                </span>
                            @endif
                        </td>

                        <td class="px-6 py-5 text-right">
                            <a href="{{ route('admin.sales.show', $sale) }}"
                               class="rounded-lg bg-blue-50 px-4 py-2 text-xs font-bold text-blue-700 transition hover:bg-blue-100">
                                View →
                            </a>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="px-6 py-16 text-center">
                            <div class="text-5xl">🧾</div>
                            <h3 class="mt-4 text-lg font-bold text-slate-700">
                                No sales recorded yet
                            </h3>
                            <p class="mt-2 text-sm text-slate-400">
                                Your completed sales will appear here.
                            </p>
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    <!-- Pagination -->
    @if($sales->hasPages())
        <div class="border-t border-slate-100 p-5">
            {{ $sales->links() }}
        </div>
    @endif

</div>

@endsection
