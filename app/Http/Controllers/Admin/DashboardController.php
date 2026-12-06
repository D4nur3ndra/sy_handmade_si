<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Snack;
use App\Models\User;
use App\Services\AccountingService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalOrders = Order::count();
        $pendingOrders = Order::where('status', 'PENDING_CONFIRMATION')->count();
        $inProductionOrders = Order::where('status', 'IN_PRODUCTION')->count();
        $completedOrders = Order::where('status', 'COMPLETED')->count();

        $totalProducts = Product::count();
        $totalSnacks = Snack::count();
        $totalCatalog = $totalProducts + $totalSnacks;


        $totalMembers = User::where('role', 'member')->count();
        $totalWorkers = User::where('role', 'worker')->count();

        // Revenue actually received (from payments table)
        $totalRevenueReceived = (float) Payment::sum('amount');

        // Profit and loss for current year/month
        $financials = AccountingService::getProfitAndLoss(
            now()->startOfMonth()->format('Y-m-d'),
            now()->endOfMonth()->format('Y-m-d')
        );

        $recentOrders = Order::with('customer')->latest()->take(5)->get();
        $recentActivities = AuditLog::with('user')->latest()->take(6)->get();

        // Monthly revenue & order count for last 6 months (for Chart.js)
        $months = [];
        $revenueData = [];
        $ordersData = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $monthKey = $date->format('Y-m');
            $months[] = $date->translatedFormat('M Y');

            $rev = (float) Payment::whereYear('payment_date', $date->year)
                ->whereMonth('payment_date', $date->month)
                ->sum('amount');
            $revenueData[] = $rev;

            $ord = Order::whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
            $ordersData[] = $ord;
        }

        return view('admin.dashboard', compact(
            'totalOrders',
            'pendingOrders',
            'inProductionOrders',
            'completedOrders',
            'totalCatalog',
            'totalMembers',
            'totalWorkers',
            'totalRevenueReceived',
            'financials',
            'recentOrders',
            'recentActivities',
            'months',
            'revenueData',
            'ordersData'
        ));
    }
}

