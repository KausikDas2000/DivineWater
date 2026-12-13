@extends('layouts.admin')

@section('title', 'Enquiry Details')
@section('page-heading', 'Enquiry Details')

@section('content')

<div class="space-y-6">

    {{-- Success Message --}}
    @if(session('success'))
        <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-semibold text-emerald-700">
            ✓ {{ session('success') }}
        </div>
    @endif

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm text-rose-700">
            <ul class="list-inside list-disc">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Header --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

        <div>
            <span class="rounded-lg bg-blue-100 px-3 py-1 text-xs font-bold uppercase tracking-wider text-blue-700">
                Contact Management
            </span>

            <h1 class="mt-3 text-2xl font-black text-slate-900">
                Enquiry Details
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Review customer messages and manage their enquiries.
            </p>
        </div>

        <div class="flex flex-wrap gap-3">

            <a href="{{ route('admin.enquiries.index') }}"
                class="rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-bold text-slate-600 transition hover:bg-slate-50">
                ← Back to Enquiries
            </a>

            <a href="mailto:{{ $enquiry->email }}?subject={{ rawurlencode('Re: ' . ($enquiry->subject ?: 'Your enquiry')) }}"
                class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-bold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700">
                ✉ Reply by Email
            </a>

        </div>

    </div>


    {{-- Enquiry Profile --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="bg-gradient-to-r from-blue-950 via-blue-800 to-cyan-600 px-6 py-8 text-white">

            <div class="flex flex-col items-center gap-5 sm:flex-row">

                <div class="flex h-20 w-20 items-center justify-center rounded-2xl bg-white/15 text-3xl font-black backdrop-blur">
                    {{ strtoupper(substr($enquiry->name ?? 'C', 0, 1)) }}
                </div>

                <div class="text-center sm:text-left">

                    <h2 class="text-2xl font-black">
                        {{ $enquiry->name }}
                    </h2>

                    <p class="mt-1 text-sm text-blue-100">
                        Enquiry ID: #{{ $enquiry->id }}
                    </p>

                    @php
                        $status = strtolower($enquiry->status ?? 'pending');
                    @endphp

                    <span class="mt-3 inline-flex rounded-full px-4 py-1 text-xs font-bold
                        {{ $status === 'resolved' ? 'bg-emerald-400/20 text-emerald-100' : '' }}
                        {{ $status === 'read' ? 'bg-amber-400/20 text-amber-100' : '' }}
                        {{ $status === 'pending' ? 'bg-white/20 text-white' : '' }}">
                        {{ ucfirst($status) }} Enquiry
                    </span>

                </div>

            </div>

        </div>


        {{-- Customer Information --}}
        <div class="p-6">

            <h3 class="mb-6 text-lg font-black text-slate-800">
                Customer Information
            </h3>

            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">

                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                        Customer Name
                    </p>
                    <p class="mt-2 font-semibold text-slate-800">
                        {{ $enquiry->name }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                        Mobile Number
                    </p>
                    <p class="mt-2 font-semibold text-slate-800">
                        {{ $enquiry->phone ?: 'Not provided' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                        Email Address
                    </p>
                    <p class="mt-2 break-all font-semibold text-slate-800">
                        {{ $enquiry->email }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                        Enquiry Date
                    </p>
                    <p class="mt-2 font-semibold text-slate-800">
                        {{ $enquiry->created_at?->format('d M Y, h:i A') ?? 'N/A' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                        Last Updated
                    </p>
                    <p class="mt-2 font-semibold text-slate-800">
                        {{ $enquiry->updated_at?->format('d M Y, h:i A') ?? 'N/A' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                        Current Status
                    </p>
                    <p class="mt-2 font-semibold text-slate-800">
                        {{ ucfirst($status) }}
                    </p>
                </div>

            </div>

        </div>

    </div>


    {{-- Message Details --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-100 px-6 py-5">

            <div class="flex items-center gap-3">

                <div class="rounded-xl bg-blue-50 p-3 text-xl">
                    💬
                </div>

                <div>
                    <h3 class="text-lg font-black text-slate-800">
                        Enquiry Message
                    </h3>

                    <p class="mt-1 text-sm text-slate-500">
                        Original message submitted through your website.
                    </p>
                </div>

            </div>

        </div>

        <div class="space-y-5 p-6">

            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">
                    Subject
                </p>

                <p class="mt-2 text-lg font-bold text-slate-800">
                    {{ $enquiry->subject ?: 'No subject provided' }}
                </p>
            </div>

            <div class="rounded-2xl border border-blue-100 bg-blue-50/50 p-6">

                <p class="whitespace-pre-line break-words text-sm leading-8 text-slate-700">{{ $enquiry->message }}</p>

            </div>

        </div>

    </div>


    {{-- Quick Actions --}}
    <div class="grid gap-5 md:grid-cols-2">

        {{-- Email --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

            <div class="flex items-center gap-3">

                <div class="rounded-xl bg-blue-50 p-3 text-2xl">
                    ✉️
                </div>

                <div>
                    <h3 class="font-black text-slate-800">
                        Reply via Email
                    </h3>

                    <p class="text-sm text-slate-500">
                        Send a response to the customer.
                    </p>
                </div>

            </div>

            <a href="mailto:{{ $enquiry->email }}?subject={{ rawurlencode('Re: ' . ($enquiry->subject ?: 'Your enquiry')) }}"
                class="mt-5 inline-flex w-full items-center justify-center rounded-xl bg-blue-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-blue-700">
                Open Email
            </a>

        </div>


        {{-- WhatsApp --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

            <div class="flex items-center gap-3">

                <div class="rounded-xl bg-emerald-50 p-3 text-2xl">
                    📱
                </div>

                <div>
                    <h3 class="font-black text-slate-800">
                        Reply via WhatsApp
                    </h3>

                    <p class="text-sm text-slate-500">
                        Contact the customer directly.
                    </p>
                </div>

            </div>

            @php
                $whatsappNumber = preg_replace('/\D+/', '', $enquiry->phone ?? '');
                $whatsappNumber = ltrim($whatsappNumber, '0');
            @endphp

            @if($whatsappNumber)

                <a href="https://wa.me/{{ $whatsappNumber }}?text={{ rawurlencode('Hello ' . $enquiry->name . ', thank you for contacting Divine Water. Regarding your enquiry: ' . ($enquiry->subject ?: 'General enquiry')) }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="mt-5 inline-flex w-full items-center justify-center rounded-xl bg-emerald-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-emerald-700">
                    Open WhatsApp
                </a>

            @else

                <button type="button" disabled
                    class="mt-5 w-full cursor-not-allowed rounded-xl bg-slate-100 px-5 py-3 text-sm font-bold text-slate-400">
                    Phone Number Not Available
                </button>

            @endif

        </div>

    </div>


    {{-- Update Status --}}
    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

        <div class="mb-5">

            <h3 class="text-lg font-black text-slate-800">
                Manage Enquiry Status
            </h3>

            <p class="mt-1 text-sm text-slate-500">
                Update the current progress of this enquiry.
            </p>

        </div>

        <form action="{{ route('admin.enquiries.status', $enquiry->id) }}"
            method="POST"
            class="flex flex-col gap-4 sm:flex-row sm:items-end">

            @csrf
            @method('PATCH')

            <div class="flex-1">

                <label for="status" class="mb-2 block text-sm font-bold text-slate-700">
                    Select Status
                </label>

                <select name="status" id="status"
                    class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100">

                    <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>
                        Pending
                    </option>

                    <option value="read" {{ $status === 'read' ? 'selected' : '' }}>
                        Read
                    </option>

                    <option value="resolved" {{ $status === 'resolved' ? 'selected' : '' }}>
                        Resolved
                    </option>

                </select>

            </div>

            <button type="submit"
                class="rounded-xl bg-blue-600 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-blue-600/20 transition hover:bg-blue-700">
                Update Status
            </button>

        </form>

    </div>


    {{-- Delete Enquiry --}}
    <div class="flex flex-col justify-between gap-4 rounded-2xl border border-rose-100 bg-rose-50 p-6 sm:flex-row sm:items-center">

        <div>

            <h3 class="font-black text-rose-800">
                Delete Enquiry
            </h3>

            <p class="mt-1 text-sm text-rose-600">
                Permanently remove this enquiry from your records.
            </p>

        </div>

        <form action="{{ route('admin.enquiries.destroy', $enquiry->id) }}"
            method="POST"
            onsubmit="return confirm('Are you sure you want to permanently delete this enquiry?')">

            @csrf
            @method('DELETE')

            <button type="submit"
                class="rounded-xl bg-rose-600 px-5 py-3 text-sm font-bold text-white transition hover:bg-rose-700">
                Delete Enquiry
            </button>

        </form>

    </div>

</div>

@endsection
