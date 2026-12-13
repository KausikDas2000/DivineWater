@extends('layouts.admin')

@section('title', 'Create Sale')
@section('page-heading', 'Create New Sale')

@section('content')

<div class="mb-8">
    <a href="{{ route('admin.sales.index') }}"
       class="text-sm font-semibold text-blue-600 hover:text-cyan-600">
        ← Back to Sales
    </a>

    <h1 class="mt-4 text-3xl font-black text-slate-900">Create New Sale</h1>
    <p class="mt-2 text-sm text-slate-500">
        Record a customer transaction and generate an invoice.
    </p>
</div>

@if($errors->any())
    <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 p-5 text-sm text-rose-700">
        <p class="font-bold">Please correct the following errors:</p>
        <ul class="mt-2 list-inside list-disc">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('admin.sales.store') }}" id="saleForm">
    @csrf

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

        <div class="space-y-6 xl:col-span-2">

            <!-- Customer Details -->
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-extrabold text-slate-900">Customer Information</h2>
                <p class="mt-1 text-sm text-slate-500">Select a registered customer or enter walk-in details.</p>

                <div class="mt-6">
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Registered Customer</label>

                    <select id="customerSelect"
                            name="customer_id"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none">
                        <option value="">Walk-in Customer</option>

                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}"
                                    data-name="{{ $customer->name }}"
                                    data-mobile="{{ $customer->mobile }}"
                                    data-email="{{ $customer->email }}"
                                    @selected(old('customer_id') == $customer->id)>
                                {{ $customer->name }} — {{ $customer->mobile }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-2">

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Customer Name *</label>
                        <input type="text" name="customer_name" id="customerName"
                               value="{{ old('customer_name') }}"
                               required maxlength="255"
                               class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Mobile Number *</label>
                        <input type="text" name="customer_mobile" id="customerMobile"
                               value="{{ old('customer_mobile') }}"
                               required maxlength="20"
                               class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none">
                    </div>

                    <div class="md:col-span-2">
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Email Address</label>
                        <input type="email" name="customer_email" id="customerEmail"
                               value="{{ old('customer_email') }}"
                               class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none">
                    </div>

                </div>
            </div>


            <!-- Products -->
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-extrabold text-slate-900">Products & Quantities</h2>
                        <p class="mt-1 text-sm text-slate-500">Select products and enter quantities.</p>
                    </div>

                    <button type="button" id="addProduct"
                            class="rounded-xl bg-blue-50 px-4 py-2.5 text-sm font-bold text-blue-700 hover:bg-blue-100">
                        + Add Product
                    </button>
                </div>

                <div id="productRows" class="mt-6 space-y-4"></div>

                <div class="mt-5 border-t border-slate-100 pt-5 text-right">
                    <span class="text-sm text-slate-500">Subtotal</span>
                    <span id="subtotalDisplay" class="ml-3 text-xl font-black text-slate-900">₹0.00</span>
                </div>

            </div>


            <!-- Additional Information -->
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-extrabold text-slate-900">Additional Information</h2>

                <div class="mt-5">
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Sale Notes</label>
                    <textarea name="notes" rows="3"
                              class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none"
                              placeholder="Optional notes...">{{ old('notes') }}</textarea>
                </div>
            </div>

        </div>


        <!-- Summary -->
        <div class="h-fit rounded-2xl border border-slate-200 bg-white p-6 shadow-sm xl:sticky xl:top-6">

            <h2 class="text-lg font-extrabold text-slate-900">Sale Summary</h2>

            <div class="mt-6 space-y-4">

                <div class="flex justify-between text-sm">
                    <span class="text-slate-500">Subtotal</span>
                    <span id="summarySubtotal" class="font-bold text-slate-800">₹0.00</span>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">Discount (₹)</label>
                    <input type="number" name="discount" id="discount"
                           value="{{ old('discount', 0) }}"
                           min="0" step="0.01"
                           class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none">
                </div>

                <div class="border-t border-dashed border-slate-200 pt-4">
                    <div class="flex justify-between">
                        <span class="font-bold text-slate-700">Grand Total</span>
                        <span id="grandTotal" class="text-2xl font-black text-blue-700">₹0.00</span>
                    </div>
                </div>

            </div>

            <div class="mt-8 rounded-xl bg-blue-50 p-4">
                <p class="text-xs leading-6 text-blue-700">
                    Stock will be deducted when the sale is successfully recorded.
                    Payment collection will be connected in the next module.
                </p>
            </div>

            <button type="submit"
                    class="mt-6 w-full rounded-xl bg-gradient-to-r from-blue-700 to-cyan-600 px-5 py-4 text-sm font-extrabold text-white shadow-lg transition hover:shadow-xl">
                Complete Sale →
            </button>

            <a href="{{ route('admin.sales.index') }}"
               class="mt-3 block text-center text-sm font-semibold text-slate-500 hover:text-slate-800">
                Cancel
            </a>

        </div>

    </div>
</form>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const products = {{ Illuminate\Support\Js::from(
        $products->map(function ($product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'sku' => $product->sku,
                'price' => (float) $product->selling_price,
                'stock' => (int) ($product->inventory?->quantity_on_hand ?? 0),
            ];
        })->values()
    ) }};

    const rows = document.getElementById('productRows');
    const customerSelect = document.getElementById('customerSelect');

    function money(value) {
        return '₹' + Number(value).toFixed(2);
    }

    function addProductRow() {

        const row = document.createElement('div');
        row.className = 'grid grid-cols-1 gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 md:grid-cols-12';

        row.innerHTML = `
            <div class="md:col-span-5">
                <label class="mb-2 block text-xs font-bold text-slate-500">Product</label>
                <select name="items[${rows.children.length}][product_id]"
                        required
                        class="product-select w-full rounded-lg border border-slate-200 bg-white px-3 py-3 text-sm">
                    <option value="">Select Product</option>
                    ${products.map(p => `
                        <option value="${p.id}" data-price="${p.price}" data-stock="${p.stock}">
                            ${p.name} (${p.stock} in stock)
                        </option>
                    `).join('')}
                </select>
            </div>

            <div class="md:col-span-2">
                <label class="mb-2 block text-xs font-bold text-slate-500">Quantity</label>
                <input type="number" name="items[${rows.children.length}][quantity]"
                       min="1" value="1" required
                       class="quantity-input w-full rounded-lg border border-slate-200 bg-white px-3 py-3 text-sm">
            </div>

            <div class="md:col-span-2">
                <label class="mb-2 block text-xs font-bold text-slate-500">Unit Price</label>
                <input type="number" step="0.01" min="0"
                       class="price-input w-full rounded-lg border border-slate-200 bg-white px-3 py-3 text-sm"
                       value="0" readonly>
            </div>

            <div class="md:col-span-2">
                <label class="mb-2 block text-xs font-bold text-slate-500">Total</label>
                <div class="line-total flex h-11 items-center font-bold text-slate-800">₹0.00</div>
            </div>

            <div class="flex items-end justify-end md:col-span-1">
                <button type="button"
                        class="remove-row rounded-lg bg-rose-100 px-3 py-3 text-rose-600 hover:bg-rose-200">
                    ✕
                </button>
            </div>
        `;

        rows.appendChild(row);
        calculate();
    }

    function calculate() {

        let subtotal = 0;

        rows.querySelectorAll('.grid').forEach(row => {

            const select = row.querySelector('.product-select');
            const quantity = row.querySelector('.quantity-input');
            const price = row.querySelector('.price-input');
            const total = row.querySelector('.line-total');

            const option = select.selectedOptions[0];

            const unitPrice = Number(option?.dataset.price || 0);
            const qty = Math.max(0, Number(quantity.value || 0));

            price.value = unitPrice.toFixed(2);

            const lineTotal = unitPrice * qty;

            total.textContent = money(lineTotal);
            subtotal += lineTotal;
        });

        const discount = Math.max(0, Number(document.getElementById('discount').value || 0));
        const grandTotal = Math.max(0, subtotal - discount);

        document.getElementById('subtotalDisplay').textContent = money(subtotal);
        document.getElementById('summarySubtotal').textContent = money(subtotal);
        document.getElementById('grandTotal').textContent = money(grandTotal);
    }

    rows.addEventListener('change', function (event) {
        if (event.target.matches('.product-select')) {
            const option = event.target.selectedOptions[0];
            const row = event.target.closest('.grid');
            const stock = Number(option?.dataset.stock || 0);
            const quantity = row.querySelector('.quantity-input');

            quantity.max = stock || '';
            quantity.value = 1;
        }

        calculate();
    });

    rows.addEventListener('input', function (event) {
        if (event.target.matches('.quantity-input')) {
            const select = event.target.closest('.grid').querySelector('.product-select');
            const stock = Number(select.selectedOptions[0]?.dataset.stock || 0);

            if (stock > 0 && Number(event.target.value) > stock) {
                event.target.value = stock;
            }
        }

        calculate();
    });

    rows.addEventListener('click', function (event) {
        if (event.target.closest('.remove-row')) {
            event.target.closest('.grid').remove();
            calculate();
        }
    });

    customerSelect.addEventListener('change', function () {

        const option = this.selectedOptions[0];

        document.getElementById('customerName').value = option.dataset.name || '';
        document.getElementById('customerMobile').value = option.dataset.mobile || '';
        document.getElementById('customerEmail').value = option.dataset.email || '';
    });

    document.getElementById('discount').addEventListener('input', calculate);

    document.getElementById('addProduct').addEventListener('click', addProductRow);

    addProductRow();

});
</script>

@endsection
