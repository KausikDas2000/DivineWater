@extends('layouts.admin')

@section('title', 'Orders')
@section('page-heading', 'Order Management')

@section('content')

<div class="space-y-8">

    {{-- Page Header --}}
    <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-cyan-600">
                Business Management
            </p>
            <h1 class="mt-2 text-3xl font-black tracking-tight text-slate-900">
                Orders
            </h1>
            <p class="mt-2 text-sm text-slate-500">
                Manage customer orders, pickup schedules and order progress.
            </p>
        </div>

        <a href="{{ route('admin.orders.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-blue-500/20 transition hover:-translate-y-0.5 hover:shadow-xl">
            <span class="text-lg">＋</span>
            Create New Order
        </a>
    </div>

    {{-- Statistics --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

        <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-semibold text-slate-500">Total Orders</p>
                <span class="rounded-xl bg-blue-50 p-3 text-xl text-blue-600">▤</span>
            </div>
            <h2 class="mt-4 text-3xl font-black text-slate-900">
                {{ number_format($totalOrders) }}
            </h2>
            <p class="mt-1 text-xs text-slate-400">All recorded orders</p>
        </div>

        <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-semibold text-slate-500">Pending Orders</p>
                <span class="rounded-xl bg-amber-50 p-3 text-xl text-amber-600">◷</span>
            </div>
            <h2 class="mt-4 text-3xl font-black text-amber-600">
                {{ number_format($pendingOrders) }}
            </h2>
            <p class="mt-1 text-xs text-slate-400">Awaiting confirmation</p>
        </div>

        <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-semibold text-slate-500">Completed Orders</p>
                <span class="rounded-xl bg-emerald-50 p-3 text-xl text-emerald-600">✓</span>
            </div>
            <h2 class="mt-4 text-3xl font-black text-emerald-600">
                {{ number_format($completedOrders) }}
            </h2>
            <p class="mt-1 text-xs text-slate-400">Successfully completed</p>
        </div>

        <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-semibold text-slate-500">Cancelled Orders</p>
                <span class="rounded-xl bg-rose-50 p-3 text-xl text-rose-600">×</span>
            </div>
            <h2 class="mt-4 text-3xl font-black text-rose-600">
                {{ number_format($cancelledOrders) }}
            </h2>
            <p class="mt-1 text-xs text-slate-400">Cancelled records</p>
        </div>

    </div>

    {{-- Orders Table --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-100 p-6">
            <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">

                <div>
                    <h2 class="text-lg font-black text-slate-900">
                        All Orders
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        View and manage every customer order.
                    </p>
                </div>

                <form action="{{ route('admin.orders.index') }}" method="GET"
                      class="flex flex-col gap-3 sm:flex-row">

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search order, customer or mobile..."
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-cyan-500 focus:ring-4 focus:ring-cyan-500/10 sm:w-64"
                    >

                    <select
                        name="status"
                        class="rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-cyan-500"
                    >
                        <option value="">All Statuses</option>
                        <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                        <option value="confirmed" @selected(request('status') === 'confirmed')>Confirmed</option>
                        <option value="ready" @selected(request('status') === 'ready')>Ready for Pickup</option>
                        <option value="completed" @selected(request('status') === 'completed')>Completed</option>
                        <option value="cancelled" @selected(request('status') === 'cancelled')>Cancelled</option>
                    </select>

                    <button type="submit"
                            class="rounded-xl bg-slate-900 px-5 py-3 text-sm font-bold text-white transition hover:bg-slate-700">
                        Filter
                    </button>

                    @if(request()->hasAny(['search', 'status']))
                        <a href="{{ route('admin.orders.index') }}"
                           class="rounded-xl border border-slate-200 px-5 py-3 text-center text-sm font-semibold text-slate-600 hover:bg-slate-50">
                            Reset
                        </a>
                    @endif

                </form>
            </div>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full min-w-[900px] text-left">

                <thead class="bg-slate-50">
                    <tr class="text-xs font-bold uppercase tracking-wider text-slate-500">
                        <th class="px-6 py-4">Order</th>
                        <th class="px-6 py-4">Customer</th>
                        <th class="px-6 py-4">Products</th>
                        <th class="px-6 py-4">Order Total</th>
                        <th class="px-6 py-4">Pickup Date</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($orders as $order)

                        @php
                            $statusStyles = [
                                'pending' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
                                'confirmed' => 'bg-blue-50 text-blue-700 ring-blue-600/20',
                                'ready' => 'bg-cyan-50 text-cyan-700 ring-cyan-600/20',
                                'completed' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
                                'cancelled' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
                            ];

                            $statusLabels = [
                                'pending' => 'Pending',
                                'confirmed' => 'Confirmed',
                                'ready' => 'Ready for Pickup',
                                'completed' => 'Completed',
                                'cancelled' => 'Cancelled',
                            ];
                        @endphp

                        <tr class="transition hover:bg-slate-50/80">

                            <td class="px-6 py-5">
                                <p class="font-bold text-slate-900">
                                    {{ $order->order_number }}
                                </p>
                                <p class="mt-1 text-xs text-slate-400">
                                    {{ $order->created_at->format('d M Y, h:i A') }}
                                </p>
                            </td>

                            <td class="px-6 py-5">
                                <p class="font-semibold text-slate-800">
                                    {{ $order->customer_name }}
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $order->customer_mobile }}
                                </p>
                            </td>

                            <td class="px-6 py-5">
                                <p class="font-semibold text-slate-800">
                                    {{ $order->items->count() }} Products
                                </p>
                                <p class="mt-1 text-xs text-slate-500">
                                    {{ $order->items->sum('quantity') }} Total Units
                                </p>
                            </td>

                            <td class="px-6 py-5">
                                <p class="font-black text-slate-900">
                                    ₹{{ number_format((float) $order->total_amount, 2) }}
                                </p>
                                @if((float) $order->discount > 0)
                                    <p class="mt-1 text-xs text-emerald-600">
                                        ₹{{ number_format((float) $order->discount, 2) }} discount
                                    </p>
                                @endif
                            </td>

                            <td class="px-6 py-5 text-sm text-slate-600">
                                {{ $order->pickup_date ? $order->pickup_date->format('d M Y') : 'Not scheduled' }}
                            </td>

                            <td class="px-6 py-5">
                                <span class="inline-flex rounded-full px-3 py-1.5 text-xs font-bold ring-1 ring-inset {{ $statusStyles[$order->status] ?? 'bg-slate-100 text-slate-600' }}">
                                    {{ $statusLabels[$order->status] ?? ucfirst($order->status) }}
                                </span>
                            </td>

                            <td class="px-6 py-5 text-right">
                                <a href="{{ route('admin.orders.show', $order) }}"
                                   class="inline-flex items-center rounded-lg border border-slate-200 px-3 py-2 text-xs font-bold text-slate-700 transition hover:border-cyan-300 hover:bg-cyan-50 hover:text-cyan-700">
                                    View Details →
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-6 py-20 text-center">

                                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-3xl">
                                    ▤
                                </div>

                                <h3 class="mt-5 text-lg font-black text-slate-800">
                                    No Orders Found
                                </h3>

                                <p class="mt-2 text-sm text-slate-500">
                                    No orders match your search. Create your first customer order.
                                </p>

                                <a href="{{ route('admin.orders.create') }}"
                                   class="mt-5 inline-flex rounded-xl bg-blue-600 px-5 py-3 text-sm font-bold text-white hover:bg-blue-700">
                                    Create New Order
                                </a>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if($orders->hasPages())
            <div class="border-t border-slate-100 px-6 py-5">
                {{ $orders->links() }}
            </div>
        @endif

    </div>

</div>

@endsection

