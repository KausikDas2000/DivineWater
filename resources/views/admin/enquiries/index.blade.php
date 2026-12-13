@extends('layouts.admin')

@section('title', 'Contact Enquiries')
@section('page-heading', 'Contact Enquiries')

@section('content')

<div class="space-y-8">

    {{-- PREMIUM HEADER --}}
    <div class="relative isolate overflow-hidden rounded-3xl bg-gradient-to-br from-slate-950 via-blue-950 to-cyan-800 px-6 py-9 shadow-xl shadow-blue-950/10 sm:px-9">

        <div class="absolute -right-16 -top-24 -z-10 h-72 w-72 rounded-full bg-cyan-400/20 blur-3xl"></div>
        <div class="absolute -bottom-28 left-1/3 -z-10 h-64 w-64 rounded-full bg-blue-400/20 blur-3xl"></div>

        <div class="relative flex flex-col justify-between gap-6 sm:flex-row sm:items-center">

            <div>
                <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-2 text-xs font-bold uppercase tracking-widest text-cyan-100 backdrop-blur">
                    <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-400"></span>
                    Communication Center
                </div>

                <h1 class="text-3xl font-black tracking-tight text-white sm:text-4xl">
                    Contact Enquiries
                </h1>

                <p class="mt-3 max-w-xl text-sm leading-6 text-blue-100/80 sm:text-base">
                    Manage customer conversations, monitor incoming enquiries and keep every customer interaction organized.
                </p>
            </div>

            <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-3xl border border-white/20 bg-white/10 text-4xl shadow-2xl backdrop-blur-xl">
                ✉️
            </div>

        </div>

        <div class="relative mt-8 flex flex-wrap gap-5 border-t border-white/10 pt-5 text-xs font-medium text-blue-100/80">

            <span class="flex items-center gap-2">
                <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                Customer Support
            </span>

            <span class="flex items-center gap-2">
                <span class="h-2 w-2 rounded-full bg-cyan-300"></span>
                Enquiry Management
            </span>

            <span class="flex items-center gap-2">
                <span class="h-2 w-2 rounded-full bg-amber-300"></span>
                Follow-up Tracking
            </span>

        </div>

    </div>


    {{-- STATISTICS --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

        {{-- TOTAL --}}
        <div class="group relative overflow-hidden rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm font-semibold text-slate-500">Total Enquiries</p>

                    <h2 class="mt-3 text-3xl font-black tracking-tight text-slate-900">
                        {{ number_format($totalEnquiries) }}
                    </h2>

                    <p class="mt-2 text-xs font-medium text-slate-400">
                        All received messages
                    </p>
                </div>

                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 text-2xl text-white shadow-lg shadow-blue-500/20 transition duration-300 group-hover:rotate-6">
                    ✉️
                </div>

            </div>

            <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-blue-500 to-indigo-500"></div>

        </div>


        {{-- PENDING --}}
        <div class="group relative overflow-hidden rounded-2xl border border-amber-100 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm font-semibold text-slate-500">Pending</p>

                    <h2 class="mt-3 text-3xl font-black tracking-tight text-amber-600">
                        {{ number_format($pendingEnquiries) }}
                    </h2>

                    <p class="mt-2 text-xs font-medium text-slate-400">
                        Awaiting attention
                    </p>
                </div>

                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-400 to-orange-500 text-2xl text-white shadow-lg shadow-amber-500/20 transition duration-300 group-hover:rotate-6">
                    ⏳
                </div>

            </div>

            <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-amber-400 to-orange-500"></div>

        </div>


        {{-- READ --}}
        <div class="group relative overflow-hidden rounded-2xl border border-blue-100 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm font-semibold text-slate-500">Read</p>

                    <h2 class="mt-3 text-3xl font-black tracking-tight text-blue-600">
                        {{ number_format($readEnquiries) }}
                    </h2>

                    <p class="mt-2 text-xs font-medium text-slate-400">
                        Messages viewed
                    </p>
                </div>

                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-blue-500 to-cyan-500 text-2xl text-white shadow-lg shadow-blue-500/20 transition duration-300 group-hover:rotate-6">
                    👁️
                </div>

            </div>

            <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-blue-500 to-cyan-500"></div>

        </div>


        {{-- RESOLVED --}}
        <div class="group relative overflow-hidden rounded-2xl border border-emerald-100 bg-white p-6 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">

            <div class="flex items-center justify-between">

                <div>
                    <p class="text-sm font-semibold text-slate-500">Resolved</p>

                    <h2 class="mt-3 text-3xl font-black tracking-tight text-emerald-600">
                        {{ number_format($resolvedEnquiries) }}
                    </h2>

                    <p class="mt-2 text-xs font-medium text-slate-400">
                        Successfully handled
                    </p>
                </div>

                <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-gradient-to-br from-emerald-400 to-teal-600 text-2xl text-white shadow-lg shadow-emerald-500/20 transition duration-300 group-hover:rotate-6">
                    ✓
                </div>

            </div>

            <div class="absolute bottom-0 left-0 h-1 w-full bg-gradient-to-r from-emerald-400 to-teal-500"></div>

        </div>

    </div>


    {{-- MAIN ENQUIRY MANAGEMENT --}}
    <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">

        {{-- TABLE HEADER --}}
        <div class="flex flex-col justify-between gap-4 border-b border-slate-100 p-6 sm:flex-row sm:items-center">

            <div>
                <h2 class="text-xl font-black tracking-tight text-slate-900">
                    Enquiry Management
                </h2>

                <p class="mt-1 text-sm text-slate-500">
                    Review and manage all customer submissions.
                </p>
            </div>

            <div class="inline-flex w-fit items-center gap-2 rounded-xl bg-emerald-50 px-4 py-2 text-xs font-bold text-emerald-700">
                <span class="h-2 w-2 animate-pulse rounded-full bg-emerald-500"></span>
                Live Records
            </div>

        </div>


        {{-- SEARCH AND FILTER --}}
        <div class="border-b border-slate-100 bg-slate-50/70 p-5 sm:p-6">

            <form action="{{ route('admin.enquiries.index') }}" method="GET"
                class="grid grid-cols-1 gap-3 lg:grid-cols-12">

                <div class="relative lg:col-span-6">

                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-lg text-slate-400">
                        ⌕
                    </span>

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search name, email, phone or message..."
                        class="w-full rounded-xl border border-slate-200 bg-white py-3.5 pl-12 pr-4 text-sm text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-cyan-500 focus:ring-4 focus:ring-cyan-500/10"
                    >

                </div>


                <div class="lg:col-span-3">

                    <select
                        name="status"
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-sm font-medium text-slate-600 outline-none transition focus:border-cyan-500 focus:ring-4 focus:ring-cyan-500/10">

                        <option value="">All Status</option>

                        <option value="pending" @selected(request('status') === 'pending')>
                            Pending
                        </option>

                        <option value="read" @selected(request('status') === 'read')>
                            Read
                        </option>

                        <option value="resolved" @selected(request('status') === 'resolved')>
                            Resolved
                        </option>

                    </select>

                </div>


                <div class="flex gap-2 lg:col-span-3">

                    <button type="submit"
                        class="flex-1 rounded-xl bg-gradient-to-r from-blue-700 to-cyan-600 px-5 py-3.5 text-sm font-bold text-white shadow-lg shadow-blue-500/20 transition hover:-translate-y-0.5 hover:shadow-xl">
                        Search
                    </button>

                    <a href="{{ route('admin.enquiries.index') }}"
                        class="rounded-xl border border-slate-200 bg-white px-5 py-3.5 text-sm font-bold text-slate-600 transition hover:border-slate-300 hover:bg-slate-100">
                        Reset
                    </a>

                </div>

            </form>

        </div>


        {{-- ENQUIRIES TABLE --}}
        <div class="overflow-x-auto">

            <table class="w-full min-w-[850px] text-left text-sm">

                <thead class="bg-slate-50/80 text-[11px] uppercase tracking-[0.12em] text-slate-500">

                    <tr>
                        <th class="px-6 py-5 font-bold">Customer</th>
                        <th class="px-6 py-5 font-bold">Contact Information</th>
                        <th class="px-6 py-5 font-bold">Subject</th>
                        <th class="px-6 py-5 font-bold">Received</th>
                        <th class="px-6 py-5 font-bold">Status</th>
                        <th class="px-6 py-5 text-right font-bold">Actions</th>
                    </tr>

                </thead>


                <tbody class="divide-y divide-slate-100">

                    @forelse($enquiries as $enquiry)

                        <tr class="group transition duration-200 hover:bg-blue-50/40">

                            {{-- CUSTOMER --}}
                            <td class="px-6 py-5">

                                <div class="flex items-center gap-3">

                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-blue-100 to-cyan-100 text-lg font-black text-blue-700 ring-1 ring-blue-200/60">
                                        {{ strtoupper(substr($enquiry->name ?? 'C', 0, 1)) }}
                                    </div>

                                    <div>
                                        <p class="font-bold text-slate-900 transition group-hover:text-blue-700">
                                            {{ $enquiry->name }}
                                        </p>

                                        <p class="mt-1 text-xs text-slate-400">
                                            ID #{{ $enquiry->id }}
                                        </p>
                                    </div>

                                </div>

                            </td>


                            {{-- CONTACT --}}
                            <td class="px-6 py-5">

                                <p class="font-medium text-slate-700">
                                    {{ $enquiry->email }}
                                </p>

                                <p class="mt-1 text-xs text-slate-400">
                                    {{ $enquiry->phone ?: 'No phone provided' }}
                                </p>

                            </td>


                            {{-- SUBJECT --}}
                            <td class="px-6 py-5">

                                <p class="max-w-[220px] truncate font-semibold text-slate-700">
                                    {{ $enquiry->subject ?: 'General Enquiry' }}
                                </p>

                                <p class="mt-1 max-w-[220px] truncate text-xs text-slate-400">
                                    {{ $enquiry->message }}
                                </p>

                            </td>


                            {{-- DATE --}}
                            <td class="whitespace-nowrap px-6 py-5">

                                <p class="font-semibold text-slate-700">
                                    {{ $enquiry->created_at->format('d M Y') }}
                                </p>

                                <p class="mt-1 text-xs text-slate-400">
                                    {{ $enquiry->created_at->format('h:i A') }}
                                </p>

                            </td>


                            {{-- STATUS --}}
                            <td class="px-6 py-5">

                                @php
                                    $statusStyles = [
                                        'pending' => 'bg-amber-50 text-amber-700 ring-amber-200',
                                        'read' => 'bg-blue-50 text-blue-700 ring-blue-200',
                                        'resolved' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
                                    ];

                                    $statusDots = [
                                        'pending' => 'bg-amber-500',
                                        'read' => 'bg-blue-500',
                                        'resolved' => 'bg-emerald-500',
                                    ];

                                    $currentStatus = $enquiry->status ?? 'pending';
                                @endphp

                                <span class="inline-flex items-center gap-2 rounded-full px-3.5 py-2 text-xs font-bold ring-1 {{ $statusStyles[$currentStatus] ?? 'bg-slate-50 text-slate-600 ring-slate-200' }}">

                                    <span class="h-1.5 w-1.5 rounded-full {{ $statusDots[$currentStatus] ?? 'bg-slate-400' }}"></span>

                                    {{ ucfirst($currentStatus) }}

                                </span>

                            </td>


                            {{-- ACTIONS --}}
                            <td class="px-6 py-5">

                                <div class="flex items-center justify-end gap-2">

                                    <a href="{{ route('admin.enquiries.show', $enquiry->id) }}"
                                        class="inline-flex items-center gap-1.5 rounded-xl border border-blue-100 bg-blue-50 px-3.5 py-2.5 text-xs font-bold text-blue-700 transition hover:border-blue-600 hover:bg-blue-600 hover:text-white">

                                        <span>↗</span>
                                        View

                                    </a>


                                    <form action="{{ route('admin.enquiries.destroy', $enquiry->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this enquiry?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="inline-flex items-center gap-1.5 rounded-xl border border-rose-100 bg-rose-50 px-3.5 py-2.5 text-xs font-bold text-rose-600 transition hover:border-rose-600 hover:bg-rose-600 hover:text-white">

                                            <span>✕</span>
                                            Delete

                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6" class="px-6 py-20 text-center">

                                <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-3xl bg-gradient-to-br from-blue-50 to-cyan-50 text-4xl shadow-inner">
                                    ✉️
                                </div>

                                <h3 class="mt-6 text-lg font-black text-slate-800">
                                    No Enquiries Found
                                </h3>

                                <p class="mx-auto mt-2 max-w-sm text-sm leading-6 text-slate-500">
                                    No customer enquiries match your current search. New website submissions will appear here.
                                </p>

                                @if(request()->hasAny(['search', 'status']))

                                    <a href="{{ route('admin.enquiries.index') }}"
                                        class="mt-5 inline-flex rounded-xl bg-blue-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-blue-700">
                                        Clear Filters
                                    </a>

                                @endif

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- PAGINATION --}}
        @if($enquiries->hasPages())

            <div class="flex flex-col justify-between gap-4 border-t border-slate-100 bg-slate-50/50 px-6 py-5 sm:flex-row sm:items-center">

                <p class="text-xs font-medium text-slate-500">
                    Showing
                    <span class="font-bold text-slate-800">{{ $enquiries->firstItem() ?? 0 }}</span>
                    to
                    <span class="font-bold text-slate-800">{{ $enquiries->lastItem() ?? 0 }}</span>
                    of
                    <span class="font-bold text-slate-800">{{ $enquiries->total() }}</span>
                    enquiries
                </p>

                <div>
                    {{ $enquiries->links() }}
                </div>

            </div>

        @endif

    </div>


    {{-- FOOTER NOTE --}}
    <div class="flex flex-col justify-between gap-3 rounded-2xl border border-blue-100 bg-gradient-to-r from-blue-50 to-cyan-50 px-6 py-5 sm:flex-row sm:items-center">

        <div class="flex items-center gap-3">

            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white text-xl shadow-sm">
                💧
            </div>

            <div>
                <p class="text-sm font-black text-slate-800">
                    Divine Water Communication Center
                </p>

                <p class="mt-1 text-xs text-slate-500">
                    Every customer enquiry deserves attention and care.
                </p>
            </div>

        </div>

        <span class="text-xs font-bold tracking-wide text-blue-700">
            DIVINE WATER • ADMIN
        </span>

    </div>

</div>

@endsection
