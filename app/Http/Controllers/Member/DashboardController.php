<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();
        $ordersCount = Order::where('customer_user_id', $userId)->count();
        $activeOrdersCount = Order::where('customer_user_id', $userId)->whereNotIn('status', ['COMPLETED', 'CANCELLED'])->count();
        $completedOrdersCount = Order::where('customer_user_id', $userId)->where('status', 'COMPLETED')->count();

        $recentOrders = Order::with('items')
            ->where('customer_user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        return view('member.dashboard', compact(
            'ordersCount',
            'activeOrdersCount',
            'completedOrdersCount',
            'recentOrders'
        ));
    }
}

