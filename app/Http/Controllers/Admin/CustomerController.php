<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CustomerController extends Controller
{
    /**
     * Display all customers.
     */
    public function index(Request $request)
    {
        $query = Customer::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('customer_code', 'like', "%{$search}%");
            });
        }

        $customers = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.customers', compact('customers'));
    }

    /**
     * Show customer creation form.
     */
    public function create()
    {
        return view('admin.customers', [
            'customers' => Customer::latest()->paginate(10),
            'customer' => null,
        ]);
    }

    /**
     * Store a new customer.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $validated['customer_code'] =
            'CUS-' . now()->format('ymd') . '-' . strtoupper(Str::random(5));

        $validated['is_active'] = true;

        Customer::create($validated);

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Customer added successfully!');
    }

    /**
     * Display individual customer details.
     */
    public function show(Customer $customer)
    {
        return view('admin.customers.show', compact('customer'));
    }

    /**
     * Show customer editing form.
     */
    public function edit(Customer $customer)
    {
        return view('admin.customers', [
            'customers' => Customer::latest()->paginate(10),
            'customer' => $customer,
        ]);
    }

    /**
     * Update customer information.
     */
    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $customer->update($validated);

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Customer updated successfully!');
    }

    /**
     * Deactivate customer instead of permanently deleting.
     */
    public function destroy(Customer $customer)
    {
        $customer->update([
            'is_active' => false,
        ]);

        return redirect()
            ->route('admin.customers.index')
            ->with('success', 'Customer deactivated successfully!');
    }
}
