@extends('layouts.admin')

@section('title', 'Collect Payment')
@section('page-heading', 'Collect Payment')

@section('content')

<div class="mx-auto max-w-5xl space-y-6">

    {{-- Header --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Collect Payment</h2>
            <p class="mt-1 text-sm text-slate-500">
                Record full or partial payments against an existing sale.
            </p>
        </div>

        <a href="{{ route('admin.payments.index') }}"
           class="rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
            ← Back to Payments
        </a>
    </div>

    {{-- Validation Errors --}}
    @if($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-5">
            <p class="font-semibold text-red-700">Please correct the following errors:</p>
            <ul class="mt-2 list-inside list-disc text-sm text-red-600">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($sales->isEmpty())
        <div class="rounded-2xl border border-slate-100 bg-white p-10 text-center shadow-sm">
            <div class="text-5xl">💳</div>
            <h3 class="mt-5 text-xl font-bold text-slate-800">
                No Outstanding Payments
            </h3>
            <p class="mx-auto mt-2 max-w-md text-sm text-slate-500">
                There are currently no completed sales with an outstanding balance.
            </p>
            <a href="{{ route('admin.sales.create') }}"
               class="mt-6 inline-flex rounded-xl bg-blue-700 px-6 py-3 text-sm font-semibold text-white transition hover:bg-blue-800">
                Create New Sale
            </a>
        </div>
    @else

        <form action="{{ route('admin.payments.store') }}"
              method="POST"
              id="paymentForm"
              class="space-y-6">

            @csrf

            {{-- Sale Selection --}}
            <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">

                <div class="border-b border-slate-100 p-6">
                    <h3 class="text-lg font-bold text-slate-800">Select Sale</h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Choose the invoice against which you want to collect payment.
                    </p>
                </div>

                <div class="space-y-5 p-6">

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Sale / Invoice <span class="text-red-500">*</span>
                        </label>

                        <select name="sale_id"
                                id="sale_id"
                                required
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none transition focus:border-cyan-500 focus:ring-2 focus:ring-cyan-100">

                            <option value="">Choose an invoice</option>

                            @foreach($sales as $sale)
                                @php
                                    $paid = (float) ($sale->payments_sum_amount ?? 0);
                                    $due = max(0, round((float) $sale->total_amount - $paid, 2));
                                @endphp

                                <option value="{{ $sale->id }}"
                                        data-invoice="{{ $sale->invoice_number }}"
                                        data-customer="{{ $sale->customer_name }}"
                                        data-mobile="{{ $sale->customer_mobile }}"
                                        data-total="{{ (float) $sale->total_amount }}"
                                        data-paid="{{ $paid }}"
                                        data-due="{{ $due }}"
                                        @selected(old('sale_id') == $sale->id)>

                                    {{ $sale->invoice_number }}
                                    — {{ $sale->customer_name }}
                                    — Due ₹{{ number_format($due, 2) }}

                                </option>
                            @endforeach

                        </select>

                        @error('sale_id')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Selected Sale Details --}}
                    <div id="saleDetails"
                         class="hidden rounded-2xl border border-blue-100 bg-gradient-to-r from-blue-50 to-cyan-50 p-5">

                        <div class="mb-4 flex items-center justify-between">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">
                                    Selected Invoice
                                </p>
                                <h4 id="invoiceNumber"
                                    class="mt-1 text-lg font-bold text-slate-800"></h4>
                            </div>

                            <span class="rounded-full bg-white px-3 py-1 text-xs font-semibold text-green-700 shadow-sm">
                                Completed Sale
                            </span>
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <p class="text-xs text-slate-500">Customer</p>
                                <p id="customerName" class="mt-1 font-semibold text-slate-800"></p>
                            </div>

                            <div>
                                <p class="text-xs text-slate-500">Mobile Number</p>
                                <p id="customerMobile" class="mt-1 font-semibold text-slate-800"></p>
                            </div>
                        </div>

                        <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-3">

                            <div class="rounded-xl bg-white p-4">
                                <p class="text-xs text-slate-500">Sale Amount</p>
                                <p id="saleTotal" class="mt-2 text-lg font-bold text-slate-800">₹0.00</p>
                            </div>

                            <div class="rounded-xl bg-white p-4">
                                <p class="text-xs text-slate-500">Already Paid</p>
                                <p id="alreadyPaid" class="mt-2 text-lg font-bold text-green-600">₹0.00</p>
                            </div>

                            <div class="rounded-xl border border-orange-200 bg-orange-50 p-4">
                                <p class="text-xs font-medium text-orange-700">Outstanding Due</p>
                                <p id="outstandingDue" class="mt-2 text-lg font-bold text-orange-700">₹0.00</p>
                            </div>

                        </div>

                    </div>

                </div>
            </div>

            {{-- Payment Details --}}
            <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">

                <div class="border-b border-slate-100 p-6">
                    <h3 class="text-lg font-bold text-slate-800">Payment Information</h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Enter the amount and payment method.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-5 p-6 sm:grid-cols-2">

                    {{-- Amount --}}
                    <div class="sm:col-span-2">
                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Payment Amount (₹) <span class="text-red-500">*</span>
                        </label>

                        <input type="number"
                               name="amount"
                               id="amount"
                               value="{{ old('amount') }}"
                               min="0.01"
                               step="0.01"
                               required
                               placeholder="Enter amount"
                               class="w-full rounded-xl border border-slate-200 px-4 py-3 text-lg font-semibold text-slate-800 outline-none transition focus:border-cyan-500 focus:ring-2 focus:ring-cyan-100">

                        <div class="mt-3 flex flex-wrap gap-2">
                            <button type="button"
                                    id="payFull"
                                    class="rounded-lg bg-green-50 px-4 py-2 text-xs font-semibold text-green-700 hover:bg-green-100">
                                Pay Full Due
                            </button>

                            <button type="button"
                                    id="payHalf"
                                    class="rounded-lg bg-blue-50 px-4 py-2 text-xs font-semibold text-blue-700 hover:bg-blue-100">
                                Pay Half
                            </button>
                        </div>

                        @error('amount')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        <p id="amountWarning" class="mt-2 hidden text-sm font-medium text-red-600">
                            Payment cannot exceed the outstanding due.
                        </p>
                    </div>

                    {{-- Payment Method --}}
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Payment Method <span class="text-red-500">*</span>
                        </label>

                        <select name="payment_method"
                                required
                                class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm outline-none focus:border-cyan-500 focus:ring-2 focus:ring-cyan-100">

                            <option value="">Select method</option>
                            <option value="cash" @selected(old('payment_method') === 'cash')>Cash</option>
                            <option value="upi" @selected(old('payment_method') === 'upi')>UPI</option>
                            <option value="bank_transfer" @selected(old('payment_method') === 'bank_transfer')>Bank Transfer</option>
                            <option value="card" @selected(old('payment_method') === 'card')>Card</option>
                            <option value="other" @selected(old('payment_method') === 'other')>Other</option>
                        </select>

                        @error('payment_method')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Payment Date --}}
                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Payment Date & Time <span class="text-red-500">*</span>
                        </label>

                        <input type="datetime-local"
                               name="payment_date"
                               value="{{ old('payment_date', now()->format('Y-m-d\TH:i')) }}"
                               required
                               class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-cyan-500 focus:ring-2 focus:ring-cyan-100">

                        @error('payment_date')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Reference --}}
                    <div class="sm:col-span-2">
                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Transaction Reference
                            <span class="font-normal text-slate-400">(Optional)</span>
                        </label>

                        <input type="text"
                               name="reference_number"
                               value="{{ old('reference_number') }}"
                               maxlength="100"
                               placeholder="UPI transaction ID / Bank reference number"
                               class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-cyan-500 focus:ring-2 focus:ring-cyan-100">
                    </div>

                    {{-- Notes --}}
                    <div class="sm:col-span-2">
                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Notes <span class="font-normal text-slate-400">(Optional)</span>
                        </label>

                        <textarea name="notes"
                                  rows="3"
                                  maxlength="2000"
                                  placeholder="Additional payment details..."
                                  class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-cyan-500 focus:ring-2 focus:ring-cyan-100">{{ old('notes') }}</textarea>
                    </div>

                </div>
            </div>

            {{-- Submit --}}
            <div class="flex flex-col-reverse justify-end gap-3 sm:flex-row">

                <a href="{{ route('admin.payments.index') }}"
                   class="rounded-xl border border-slate-200 bg-white px-6 py-3 text-center text-sm font-semibold text-slate-600 hover:bg-slate-50">
                    Cancel
                </a>

                <button type="submit"
                        id="submitPayment"
                        class="rounded-xl bg-gradient-to-r from-blue-700 to-cyan-600 px-8 py-3 text-sm font-bold text-white shadow-lg shadow-blue-200 transition hover:-translate-y-0.5 hover:shadow-xl">
                    Record Payment →
                </button>

            </div>

        </form>

    @endif

