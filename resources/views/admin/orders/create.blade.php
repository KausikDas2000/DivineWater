
@extends('layouts.admin')

@section('title', 'Create Order')
@section('page-heading', 'Create New Order')

@section('content')

<div class="mx-auto max-w-7xl space-y-8">

    {{-- Header --}}
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-cyan-600">
                Order Management
            </p>
            <h1 class="mt-2 text-3xl font-black text-slate-900">
                Create New Order
            </h1>
            <p class="mt-2 text-sm text-slate-500">
                Register a customer order and add the required products.
            </p>
        </div>

        <a href="{{ route('admin.orders.index') }}"
           class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-bold text-slate-700 shadow-sm transition hover:bg-slate-50">
            ← Back to Orders
        </a>
    </div>

    @if($errors->any())
        <div class="rounded-xl border border-rose-200 bg-rose-50 p-5 text-sm text-rose-700">
            <p class="font-bold">Please correct the following errors:</p>
            <ul class="mt-2 list-inside list-disc space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.orders.store') }}" method="POST" id="orderForm">
        @csrf

        <div class="grid grid-cols-1 gap-8 xl:grid-cols-3">

            {{-- Main Form --}}
            <div class="space-y-8 xl:col-span-2">

                {{-- Customer Information --}}
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                    <div class="border-b border-slate-100 px-6 py-5">
                        <h2 class="text-lg font-black text-slate-900">
                            Customer Information
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Select a registered customer or enter walk-in customer details.
                        </p>
                    </div>

                    <div class="space-y-5 p-6">

                        <div>
                            <label class="mb-2 block text-sm font-bold text-slate-700">
                                Registered Customer
                            </label>

                            <select name="customer_id" id="customerSelect"
                                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-cyan-500 focus:ring-4 focus:ring-cyan-500/10">

                                <option value="">Walk-in / New Customer</option>

                                @foreach($customers as $customer)
                                    <option
                                        value="{{ $customer->id }}"
                                        data-name="{{ $customer->name }}"
                                        data-mobile="{{ $customer->mobile }}"
                                        data-email="{{ $customer->email }}"
                                        @selected(old('customer_id') == $customer->id)
                                    >
                                        {{ $customer->name }} — {{ $customer->mobile }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                            <div>
                                <label class="mb-2 block text-sm font-bold text-slate-700">
                                    Customer Name *
                                </label>
                                <input type="text" name="customer_name" id="customerName"
                                       value="{{ old('customer_name') }}"
                                       required maxlength="255"
                                       placeholder="Enter customer name"
                                       class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-cyan-500">
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-bold text-slate-700">
                                    Mobile Number *
                                </label>
                                <input type="text" name="customer_mobile" id="customerMobile"
                                       value="{{ old('customer_mobile') }}"
                                       required maxlength="20"
                                       placeholder="Enter mobile number"
                                       class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-cyan-500">
                            </div>

                            <div class="sm:col-span-2">
                                <label class="mb-2 block text-sm font-bold text-slate-700">
                                    Email Address
                                </label>
                                <input type="email" name="customer_email" id="customerEmail"
                                       value="{{ old('customer_email') }}"
                                       placeholder="customer@example.com"
                                       class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-cyan-500">
                            </div>

                        </div>

                    </div>
                </div>

                {{-- Product Selection --}}
                <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                    <div class="flex flex-col justify-between gap-3 border-b border-slate-100 px-6 py-5 sm:flex-row sm:items-center">
                        <div>
                            <h2 class="text-lg font-black text-slate-900">
                                Order Products
                            </h2>
                            <p class="mt-1 text-sm text-slate-500">
                                Select products and enter the required quantities.
                            </p>
                        </div>

                        <button type="button" id="addProduct"
                                class="rounded-xl bg-blue-50 px-4 py-2.5 text-sm font-bold text-blue-700 transition hover:bg-blue-100">
                            + Add Product
                        </button>
                    </div>

                    <div class="space-y-4 p-6" id="productRows">

                        <div class="product-row grid grid-cols-1 items-end gap-4 rounded-xl border border-slate-100 bg-slate-50 p-4 sm:grid-cols-12">

                            <div class="sm:col-span-6">
                                <label class="mb-2 block text-xs font-bold text-slate-600">
                                    Product
                                </label>

                                <select name="products[0][product_id]" required
                                        class="product-select w-full rounded-lg border border-slate-200 bg-white px-3 py-3 text-sm outline-none focus:border-cyan-500">

                                    <option value="">Select product</option>

                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}"
                                                data-price="{{ $product->selling_price }}"
                                                data-name="{{ $product->name }}">
                                            {{ $product->name }} ({{ $product->capacity_litres }} L) — ₹{{ number_format((float) $product->selling_price, 2) }}
                                        </option>
                                    @endforeach

                                </select>
                            </div>

                            <div class="sm:col-span-2">
                                <label class="mb-2 block text-xs font-bold text-slate-600">
                                    Quantity
                                </label>
                                <input type="number" name="products[0][quantity]"
                                       min="1" value="1" required
                                       class="quantity-input w-full rounded-lg border border-slate-200 bg-white px-3 py-3 text-sm outline-none focus:border-cyan-500">
                            </div>

                            <div class="sm:col-span-3">
                                <label class="mb-2 block text-xs font-bold text-slate-600">
                                    Line Total
                                </label>
                                <div class="line-total rounded-lg bg-white px-3 py-3 text-sm font-black text-slate-800">
                                    ₹0.00
                                </div>
                            </div>

                            <div class="sm:col-span-1">
                                <button type="button"
                                        class="remove-product flex h-11 w-full items-center justify-center rounded-lg border border-rose-200 bg-white text-lg font-bold text-rose-500 transition hover:bg-rose-50">
                                    ×
                                </button>
                            </div>

                        </div>

                    </div>

                    <div class="border-t border-slate-100 bg-slate-50 px-6 py-4">
                        <p class="text-xs text-slate-500">
                            Product prices are taken from the current selling price. Inventory is not deducted when an order is created.
                        </p>
                    </div>

                </div>

                {{-- Additional Information --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

                    <h2 class="text-lg font-black text-slate-900">
                        Additional Information
                    </h2>

                    <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2">

                        <div>
                            <label class="mb-2 block text-sm font-bold text-slate-700">
                                Expected Pickup Date
                            </label>
                            <input type="date" name="pickup_date"
                                   value="{{ old('pickup_date') }}"
                                   min="{{ now()->toDateString() }}"
                                   class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-cyan-500">
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-bold text-slate-700">
                                Order Discount (₹)
                            </label>
                            <input type="number" name="discount" id="discount"
                                   value="{{ old('discount', 0) }}"
                                   min="0" step="0.01"
                                   class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-cyan-500">
                        </div>

                        <div class="sm:col-span-2">
                            <label class="mb-2 block text-sm font-bold text-slate-700">
                                Order Notes
                            </label>
                            <textarea name="notes" rows="4" maxlength="5000"
                                      placeholder="Enter special instructions or additional details..."
                                      class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-cyan-500">{{ old('notes') }}</textarea>
                        </div>

                    </div>
                </div>

            </div>

            {{-- Order Summary --}}
            <div class="xl:col-span-1">
                <div class="sticky top-6 space-y-5">

                    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                        <div class="bg-gradient-to-r from-slate-900 to-blue-950 px-6 py-6 text-white">
                            <p class="text-sm font-medium text-blue-200">
                                Order Summary
                            </p>
                            <h2 class="mt-2 text-3xl font-black" id="grandTotal">
                                ₹0.00
                            </h2>
                            <p class="mt-1 text-xs text-blue-200">
                                Estimated payable amount
                            </p>
                        </div>

                        <div class="space-y-4 p-6">

                            <div class="flex justify-between text-sm">
                                <span class="text-slate-500">Total Products</span>
                                <span class="font-bold text-slate-900" id="totalProducts">0</span>
                            </div>

                            <div class="flex justify-between text-sm">
                                <span class="text-slate-500">Total Units</span>
                                <span class="font-bold text-slate-900" id="totalUnits">0</span>
                            </div>

                            <div class="flex justify-between text-sm">
                                <span class="text-slate-500">Subtotal</span>
                                <span class="font-bold text-slate-900" id="subtotal">₹0.00</span>
                            </div>

                            <div class="flex justify-between text-sm">
                                <span class="text-slate-500">Discount</span>
                                <span class="font-bold text-emerald-600" id="discountDisplay">− ₹0.00</span>
                            </div>

                            <div class="border-t border-dashed border-slate-200 pt-4">
                                <div class="flex justify-between">
                                    <span class="font-black text-slate-900">Grand Total</span>
                                    <span class="text-xl font-black text-blue-700" id="finalTotal">₹0.00</span>
                                </div>
                            </div>

                            <div class="rounded-xl bg-amber-50 p-4 text-xs leading-5 text-amber-800">
                                <strong>Important:</strong> This creates an order only. Payment recording and inventory deduction will be handled through the Sales and Payments modules.
                            </div>

                        </div>
                    </div>

                    <button type="submit"
                            class="w-full rounded-xl bg-gradient-to-r from-blue-600 to-cyan-500 px-6 py-4 text-sm font-black text-white shadow-lg shadow-blue-500/20 transition hover:-translate-y-0.5 hover:shadow-xl">
                        Create Order →
                    </button>

                    <a href="{{ route('admin.orders.index') }}"
                       class="block w-full rounded-xl border border-slate-200 bg-white px-6 py-3 text-center text-sm font-bold text-slate-600 transition hover:bg-slate-50">
                        Cancel
                    </a>

                </div>
            </div>

        </div>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const productRows = document.getElementById('productRows');
    const addProductButton = document.getElementById('addProduct');
    const customerSelect = document.getElementById('customerSelect');

    let rowIndex = 1;

  const productOptions = {{ Illuminate\Support\Js::from(
    $products->map(function ($product) {
        return [
            'id' => $product->id,
            'name' => $product->name,
            'capacity' => $product->capacity_litres,
            'price' => (float) $product->selling_price,
        ];
    })->values()
) }};

    function formatMoney(amount) {
        return '₹' + amount.toFixed(2);
    }

    function updateSummary() {

        let subtotal = 0;
        let totalUnits = 0;
        let totalProducts = 0;

        document.querySelectorAll('.product-row').forEach(row => {

            const select = row.querySelector('.product-select');
            const quantityInput = row.querySelector('.quantity-input');
            const selectedOption = select.options[select.selectedIndex];

            const quantity = Math.max(1, parseInt(quantityInput.value) || 1);
            const price = selectedOption?.dataset.price
                ? parseFloat(selectedOption.dataset.price)
                : 0;

            const lineTotal = price * quantity;

            row.querySelector('.line-total').textContent = formatMoney(lineTotal);

            if (select.value) {
                subtotal += lineTotal;
                totalUnits += quantity;
                totalProducts++;
            }
        });

        const discount = Math.max(
            0,
            parseFloat(document.getElementById('discount').value) || 0
        );

        const finalTotal = Math.max(0, subtotal - discount);

        document.getElementById('totalProducts').textContent = totalProducts;
        document.getElementById('totalUnits').textContent = totalUnits;
        document.getElementById('subtotal').textContent = formatMoney(subtotal);
        document.getElementById('discountDisplay').textContent = '− ' + formatMoney(discount);
        document.getElementById('grandTotal').textContent = formatMoney(finalTotal);
        document.getElementById('finalTotal').textContent = formatMoney(finalTotal);
    }

    function addProductRow() {

        if (productOptions.length === 0) {
            alert('Please add an active product before creating an order.');
            return;
        }

        const row = document.createElement('div');

        row.className = 'product-row grid grid-cols-1 items-end gap-4 rounded-xl border border-slate-100 bg-slate-50 p-4 sm:grid-cols-12';

        const options = productOptions.map(product => `
            <option value="${product.id}" data-price="${product.price}">
                ${product.name} (${product.capacity} L) — ₹${product.price.toFixed(2)}
            </option>
        `).join('');

        row.innerHTML = `
            <div class="sm:col-span-6">
                <label class="mb-2 block text-xs font-bold text-slate-600">Product</label>
                <select name="products[${rowIndex}][product_id]" required
                        class="product-select w-full rounded-lg border border-slate-200 bg-white px-3 py-3 text-sm outline-none focus:border-cyan-500">
                    <option value="">Select product</option>
                    ${options}
                </select>
            </div>

            <div class="sm:col-span-2">
                <label class="mb-2 block text-xs font-bold text-slate-600">Quantity</label>
                <input type="number" name="products[${rowIndex}][quantity]"
                       min="1" value="1" required
                       class="quantity-input w-full rounded-lg border border-slate-200 bg-white px-3 py-3 text-sm outline-none focus:border-cyan-500">
            </div>

            <div class="sm:col-span-3">
                <label class="mb-2 block text-xs font-bold text-slate-600">Line Total</label>
                <div class="line-total rounded-lg bg-white px-3 py-3 text-sm font-black text-slate-800">₹0.00</div>
            </div>

            <div class="sm:col-span-1">
                <button type="button"
                        class="remove-product flex h-11 w-full items-center justify-center rounded-lg border border-rose-200 bg-white text-lg font-bold text-rose-500 hover:bg-rose-50">
                    ×
                </button>
            </div>
        `;

        productRows.appendChild(row);
        rowIndex++;
        updateSummary();
    }

    addProductButton.addEventListener('click', addProductRow);

    productRows.addEventListener('input', updateSummary);
    productRows.addEventListener('change', updateSummary);

    productRows.addEventListener('click', function (event) {

        const removeButton = event.target.closest('.remove-product');

        if (removeButton) {
            const rows = productRows.querySelectorAll('.product-row');

            if (rows.length > 1) {
                removeButton.closest('.product-row').remove();
                updateSummary();
            } else {
                alert('At least one product row is required.');
            }
        }

    });

    customerSelect.addEventListener('change', function () {

        const option = this.options[this.selectedIndex];

        if (!this.value) {
            document.getElementById('customerName').value = '';
            document.getElementById('customerMobile').value = '';
            document.getElementById('customerEmail').value = '';
            return;
        }

        document.getElementById('customerName').value = option.dataset.name || '';
        document.getElementById('customerMobile').value = option.dataset.mobile || '';
        document.getElementById('customerEmail').value = option.dataset.email || '';
    });

    document.getElementById('discount').addEventListener('input', updateSummary);

    updateSummary();

});
</script>

@endsection

