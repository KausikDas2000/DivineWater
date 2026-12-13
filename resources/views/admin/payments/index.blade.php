@extends('layouts.admin')

@section('title', 'Payments')
@section('page-heading', 'Payment Management')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Payment History</h2>
            <p class="mt-1 text-sm text-slate-500">
                Track collections, transactions and customer payments.
            </p>
        </div>

        <a href="{{ route('admin.payments.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-blue-700 to-cyan-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-200 transition hover:-translate-y-0.5">
            <span class="text-lg">+</span>
            Collect Payment
        </a>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm font-medium text-green-700">
            {{ session('success') }}
        </div>
    @endif

    {{-- Statistics --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">Total Collected</p>
                <span class="rounded-xl bg-blue-50 p-3 text-xl text-blue-600">₹</span>
            </div>
            <h3 class="mt-4 text-2xl font-bold text-slate-800">
                ₹{{ number_format((float) $totalCollected, 2) }}
            </h3>
            <p class="mt-1 text-xs text-slate-400">All recorded payments</p>
        </div>

        <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">Today's Collection</p>
                <span class="rounded-xl bg-green-50 p-3 text-xl text-green-600">↗</span>
            </div>
            <h3 class="mt-4 text-2xl font-bold text-green-600">
                ₹{{ number_format((float) $todayCollected, 2) }}
            </h3>
            <p class="mt-1 text-xs text-slate-400">Collected today</p>
        </div>

        <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">Total Transactions</p>
                <span class="rounded-xl bg-purple-50 p-3 text-xl text-purple-600">▤</span>
            </div>
            <h3 class="mt-4 text-2xl font-bold text-slate-800">
                {{ number_format($totalTransactions) }}
            </h3>
            <p class="mt-1 text-xs text-slate-400">Payment records</p>
        </div>

        <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">Today's Transactions</p>
                <span class="rounded-xl bg-orange-50 p-3 text-xl text-orange-600">◷</span>
            </div>
            <h3 class="mt-4 text-2xl font-bold text-slate-800">
                {{ number_format($todayTransactions) }}
            </h3>
            <p class="mt-1 text-xs text-slate-400">Payments received today</p>
        </div>

    </div>

    {{-- Payment History Table --}}
    <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">

        <div class="border-b border-slate-100 p-5">
            <h3 class="text-lg font-bold text-slate-800">All Transactions</h3>
            <p class="mt-1 text-sm text-slate-500">
                Search and manage recorded payment history.
            </p>
        </div>

        {{-- Filters --}}
        <form method="GET" action="{{ route('admin.payments.index') }}"
              class="flex flex-col gap-3 border-b border-slate-100 p-5 sm:flex-row">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search receipt, invoice, customer..."
                class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-cyan-500 focus:ring-2 focus:ring-cyan-100 sm:flex-1"
            >

            <select
                name="method"
                class="rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-cyan-500">

                <option value="">All Payment Methods</option>
                <option value="cash" @selected(request('method') === 'cash')>Cash</option>
                <option value="upi" @selected(request('method') === 'upi')>UPI</option>
                <option value="bank_transfer" @selected(request('method') === 'bank_transfer')>Bank Transfer</option>
                <option value="card" @selected(request('method') === 'card')>Card</option>
                <option value="other" @selected(request('method') === 'other')>Other</option>
            </select>

            <button type="submit"
                    class="rounded-xl bg-slate-800 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-700">
                Search
            </button>

            <a href="{{ route('admin.payments.index') }}"
               class="rounded-xl border border-slate-200 px-5 py-3 text-center text-sm font-semibold text-slate-600 hover:bg-slate-50">
                Reset
            </a>
        </form>

        {{-- Responsive Table --}}
        <div class="overflow-x-auto">

            <table class="w-full min-w-[900px] text-left">

                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Receipt</th>
                        <th class="px-6 py-4 font-semibold">Customer</th>
                        <th class="px-6 py-4 font-semibold">Invoice</th>
                        <th class="px-6 py-4 font-semibold">Method</th>
                        <th class="px-6 py-4 font-semibold">Amount</th>
                        <th class="px-6 py-4 font-semibold">Date</th>
                        <th class="px-6 py-4 text-right font-semibold">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($payments as $payment)

                        <tr class="transition hover:bg-slate-50">

                            <td class="px-6 py-4">
                                <span class="font-semibold text-blue-700">
                                    {{ $payment->receipt_number }}
                                </span>
                            </td>

                            <td class="px-6 py-4">
                                <p class="font-semibold text-slate-800">
                                    {{ $payment->sale?->customer_name ?? 'Walk-in Customer' }}
                                </p>
                                <p class="mt-1 text-xs text-slate-400">
                                    {{ $payment->sale?->customer_mobile ?? '—' }}
                                </p>
                            </td>

                            <td class="px-6 py-4">
                                <span class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-700">
                                    {{ $payment->sale?->invoice_number ?? '—' }}
                                </span>
                            </td>

                            <td class="px-6 py-4">
                                @php
                                    $methodColors = [
                                        'cash' => 'bg-green-50 text-green-700',
                                        'upi' => 'bg-purple-50 text-purple-700',
                                        'bank_transfer' => 'bg-blue-50 text-blue-700',
                                        'card' => 'bg-orange-50 text-orange-700',
                                        'other' => 'bg-slate-100 text-slate-700',
                                    ];
                                @endphp

                                <span class="rounded-full px-3 py-1.5 text-xs font-semibold {{ $methodColors[$payment->payment_method] ?? 'bg-slate-100 text-slate-700' }}">
                                    {{ ucwords(str_replace('_', ' ', $payment->payment_method)) }}
                                </span>
                            </td>

                            <td class="px-6 py-4">
                                <span class="font-bold text-green-700">
                                    ₹{{ number_format((float) $payment->amount, 2) }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-sm text-slate-600">
                                {{ $payment->payment_date?->format('d M Y') ?? '—' }}
                                <p class="mt-1 text-xs text-slate-400">
                                    {{ $payment->payment_date?->format('h:i A') }}
                                </p>
                            </td>

                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('admin.payments.show', $payment) }}"
                                   class="inline-flex rounded-lg bg-blue-50 px-4 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-100">
                                    View Receipt →
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center">
                                <div class="text-4xl">💳</div>
                                <h3 class="mt-4 font-bold text-slate-700">
                                    No payments found
                                </h3>
                                <p class="mt-2 text-sm text-slate-400">
                                    Payment transactions will appear here.
                                </p>

                                <a href="{{ route('admin.payments.create') }}"
                                   class="mt-5 inline-block rounded-xl bg-blue-700 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-800">
                                    Collect Your First Payment
                                </a>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if($payments->hasPages())
            <div class="border-t border-slate-100 p-5">
                {{ $payments->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