</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const saleSelect = document.getElementById('sale_id');

    if (!saleSelect) return;

    const amountInput = document.getElementById('amount');
    const saleDetails = document.getElementById('saleDetails');
    const amountWarning = document.getElementById('amountWarning');
    const submitButton = document.getElementById('submitPayment');

    let currentDue = 0;

    function formatCurrency(amount) {
        return '₹' + Number(amount).toLocaleString('en-IN', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function updateSaleDetails() {

        const option = saleSelect.options[saleSelect.selectedIndex];

        if (!option || !option.value) {
            saleDetails.classList.add('hidden');
            currentDue = 0;
            validateAmount();
            return;
        }

        const total = Number(option.dataset.total || 0);
        const paid = Number(option.dataset.paid || 0);
        currentDue = Number(option.dataset.due || 0);

        document.getElementById('invoiceNumber').textContent = option.dataset.invoice;
        document.getElementById('customerName').textContent = option.dataset.customer;
        document.getElementById('customerMobile').textContent = option.dataset.mobile || 'Not provided';

        document.getElementById('saleTotal').textContent = formatCurrency(total);
        document.getElementById('alreadyPaid').textContent = formatCurrency(paid);
        document.getElementById('outstandingDue').textContent = formatCurrency(currentDue);

        saleDetails.classList.remove('hidden');

        amountInput.max = currentDue.toFixed(2);

        validateAmount();
    }

    function validateAmount() {

        const amount = Number(amountInput.value || 0);

        const invalid = !saleSelect.value ||
            amount <= 0 ||
            amount > currentDue;

        amountWarning.classList.toggle(
            'hidden',
            !saleSelect.value || amount <= currentDue || amount <= 0
        );

        submitButton.disabled = invalid;
        submitButton.classList.toggle('opacity-50', invalid);
        submitButton.classList.toggle('cursor-not-allowed', invalid);
    }

    saleSelect.addEventListener('change', updateSaleDetails);
    amountInput.addEventListener('input', validateAmount);

    document.getElementById('payFull').addEventListener('click', function () {
        if (currentDue > 0) {
            amountInput.value = currentDue.toFixed(2);
            validateAmount();
        }
    });

    document.getElementById('payHalf').addEventListener('click', function () {
        if (currentDue > 0) {
            amountInput.value = (currentDue / 2).toFixed(2);
            validateAmount();
        }
    });

    if (saleSelect.value) {
        updateSaleDetails();
    }

});
</script>
@endpush
