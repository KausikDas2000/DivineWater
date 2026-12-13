@extends('layouts.admin')

@section('title', 'Payment Receipt')
@section('page-heading', 'Payment Receipt')

@section('content')

<div class="mx-auto max-w-4xl space-y-6">

    {{-- Actions --}}
    <div class="flex flex-wrap items-center justify-between gap-3 print:hidden">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Payment Receipt</h2>
            <p class="mt-1 text-sm text-slate-500">
                Transaction details and payment confirmation.
            </p>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('admin.payments.index') }}"
               class="rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                ← Back
            </a>

            <button onclick="window.print()"
                    class="rounded-xl bg-gradient-to-r from-blue-700 to-cyan-600 px-5 py-3 text-sm font-semibold text-white shadow-lg">
                🖨 Print Receipt
            </button>
        </div>
    </div>

    {{-- Receipt --}}
    <div id="receipt"
         class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-xl">

        {{-- Company Header --}}
        <div class="relative overflow-hidden bg-gradient-to-r from-blue-950 via-blue-800 to-cyan-700 px-8 py-10 text-white sm:px-12">

            <div class="relative z-10 flex flex-col justify-between gap-6 sm:flex-row sm:items-center">

                <div>
                    <div class="mb-4 inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-white/15 text-3xl font-bold backdrop-blur">
                        DW
                    </div>

                    <h1 class="text-3xl font-extrabold tracking-wide">
                        DIVINE WATER
                    </h1>

                    <p class="mt-2 text-sm text-blue-100">
                        Pure Water. Pure Trust.
                    </p>

                    <p class="mt-4 max-w-sm text-xs leading-6 text-blue-100">
                        167/14 RAJIB GANDI ROAD, KONNAGAR,<br>
                        HOOGHLY, WEST BENGAL, INDIA - 712235
                    </p>

                    <p class="mt-1 text-xs text-blue-100">
                        Phone: 7439058139
                    </p>
                </div>

                <div class="sm:text-right">
                    <p class="text-xs font-semibold uppercase tracking-[0.25em] text-cyan-200">
                        Official Receipt
                    </p>

                    <h2 class="mt-3 break-all text-xl font-bold">
                        {{ $payment->receipt_number }}
                    </h2>

                    <p class="mt-2 text-sm text-blue-100">
                        {{ $payment->payment_date->format('d M Y, h:i A') }}
                    </p>

                    <span class="mt-4 inline-flex rounded-full bg-green-400/20 px-4 py-2 text-xs font-bold uppercase tracking-wider text-green-100">
                        Payment Received
                    </span>
                </div>

            </div>

            <div class="absolute -right-20 -top-28 h-72 w-72 rounded-full border-[35px] border-white/5"></div>
            <div class="absolute -bottom-32 right-28 h-64 w-64 rounded-full border-[25px] border-white/5"></div>

        </div>

        <div class="space-y-8 p-8 sm:p-12">

            {{-- Payment Amount --}}
            <div class="rounded-2xl border border-green-100 bg-gradient-to-r from-green-50 to-emerald-50 p-7 text-center">

                <p class="text-xs font-bold uppercase tracking-[0.2em] text-green-700">
                    Amount Received
                </p>

                <h2 class="mt-3 text-4xl font-extrabold text-green-700 sm:text-5xl">
                    ₹{{ number_format((float) $payment->amount, 2) }}
                </h2>

                <p class="mt-3 text-sm text-green-700">
                    Received successfully through
                    <strong>{{ ucwords(str_replace('_', ' ', $payment->payment_method)) }}</strong>
                </p>

            </div>

            {{-- Customer Details --}}
            <div>
                <h3 class="mb-5 border-b border-slate-100 pb-3 text-sm font-bold uppercase tracking-wider text-slate-500">
                    Customer Information
                </h3>

                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

                    <div>
                        <p class="text-xs text-slate-400">Customer Name</p>
                        <p class="mt-2 font-bold text-slate-800">
                            {{ $payment->sale?->customer_name ?? 'Walk-in Customer' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">Mobile Number</p>
                        <p class="mt-2 font-semibold text-slate-800">
                            {{ $payment->sale?->customer_mobile ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">Customer Email</p>
                        <p class="mt-2 font-semibold text-slate-800">
                            {{ $payment->sale?->customer_email ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs text-slate-400">Invoice Number</p>
                        <p class="mt-2 font-bold text-blue-700">
                            {{ $payment->sale?->invoice_number ?? '—' }}
                        </p>
                    </div>

                </div>
            </div>

            {{-- Transaction Details --}}
            <div>
                <h3 class="mb-5 border-b border-slate-100 pb-3 text-sm font-bold uppercase tracking-wider text-slate-500">
                    Transaction Details
                </h3>

                <div class="overflow-hidden rounded-xl border border-slate-200">

                    <div class="flex justify-between gap-4 border-b border-slate-100 px-5 py-4">
                        <span class="text-sm text-slate-500">Receipt Number</span>
                        <span class="break-all text-right text-sm font-bold text-slate-800">
                            {{ $payment->receipt_number }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-4 border-b border-slate-100 px-5 py-4">
                        <span class="text-sm text-slate-500">Payment Method</span>
                        <span class="text-right text-sm font-semibold text-slate-800">
                            {{ ucwords(str_replace('_', ' ', $payment->payment_method)) }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-4 border-b border-slate-100 px-5 py-4">
                        <span class="text-sm text-slate-500">Transaction Reference</span>
                        <span class="break-all text-right text-sm font-semibold text-slate-800">
                            {{ $payment->reference_number ?: 'Not provided' }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-4 border-b border-slate-100 px-5 py-4">
                        <span class="text-sm text-slate-500">Payment Date</span>
                        <span class="text-right text-sm font-semibold text-slate-800">
                            {{ $payment->payment_date->format('d F Y, h:i A') }}
                        </span>
                    </div>

                    <div class="flex justify-between gap-4 px-5 py-4">
                        <span class="text-sm text-slate-500">Recorded On</span>
                        <span class="text-right text-sm font-semibold text-slate-800">
                            {{ $payment->created_at->format('d F Y, h:i A') }}
                        </span>
                    </div>

                </div>
            </div>

            {{-- Sale Balance --}}
            @if($payment->sale)

                @php
                    $sale = $payment->sale;
                    $paidAmount = (float) $sale->payments()->sum('amount');
                    $dueAmount = max(0, round((float) $sale->total_amount - $paidAmount, 2));
                @endphp

                <div>
                    <h3 class="mb-5 border-b border-slate-100 pb-3 text-sm font-bold uppercase tracking-wider text-slate-500">
                        Invoice Payment Summary
                    </h3>

                    <div class="space-y-3 rounded-xl bg-slate-50 p-5">

                        <div class="flex justify-between text-sm">
                            <span class="text-slate-500">Invoice Total</span>
                            <span class="font-semibold text-slate-800">
                                ₹{{ number_format((float) $sale->total_amount, 2) }}
                            </span>
                        </div>

                        <div class="flex justify-between text-sm">
                            <span class="text-slate-500">Total Received</span>
                            <span class="font-semibold text-green-700">
                                ₹{{ number_format($paidAmount, 2) }}
                            </span>
                        </div>

                        <div class="flex justify-between border-t border-slate-200 pt-3">
                            <span class="font-bold text-slate-700">Outstanding Balance</span>
                            <span class="text-lg font-extrabold {{ $dueAmount > 0 ? 'text-orange-600' : 'text-green-700' }}">
                                ₹{{ number_format($dueAmount, 2) }}
                            </span>
                        </div>

                        <div class="pt-2">
                            @if($dueAmount <= 0)
                                <span class="inline-flex rounded-full bg-green-100 px-4 py-2 text-xs font-bold text-green-700">
                                    FULLY PAID
                                </span>
                            @else
                                <span class="inline-flex rounded-full bg-orange-100 px-4 py-2 text-xs font-bold text-orange-700">
                                    PARTIALLY PAID
                                </span>
                            @endif
                        </div>

                    </div>
                </div>

            @endif

            {{-- Notes --}}
            @if($payment->notes)
                <div>
                    <h3 class="mb-3 text-sm font-bold uppercase tracking-wider text-slate-500">
                        Additional Notes
                    </h3>

                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-5 text-sm leading-6 text-slate-600">
                        {{ $payment->notes }}
                    </div>
                </div>
            @endif

            {{-- Footer --}}
            <div class="border-t border-dashed border-slate-300 pt-8 text-center">

                <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-green-50 text-2xl text-green-600">
                    ✓
                </div>

                <h3 class="text-lg font-bold text-slate-800">
                    Thank You!
                </h3>

                <p class="mt-2 text-sm text-slate-500">
                    Thank you for choosing Divine Water.
                </p>

                <p class="mt-5 text-xs text-slate-400">
                    This is a computer-generated payment receipt.
                </p>

                <p class="mt-2 text-xs font-semibold tracking-wider text-blue-700">
                    DIVINE WATER — PURE WATER. PURE TRUST.
                </p>

            </div>

        </div>

    </div>

</div>

@endsection

@push('styles')
<style>
    @media print {
        @page {
            size: A4;
            margin: 12mm;
        }

        body {
            background: white !important;
        }

        body * {
            visibility: hidden;
        }

        #receipt,
        #receipt * {
            visibility: visible;
        }

        #receipt {
            position: absolute;
            left: 0;
            top: 0;
            width: 100%;
            max-width: none;
            border: none !important;
            border-radius: 0 !important;
            box-shadow: none !important;
        }

        #receipt .bg-gradient-to-r {
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }

        #receipt .bg-green-50,
        #receipt .bg-slate-50,
        #receipt .bg-orange-50 {
            print-color-adjust: exact;
            -webkit-print-color-adjust: exact;
        }

        .print\:hidden {
            display: none !important;
        }
    }
</style>
@endpush
