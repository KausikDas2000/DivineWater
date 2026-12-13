@extends('layouts.admin')

@section('title', 'Customer Management')
@section('page-heading', 'Customer Management')

@section('content')

<div class="space-y-7">

    {{-- Header --}}
    <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
        <div>
            <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-[0.2em] text-cyan-600">
                <span class="h-2 w-2 rounded-full bg-cyan-500"></span>
                Divine Water Administration
            </div>

            <h1 class="mt-2 text-3xl font-black tracking-tight text-slate-900">
                Customer Management
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Manage customer profiles, contact information and account status.
            </p>
        </div>

        <a href="{{ route('admin.customers.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-cyan-600 to-blue-600 px-6 py-3.5 text-sm font-bold text-white shadow-lg shadow-cyan-600/20 transition hover:-translate-y-0.5 hover:shadow-xl">
            <span class="text-lg">+</span>
            Add New Customer
        </a>
    </div>


    {{-- Notifications --}}
    @if(session('success'))
        <div class="flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-700">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-100 text-lg">✓</span>
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="rounded-2xl border border-red-200 bg-red-50 p-5 text-sm text-red-700">
            <p class="mb-2 font-bold">Please check the following errors:</p>
            <ul class="list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    {{-- Statistics --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-slate-500">Total Customers</p>
                    <h3 class="mt-2 text-3xl font-black text-slate-900">
                        {{ $customers->total() }}
                    </h3>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-blue-50 text-2xl">
                    👥
                </div>
            </div>
            <p class="mt-3 text-xs text-slate-400">Matching registered customers</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-slate-500">Active Customers</p>
                    <h3 class="mt-2 text-3xl font-black text-emerald-600">
                        {{ \App\Models\Customer::where('is_active', true)->count() }}
                    </h3>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-50 text-2xl">
                    ✓
                </div>
            </div>
            <p class="mt-3 text-xs text-slate-400">Currently active accounts</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold text-slate-500">Inactive Customers</p>
                    <h3 class="mt-2 text-3xl font-black text-rose-600">
                        {{ \App\Models\Customer::where('is_active', false)->count() }}
                    </h3>
                </div>
                <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-rose-50 text-2xl">
                    ⏸
                </div>
            </div>
            <p class="mt-3 text-xs text-slate-400">Deactivated accounts</p>
        </div>

    </div>


    {{-- Add / Edit Customer Form --}}
    <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-100 bg-gradient-to-r from-slate-50 to-white px-6 py-5">
            <div class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-cyan-100 text-xl">
                    👤
                </div>

                <div>
                    <h2 class="text-lg font-black text-slate-900">
                        {{ isset($customer) ? 'Edit Customer Details' : 'Add New Customer' }}
                    </h2>
                    <p class="mt-1 text-xs text-slate-500">
                        Enter customer information below.
                    </p>
                </div>
            </div>
        </div>

        <form method="POST"
              action="{{ isset($customer) ? route('admin.customers.update', $customer) : route('admin.customers.store') }}"
              class="p-6">

            @csrf

            @if(isset($customer))
                @method('PUT')
            @endif

            <div class="grid gap-6 md:grid-cols-2">

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">
                        Customer Name <span class="text-rose-500">*</span>
                    </label>

                    <input type="text"
                           name="name"
                           value="{{ old('name', $customer->name ?? '') }}"
                           placeholder="Enter full name"
                           required
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-cyan-500 focus:bg-white focus:ring-4 focus:ring-cyan-500/10">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-bold text-slate-700">
                        Phone Number
                    </label>

                    <input type="text"
                           name="phone"
                           value="{{ old('phone', $customer->phone ?? '') }}"
                           placeholder="Enter mobile number"
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-cyan-500 focus:bg-white focus:ring-4 focus:ring-cyan-500/10">
                </div>

                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-bold text-slate-700">
                        Customer Address
                    </label>

                    <textarea name="address"
                              rows="3"
                              placeholder="Enter complete address"
                              class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-cyan-500 focus:bg-white focus:ring-4 focus:ring-cyan-500/10">{{ old('address', $customer->address ?? '') }}</textarea>
                </div>

                <div class="md:col-span-2">
                    <label class="mb-2 block text-sm font-bold text-slate-700">
                        Additional Notes
                    </label>

                    <textarea name="notes"
                              rows="2"
                              placeholder="Add any additional customer information..."
                              class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-cyan-500 focus:bg-white focus:ring-4 focus:ring-cyan-500/10">{{ old('notes', $customer->notes ?? '') }}</textarea>
                </div>

            </div>

            <div class="mt-6 flex flex-wrap gap-3 border-t border-slate-100 pt-5">

                <button type="submit"
                        class="rounded-xl bg-gradient-to-r from-cyan-600 to-blue-600 px-7 py-3 text-sm font-bold text-white shadow-md shadow-cyan-600/20 transition hover:-translate-y-0.5 hover:shadow-lg">
                    {{ isset($customer) ? '✓ Update Customer' : '+ Save Customer' }}
                </button>

                @if(isset($customer))
                    <a href="{{ route('admin.customers.index') }}"
                       class="rounded-xl border border-slate-200 bg-white px-7 py-3 text-sm font-bold text-slate-600 transition hover:bg-slate-50">
                        Cancel
                    </a>
                @endif

            </div>

        </form>
    </div>


    {{-- Search Section --}}
    <div class="rounded-3xl border border-slate-200 bg-white p-5 shadow-sm">

        <form method="GET"
              action="{{ route('admin.customers.index') }}"
              class="flex flex-col gap-3 md:flex-row">

            <div class="relative flex-1">
                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-lg text-slate-400">
                    ⌕
                </span>

                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Search by customer name, phone or ID..."
                       class="w-full rounded-xl border border-slate-200 bg-slate-50 py-3 pl-12 pr-4 text-sm outline-none transition focus:border-cyan-500 focus:bg-white focus:ring-4 focus:ring-cyan-500/10">
            </div>

            <button type="submit"
                    class="rounded-xl bg-slate-900 px-7 py-3 text-sm font-bold text-white transition hover:bg-slate-700">
                Search Customers
            </button>

            <a href="{{ route('admin.customers.index') }}"
               class="rounded-xl border border-slate-200 bg-white px-7 py-3 text-center text-sm font-bold text-slate-600 transition hover:bg-slate-50">
                Reset
            </a>

        </form>
    </div>


    {{-- Customer Directory --}}
    <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">

        <div class="flex flex-col justify-between gap-3 border-b border-slate-100 p-6 sm:flex-row sm:items-center">

            <div>
                <h2 class="text-xl font-black text-slate-900">
                    Customer Directory
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Manage and monitor your registered customers.
                </p>
            </div>

            <div class="rounded-xl bg-cyan-50 px-4 py-2 text-sm font-bold text-cyan-700">
                {{ $customers->total() }} Records
            </div>

        </div>


        <div class="overflow-x-auto">

            <table class="w-full whitespace-nowrap text-left text-sm">

                <thead class="bg-slate-50 text-[11px] font-black uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-5">Customer ID</th>
                        <th class="px-6 py-5">Customer Information</th>
                        <th class="px-6 py-5">Phone Number</th>
                        <th class="px-6 py-5">Account Status</th>
                        <th class="px-6 py-5 text-right">Actions</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse($customers as $item)

                        <tr class="transition hover:bg-cyan-50/30">

                            {{-- ID --}}
                            <td class="px-6 py-5">
                                <span class="rounded-lg bg-blue-50 px-3 py-2 text-xs font-black text-blue-700">
                                    {{ $item->customer_code }}
                                </span>
                            </td>

                            {{-- Customer --}}
                            <td class="px-6 py-5">
                                <div class="flex items-center gap-3">

                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-cyan-100 to-blue-100 text-sm font-black uppercase text-blue-700">
                                        {{ strtoupper(substr($item->name, 0, 1)) }}
                                    </div>

                                    <div>
                                        <p class="font-bold text-slate-900">
                                            {{ $item->name }}
                                        </p>

                                        <p class="mt-1 text-xs text-slate-400">
                                            Registered Customer
                                        </p>
                                    </div>

                                </div>
                            </td>

                            {{-- Phone --}}
                            <td class="px-6 py-5 text-slate-600">
                                {{ $item->phone ?: 'Not provided' }}
                            </td>

                            {{-- Status --}}
                            <td class="px-6 py-5">

                                @if($item->is_active)
                                    <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-bold text-emerald-700">
                                        <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                        Active
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-2 rounded-full bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-700">
                                        <span class="h-2 w-2 rounded-full bg-rose-500"></span>
                                        Inactive
                                    </span>
                                @endif

                            </td>

                            {{-- Actions --}}
                            <td class="px-6 py-5">
                                <div class="flex items-center justify-end gap-3">

                                    <a href="{{ route('admin.customers.edit', $item) }}"
                                       class="rounded-lg border border-blue-100 bg-blue-50 px-3 py-2 text-xs font-bold text-blue-700 transition hover:bg-blue-100">
                                        Edit
                                    </a>

                                    @if($item->is_active)

                                        <form method="POST"
                                              action="{{ route('admin.customers.destroy', $item) }}"
                                              onsubmit="return confirm('Are you sure you want to deactivate this customer?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="rounded-lg border border-rose-100 bg-rose-50 px-3 py-2 text-xs font-bold text-rose-600 transition hover:bg-rose-100">
                                                Deactivate
                                            </button>

                                        </form>

                                    @endif

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="px-6 py-20 text-center">

                                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-3xl bg-slate-100 text-3xl">
                                    👥
                                </div>

                                <h3 class="mt-5 text-lg font-black text-slate-800">
                                    No Customers Found
                                </h3>

                                <p class="mx-auto mt-2 max-w-sm text-sm text-slate-500">
                                    No customer records match your search. Add your first customer to get started.
                                </p>

                                <a href="{{ route('admin.customers.create') }}"
                                   class="mt-5 inline-flex rounded-xl bg-cyan-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-cyan-700">
                                    + Add First Customer
                                </a>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- Pagination --}}
        @if($customers->hasPages())
            <div class="border-t border-slate-100 bg-slate-50/50 p-5">
                {{ $customers->withQueryString()->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
