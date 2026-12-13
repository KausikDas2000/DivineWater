<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Inventory;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Sale;

class DashboardController extends Controller
{
    public function index()
    {
        // Today's sales
        $todaySales = Sale::where('status', 'completed')
            ->whereDate('sale_date', today())
            ->sum('total_amount');

        // Total revenue
        $totalRevenue = Sale::where('status', 'completed')
            ->sum('total_amount');

        // Today's payments
        $todayPayments = Payment::whereDate('payment_date', today())
            ->sum('amount');

        // Total payments collected
        $totalCollected = Payment::sum('amount');

        // Outstanding balances across all completed sales
        $outstandingSales = Sale::where('status', 'completed')
            ->withSum('payments', 'amount')
            ->get();

        $totalOutstanding = $outstandingSales->sum(function ($sale) {
            $paid = (float) ($sale->payments_sum_amount ?? 0);

            return max(
                0,
                round((float) $sale->total_amount - $paid, 2)
            );
        });

        // Basic counts
        $totalSales = Sale::where('status', 'completed')->count();

        $totalCustomers = Customer::count();

        $totalProducts = Product::count();

        $pendingOrders = Order::whereIn('status', [
            'pending',
            'confirmed',
            'ready',
        ])->count();

        // Inventory
        $lowStockCount = Inventory::whereColumn(
            'quantity_on_hand',
            '<=',
            'low_stock_threshold'
        )->count();

        // Expenses module will be connected later
        $totalExpenses = 0;

        // Recent completed sales
        $recentSales = Sale::where('status', 'completed')
            ->withSum('payments', 'amount')
            ->latest('sale_date')
            ->limit(8)
            ->get();

        return view('admin.dashboard', compact(
            'todaySales',
            'totalRevenue',
            'todayPayments',
            'totalCollected',
            'totalOutstanding',
            'totalSales',
            'totalCustomers',
            'totalProducts',
            'pendingOrders',
            'lowStockCount',
            'totalExpenses',
            'recentSales'
        ));
    }
}
