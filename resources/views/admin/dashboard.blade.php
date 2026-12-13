@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-heading', 'Dashboard Overview')

@section('content')

<div class="space-y-8">

    {{-- Welcome Banner --}}
    <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-blue-950 via-blue-800 to-cyan-600 p-7 md:p-9 text-white shadow-xl">

        <div class="relative z-10 max-w-2xl">

            <span class="inline-block rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-semibold uppercase tracking-wider">
                Management Dashboard
            </span>

            <h1 class="mt-6 text-3xl font-black md:text-4xl">
                Welcome to Divine Water
            </h1>

            <p class="mt-3 text-sm leading-7 text-blue-100 md:text-base">
                Manage daily water jar sales, customers, payments, inventory
                and business performance from one place.
            </p>

            <div class="mt-6 flex flex-wrap gap-3">

                <a href="{{ route('admin.sales.create') }}"
                   class="rounded-xl bg-white px-6 py-3 text-sm font-bold text-blue-900 transition hover:bg-cyan-100">
                    + Create New Sale
                </a>

                <a href="{{ route('admin.reports') }}"
                   class="rounded-xl border border-white/30 bg-white/10 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/20">
                    View Reports →
                </a>

            </div>

        </div>

        <div class="absolute -right-16 -top-20 h-72 w-72 rounded-full bg-white/10 blur-3xl"></div>
        <div class="absolute -bottom-24 right-32 h-64 w-64 rounded-full bg-cyan-300/20 blur-3xl"></div>

    </div>


    {{-- Financial Statistics --}}
    <div>

        <div class="mb-5 flex items-center justify-between">
            <div>
                <h2 class="text-xl font-extrabold text-slate-900">
                    Financial Overview
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Your business financial performance.
                </p>
            </div>

            <span class="rounded-lg bg-slate-100 px-3 py-2 text-xs font-semibold text-slate-500">
                {{ now()->format('d M Y') }}
            </span>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

            {{-- Today's Sales --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">

                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">
                            Today's Sales
                        </p>

                        <h3 class="mt-3 text-2xl font-black text-slate-900">
                            ₹{{ number_format((float) $todaySales, 2) }}
                        </h3>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-100 text-xl font-bold text-blue-600">
                        ₹
                    </div>
                </div>

                <p class="mt-5 text-xs text-slate-400">
                    {{ now()->format('d M Y') }} completed sales
                </p>

            </div>


            {{-- Total Revenue --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">

                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">
                            Total Revenue
                        </p>

                        <h3 class="mt-3 text-2xl font-black text-slate-900">
                            ₹{{ number_format((float) $totalRevenue, 2) }}
                        </h3>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-100 text-xl text-emerald-600">
                        ↗
                    </div>
                </div>

                <p class="mt-5 text-xs text-slate-400">
                    {{ $totalSales }} completed sales
                </p>

            </div>


            {{-- Total Collection --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">

                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">
                            Total Collected
                        </p>

                        <h3 class="mt-3 text-2xl font-black text-slate-900">
                            ₹{{ number_format((float) $totalCollected, 2) }}
                        </h3>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-cyan-100 text-xl text-cyan-600">
                        ✓
                    </div>
                </div>

                <p class="mt-5 text-xs text-slate-400">
                    Today's collection: ₹{{ number_format((float) $todayPayments, 2) }}
                </p>

            </div>


            {{-- Outstanding --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">

                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">
                            Outstanding Balance
                        </p>

                        <h3 class="mt-3 text-2xl font-black text-orange-600">
                            ₹{{ number_format((float) $totalOutstanding, 2) }}
                        </h3>
                    </div>

                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-orange-100 text-xl text-orange-600">
                        ◷
                    </div>
                </div>

                <p class="mt-5 text-xs text-slate-400">
                    Unpaid customer balances
                </p>

            </div>

        </div>

    </div>


    {{-- Business Statistics --}}
    <div>

        <div class="mb-5">
            <h2 class="text-xl font-extrabold text-slate-900">
                Business Statistics
            </h2>

            <p class="mt-1 text-sm text-slate-500">
                Overview of your daily operations.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

            {{-- Customers --}}
            <a href="{{ route('admin.customers.index') }}"
               class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">

                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">
                            Total Customers
                        </p>

                        <h3 class="mt-3 text-3xl font-black text-slate-900">
                            {{ number_format($totalCustomers) }}
                        </h3>
                    </div>

                    <span class="text-3xl">♙</span>
                </div>

                <p class="mt-5 text-xs font-semibold text-cyan-600">
                    Manage Customers →
                </p>

            </a>


            {{-- Products --}}
            <a href="{{ route('admin.products.index') }}"
               class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">

                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">
                            Total Products
                        </p>

                        <h3 class="mt-3 text-3xl font-black text-slate-900">
                            {{ number_format($totalProducts) }}
                        </h3>
                    </div>

                    <span class="text-3xl">💧</span>
                </div>

                <p class="mt-5 text-xs font-semibold text-cyan-600">
                    Manage Products →
                </p>

            </a>


            {{-- Pending Orders --}}
            <a href="{{ route('admin.orders.index') }}"
               class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">

                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">
                            Active Orders
                        </p>

                        <h3 class="mt-3 text-3xl font-black text-slate-900">
                            {{ number_format($pendingOrders) }}
                        </h3>
                    </div>

                    <span class="text-3xl">📦</span>
                </div>

                <p class="mt-5 text-xs font-semibold text-cyan-600">
                    View Orders →
                </p>

            </a>


            {{-- Low Stock --}}
            <a href="{{ route('admin.inventory.index') }}"
               class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">

                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-slate-500">
                            Low Stock Items
                        </p>

                        <h3 class="mt-3 text-3xl font-black {{ $lowStockCount > 0 ? 'text-rose-600' : 'text-emerald-600' }}">
                            {{ number_format($lowStockCount) }}
                        </h3>
                    </div>

                    <span class="text-3xl">⚠️</span>
                </div>

                <p class="mt-5 text-xs font-semibold text-cyan-600">
                    Check Inventory →
                </p>

            </a>

        </div>

    </div>


    {{-- Recent Sales and Quick Actions --}}
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">


        {{-- Recent Sales --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm xl:col-span-2">

            <div class="flex items-center justify-between border-b border-slate-100 p-6">

                <div>
                    <h3 class="text-lg font-extrabold text-slate-900">
                        Recent Sales
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Your latest completed transactions.
                    </p>
                </div>

                <a href="{{ route('admin.sales.index') }}"
                   class="text-sm font-bold text-cyan-600 hover:text-cyan-700">
                    View All →
                </a>

            </div>


            <div class="overflow-x-auto">

                <table class="w-full text-left text-sm">

                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">

                        <tr>
                            <th class="px-6 py-4">Invoice</th>
                            <th class="px-6 py-4">Customer</th>
                            <th class="px-6 py-4">Amount</th>
                            <th class="px-6 py-4">Payment Status</th>
                            <th class="px-6 py-4">Action</th>
                        </tr>

                    </thead>


                    <tbody class="divide-y divide-slate-100">

                        @forelse($recentSales as $sale)

                            @php
                                $paid = (float) ($sale->payments_sum_amount ?? 0);

                                $due = max(
                                    0,
                                    round((float) $sale->total_amount - $paid, 2)
                                );

                                if ($paid <= 0) {
                                    $paymentStatus = 'Unpaid';
                                    $badge = 'bg-rose-100 text-rose-700';
                                } elseif ($due <= 0) {
                                    $paymentStatus = 'Paid';
                                    $badge = 'bg-emerald-100 text-emerald-700';
                                } else {
                                    $paymentStatus = 'Partially Paid';
                                    $badge = 'bg-amber-100 text-amber-700';
                                }
                            @endphp

                            <tr class="transition hover:bg-slate-50">

                                <td class="px-6 py-4 font-bold text-cyan-700">
                                    {{ $sale->invoice_number }}
                                </td>

                                <td class="px-6 py-4">

                                    <p class="font-semibold text-slate-800">
                                        {{ $sale->customer_name }}
                                    </p>

                                    <p class="mt-1 text-xs text-slate-400">
                                        {{ $sale->customer_mobile }}
                                    </p>

                                </td>

                                <td class="px-6 py-4 font-bold text-slate-800">
                                    ₹{{ number_format((float) $sale->total_amount, 2) }}
                                </td>

                                <td class="px-6 py-4">

                                    <span class="rounded-full px-3 py-1 text-xs font-bold {{ $badge }}">
                                        {{ $paymentStatus }}
                                    </span>

                                </td>

                                <td class="px-6 py-4">

                                    <a href="{{ route('admin.sales.show', $sale) }}"
                                       class="font-bold text-cyan-600 hover:text-cyan-800">
                                        View →
                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="px-6 py-14 text-center">

                                    <div class="text-4xl">🧾</div>

                                    <p class="mt-3 font-semibold text-slate-600">
                                        No sales recorded yet
                                    </p>

                                    <p class="mt-1 text-xs text-slate-400">
                                        Your latest completed sales will appear here.
                                    </p>

                                    <a href="{{ route('admin.sales.create') }}"
                                       class="mt-4 inline-block rounded-lg bg-cyan-600 px-4 py-2 text-xs font-bold text-white hover:bg-cyan-700">
                                        Create First Sale
                                    </a>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>


        {{-- Quick Actions --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

            <h3 class="text-lg font-extrabold text-slate-900">
                Quick Actions
            </h3>

            <p class="mt-1 text-sm text-slate-500">
                Manage your daily operations.
            </p>


            <div class="mt-6 space-y-3">


                <a href="{{ route('admin.sales.create') }}"
                   class="flex items-center gap-4 rounded-xl border border-slate-100 p-4 transition hover:border-blue-200 hover:bg-blue-50">

                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-100 text-xl text-blue-600">
                        ＋
                    </span>

                    <div>
                        <p class="font-bold text-slate-800">New Sale</p>
                        <p class="text-xs text-slate-500">Record a jar sale</p>
                    </div>

                </a>


                <a href="{{ route('admin.customers.create') }}"
                   class="flex items-center gap-4 rounded-xl border border-slate-100 p-4 transition hover:border-cyan-200 hover:bg-cyan-50">

                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-cyan-100 text-xl text-cyan-600">
                        ♙
                    </span>

                    <div>
                        <p class="font-bold text-slate-800">Add Customer</p>
                        <p class="text-xs text-slate-500">Register a new customer</p>
                    </div>

                </a>


                <a href="{{ route('admin.payments.create') }}"
                   class="flex items-center gap-4 rounded-xl border border-slate-100 p-4 transition hover:border-emerald-200 hover:bg-emerald-50">

                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-emerald-100 text-xl text-emerald-600">
                        ₹
                    </span>

                    <div>
                        <p class="font-bold text-slate-800">Record Payment</p>
                        <p class="text-xs text-slate-500">Cash or UPI collection</p>
                    </div>

                </a>


                <a href="{{ route('admin.inventory.index') }}"
                   class="flex items-center gap-4 rounded-xl border border-slate-100 p-4 transition hover:border-orange-200 hover:bg-orange-50">

                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-orange-100 text-xl text-orange-600">
                        📦
                    </span>

                    <div>
                        <p class="font-bold text-slate-800">Manage Inventory</p>
                        <p class="text-xs text-slate-500">Check stock and movements</p>
                    </div>

                </a>


                <a href="{{ route('admin.reports') }}"
                   class="flex items-center gap-4 rounded-xl border border-slate-100 p-4 transition hover:border-purple-200 hover:bg-purple-50">

                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-purple-100 text-xl text-purple-600">
                        ▥
                    </span>

                    <div>
                        <p class="font-bold text-slate-800">Business Reports</p>
                        <p class="text-xs text-slate-500">Analyze performance</p>
                    </div>

                </a>

            </div>

        </div>

    </div>


    {{-- Expenses Overview --}}
    <div class="rounded-2xl border border-rose-100 bg-gradient-to-r from-rose-50 to-orange-50 p-6">

        <div class="flex flex-col justify-between gap-4 md:flex-row md:items-center">

            <div>
                <h3 class="text-lg font-extrabold text-slate-900">
                    Business Expenses
                </h3>

                <p class="mt-1 text-sm text-slate-600">
                    Track rent, electricity, maintenance, supplies and other expenses.
                </p>

                <p class="mt-3 text-xs font-medium text-rose-600">
                    Expense tracking will be activated when the Expenses module is built.
                </p>
            </div>

            <div>
                <p class="text-xs font-medium text-slate-500">
                    Recorded Expenses
                </p>

                <p class="mt-1 text-3xl font-black text-rose-700">
                    ₹{{ number_format((float) $totalExpenses, 2) }}
                </p>
            </div>

        </div>

    </div>


    {{-- Business Information --}}
    <div class="rounded-2xl border border-cyan-100 bg-gradient-to-r from-cyan-50 to-blue-50 p-6">

        <div class="flex flex-col justify-between gap-5 md:flex-row md:items-center">

            <div>
                <h3 class="text-lg font-extrabold text-slate-900">
                    Divine Water Business Overview
                </h3>

                <p class="mt-1 text-sm text-slate-600">
                    20-litre drinking water jar filling and collection service.
                </p>
            </div>


            <div class="flex flex-wrap gap-8">

                <div>
                    <p class="text-xs font-medium text-slate-500">
                        Jar Capacity
                    </p>

                    <p class="mt-1 text-xl font-black text-blue-900">
                        20 Litres
                    </p>
                </div>


                <div>
                    <p class="text-xs font-medium text-slate-500">
                        Plant Capacity
                    </p>

                    <p class="mt-1 text-xl font-black text-blue-900">
                        500 L/H
                    </p>
                </div>

            </div>

        </div>

    </div>

</div>

@endsection
