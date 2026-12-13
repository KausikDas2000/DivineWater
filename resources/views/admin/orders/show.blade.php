@extends('layouts.admin')

@section('title', 'Order Details')
@section('page-heading', 'Order Details')

@section('content')

<div class="mx-auto max-w-7xl space-y-8">

    {{-- Header --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-cyan-600">
                Order Management
            </p>

            <h1 class="mt-2 text-3xl font-black text-slate-900">
                Order Details
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                View customer information, products and order summary.
            </p>
        </div>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.orders.index') }}"
               class="rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-bold text-slate-700 shadow-sm hover:bg-slate-50">
                ← Back to Orders
            </a>

            @if(!in_array($order->status, ['completed', 'cancelled']))
                <a href="{{ route('admin.orders.edit', $order) }}"
                   class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-bold text-white shadow-sm hover:bg-blue-700">
                    Edit Order
                </a>
            @endif
        </div>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-semibold text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm font-semibold text-rose-700">
            {{ session('error') }}
        </div>
    @endif

    {{-- Order Overview --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Order Number</p>
            <h3 class="mt-3 text-xl font-black text-slate-900">
                {{ $order->order_number }}
            </h3>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Order Date</p>
            <h3 class="mt-3 text-xl font-black text-slate-900">
                {{ $order->created_at->format('d M Y') }}
            </h3>
            <p class="mt-1 text-xs text-slate-400">
                {{ $order->created_at->format('h:i A') }}
            </p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Total Amount</p>
            <h3 class="mt-3 text-2xl font-black text-blue-700">
                ₹{{ number_format((float) $order->total_amount, 2) }}
            </h3>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <p class="text-sm font-medium text-slate-500">Order Status</p>

            @php
                $statusStyles = [
                    'pending' => 'bg-amber-100 text-amber-700',
                    'confirmed' => 'bg-blue-100 text-blue-700',
                    'ready' => 'bg-violet-100 text-violet-700',
                    'completed' => 'bg-emerald-100 text-emerald-700',
                    'cancelled' => 'bg-rose-100 text-rose-700',
                ];
            @endphp

            <span class="mt-3 inline-flex rounded-full px-4 py-2 text-sm font-bold {{ $statusStyles[$order->status] ?? 'bg-slate-100 text-slate-700' }}">
                {{ ucfirst($order->status) }}
            </span>
        </div>

    </div>

    <div class="grid grid-cols-1 gap-8 xl:grid-cols-3">

        {{-- Main Content --}}
        <div class="space-y-8 xl:col-span-2">

            {{-- Customer Information --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                <div class="border-b border-slate-100 px-6 py-5">
                    <h2 class="text-lg font-black text-slate-900">
                        Customer Information
                    </h2>
                </div>

                <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-2">

                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                            Customer Name
                        </p>
                        <p class="mt-2 font-bold text-slate-900">
                            {{ $order->customer_name }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                            Mobile Number
                        </p>
                        <p class="mt-2 font-bold text-slate-900">
                            {{ $order->customer_mobile }}
                        </p>
                    </div>

                    <div class="sm:col-span-2">
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                            Email Address
                        </p>
                        <p class="mt-2 font-bold text-slate-900">
                            {{ $order->customer_email ?: 'Not provided' }}
                        </p>
                    </div>

                </div>
            </div>

            {{-- Products --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                <div class="border-b border-slate-100 px-6 py-5">
                    <h2 class="text-lg font-black text-slate-900">
                        Ordered Products
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Products and quantities included in this order.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">

                        <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-6 py-4">Product</th>
                                <th class="px-6 py-4">Unit Price</th>
                                <th class="px-6 py-4">Quantity</th>
                                <th class="px-6 py-4 text-right">Total</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">

                            @forelse($order->items as $item)
                                <tr>
                                    <td class="px-6 py-5">
                                        <p class="font-bold text-slate-900">
                                            {{ $item->product_name }}
                                        </p>

                                        @if($item->product_sku)
                                            <p class="mt-1 text-xs text-slate-400">
                                                SKU: {{ $item->product_sku }}
                                            </p>
                                        @endif
                                    </td>

                                    <td class="px-6 py-5 text-slate-600">
                                        ₹{{ number_format((float) $item->unit_price, 2) }}
                                    </td>

                                    <td class="px-6 py-5 font-semibold text-slate-700">
                                        {{ $item->quantity }}
                                    </td>

                                    <td class="px-6 py-5 text-right font-black text-slate-900">
                                        ₹{{ number_format((float) $item->line_total, 2) }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-10 text-center text-slate-500">
                                        No products found for this order.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Order Notes --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-black text-slate-900">
                    Order Notes
                </h2>

                <p class="mt-3 whitespace-pre-line text-sm leading-7 text-slate-600">
                    {{ $order->notes ?: 'No additional notes provided.' }}
                </p>
            </div>

        </div>

        {{-- Sidebar --}}
        <div class="space-y-6">

            {{-- Amount Summary --}}
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                <div class="bg-gradient-to-r from-slate-900 to-blue-950 px-6 py-5 text-white">
                    <h2 class="text-lg font-black">
                        Payment Summary
                    </h2>
                    <p class="mt-1 text-sm text-blue-200">
                        Order amount breakdown
                    </p>
                </div>

                <div class="space-y-5 p-6">

                    <div class="flex justify-between text-sm">
                        <span class="text-slate-500">Subtotal</span>
                        <span class="font-bold text-slate-900">
                            ₹{{ number_format((float) $order->subtotal, 2) }}
                        </span>
                    </div>

                    <div class="flex justify-between text-sm">
                        <span class="text-slate-500">Discount</span>
                        <span class="font-bold text-emerald-600">
                            − ₹{{ number_format((float) $order->discount, 2) }}
                        </span>
                    </div>

                    <div class="border-t border-dashed border-slate-200 pt-5">
                        <div class="flex justify-between">
                            <span class="font-black text-slate-900">
                                Grand Total
                            </span>
                            <span class="text-xl font-black text-blue-700">
                                ₹{{ number_format((float) $order->total_amount, 2) }}
                            </span>
                        </div>
                    </div>

                    <div class="rounded-xl bg-amber-50 p-4 text-xs leading-5 text-amber-800">
                        Payment has not been recorded through this order.
                        Use the Payments module when it is available.
                    </div>

                </div>
            </div>

            {{-- Pickup Information --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

                <h2 class="text-lg font-black text-slate-900">
                    Pickup Information
                </h2>

                <p class="mt-4 text-xs font-bold uppercase tracking-wider text-slate-400">
                    Expected Pickup Date
                </p>

                <p class="mt-2 font-bold text-slate-900">
                    {{ $order->pickup_date ? $order->pickup_date->format('d M Y') : 'Not scheduled' }}
                </p>

            </div>

            {{-- Update Status --}}
            @if(!in_array($order->status, ['completed', 'cancelled']))

                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

                    <h2 class="text-lg font-black text-slate-900">
                        Update Order Status
                    </h2>

                    <form action="{{ route('admin.orders.status', $order) }}"
                          method="POST"
                          class="mt-5 space-y-4">

                        @csrf
                        @method('PATCH')

                        <select name="status" required
                                class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-cyan-500">

                            @foreach(['pending', 'confirmed', 'ready', 'completed', 'cancelled'] as $status)
                                <option value="{{ $status }}"
                                    @selected($order->status === $status)>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach

                        </select>

                        <button type="submit"
                                class="w-full rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 px-5 py-3 text-sm font-black text-white shadow-lg shadow-blue-500/20 transition hover:shadow-xl">
                            Update Status →
                        </button>

                    </form>

                </div>

            @endif

        </div>

    </div>

</div>

@endsection
