<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ReportController extends Controller
{
    /**
     * Display business reports.
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $from = !empty($validated['from'])
            ? Carbon::parse($validated['from'])->startOfDay()
            : now()->startOfMonth();

        $to = !empty($validated['to'])
            ? Carbon::parse($validated['to'])->endOfDay()
            : now()->endOfDay();

        // Sales within selected period
        $salesQuery = Sale::where('status', 'completed')
            ->whereBetween('sale_date', [$from, $to]);

        $totalSales = (clone $salesQuery)->count();

        $totalRevenue = (clone $salesQuery)->sum('total_amount');

        $totalDiscount = (clone $salesQuery)->sum('discount');

        // Payments received within selected period
        $paymentsQuery = Payment::whereBetween(
            'payment_date',
            [$from, $to]
        );

        $totalCollected = (clone $paymentsQuery)->sum('amount');

        $totalTransactions = (clone $paymentsQuery)->count();

        // Outstanding balance on sales created in selected period.
        $outstandingSales = Sale::where('status', 'completed')
            ->whereBetween('sale_date', [$from, $to])
            ->withSum('payments', 'amount')
            ->get();

        $totalOutstanding = $outstandingSales->sum(function ($sale) {
            $paid = (float) ($sale->payments_sum_amount ?? 0);

            return max(
                0,
                round((float) $sale->total_amount - $paid, 2)
            );
        });

        // Payment method breakdown
        $paymentMethods = (clone $paymentsQuery)
            ->selectRaw('payment_method, COUNT(*) as transactions, SUM(amount) as total')
            ->groupBy('payment_method')
            ->orderByDesc('total')
            ->get();

        // Top-selling products
        $topProducts = SaleItem::query()
            ->selectRaw('
                product_id,
                product_name,
                SUM(quantity) as total_quantity,
                SUM(line_total) as total_revenue
            ')
            ->whereHas('sale', function ($query) use ($from, $to) {
                $query->where('status', 'completed')
                    ->whereBetween('sale_date', [$from, $to]);
            })
            ->groupBy('product_id', 'product_name')
            ->orderByDesc('total_quantity')
            ->limit(10)
            ->get();

        // Recent sales
        $recentSales = (clone $salesQuery)
            ->withSum('payments', 'amount')
            ->with('items')
            ->latest('sale_date')
            ->limit(10)
            ->get();

        return view('admin.reports.index', compact(
            'from',
            'to',
            'totalSales',
            'totalRevenue',
            'totalDiscount',
            'totalCollected',
            'totalTransactions',
            'totalOutstanding',
            'paymentMethods',
            'topProducts',
            'recentSales'
        ));
    }
}
