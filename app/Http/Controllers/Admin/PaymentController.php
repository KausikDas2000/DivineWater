<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    /**
     * Display payment history.
     */
    public function index(Request $request)
    {
        $query = Payment::with('sale')
            ->latest('payment_date');

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('receipt_number', 'like', "%{$search}%")
                    ->orWhere('reference_number', 'like', "%{$search}%")
                    ->orWhereHas('sale', function ($saleQuery) use ($search) {
                        $saleQuery->where('invoice_number', 'like', "%{$search}%")
                            ->orWhere('customer_name', 'like', "%{$search}%")
                            ->orWhere('customer_mobile', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('method')) {
            $query->where('payment_method', $request->method);
        }

        $payments = $query->paginate(15)->withQueryString();

        $totalCollected = Payment::sum('amount');

        $todayCollected = Payment::whereDate(
            'payment_date',
            today()
        )->sum('amount');

        $totalTransactions = Payment::count();

        $todayTransactions = Payment::whereDate(
            'payment_date',
            today()
        )->count();

        return view('admin.payments.index', compact(
            'payments',
            'totalCollected',
            'todayCollected',
            'totalTransactions',
            'todayTransactions'
        ));
    }

    /**
     * Show payment collection form.
     */
    public function create()
    {
        $sales = Sale::query()
            ->where('status', 'completed')
            ->whereRaw("
                total_amount > (
                    SELECT COALESCE(SUM(payments.amount), 0)
                    FROM payments
                    WHERE payments.sale_id = sales.id
                )
            ")
            ->withSum('payments', 'amount')
            ->latest('sale_date')
            ->get();

        return view('admin.payments.create', compact('sales'));
    }

    /**
     * Store a new payment.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'sale_id' => ['required', 'exists:sales,id'],
            'amount' => ['required', 'numeric', 'gt:0', 'decimal:0,2'],
            'payment_method' => [
                'required',
                'in:cash,upi,bank_transfer,card,other',
            ],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'payment_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $payment = DB::transaction(function () use ($validated) {

            // Lock the sale to prevent simultaneous overpayments.
            $sale = Sale::whereKey($validated['sale_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($sale->status !== 'completed') {
                throw ValidationException::withMessages([
                    'sale_id' => 'Payments can only be collected for completed sales.',
                ]);
            }

            $paidAmount = (float) $sale->payments()->sum('amount');

            $dueAmount = round(
                (float) $sale->total_amount - $paidAmount,
                2
            );

            if ($dueAmount <= 0) {
                throw ValidationException::withMessages([
                    'amount' => 'This sale has already been fully paid.',
                ]);
            }

            if ((float) $validated['amount'] > $dueAmount) {
                throw ValidationException::withMessages([
                    'amount' => 'Payment cannot exceed the outstanding amount of ₹'
                        . number_format($dueAmount, 2),
                ]);
            }

            do {
                $receiptNumber = 'PAY-' . now()->format('Ymd')
                    . '-' . Str::upper(Str::random(6));
            } while (
                Payment::where('receipt_number', $receiptNumber)->exists()
            );

            return Payment::create([
                'sale_id' => $sale->id,
                'receipt_number' => $receiptNumber,
                'amount' => $validated['amount'],
                'payment_method' => $validated['payment_method'],
                'reference_number' => $validated['reference_number'] ?? null,
                'payment_date' => $validated['payment_date'],
                'notes' => $validated['notes'] ?? null,
            ]);
        }, 3);

        return redirect()
            ->route('admin.payments.show', $payment)
            ->with('success', 'Payment recorded successfully!');
    }

    /**
     * Display payment receipt.
     */
    public function show(Payment $payment)
    {
        $payment->load([
            'sale.items',
            'sale.customer',
        ]);

        return view('admin.payments.show', compact('payment'));
    }
}
