<?php

namespace App\Http\Controllers\Worker;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Snack;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProductsCount = Product::count();
        $totalSnacksCount = Snack::count();
        $activeProductsCount = Product::where('is_active', true)->count();
        $activeSnacksCount = Snack::where('is_active', true)->count();
        $totalEtalaseActive = $activeProductsCount + $activeSnacksCount;
        $totalEtalaseHidden = ($totalProductsCount + $totalSnacksCount) - $totalEtalaseActive;

        // Recent products (Rajut)
        $recentProducts = Product::with('category')->latest()->take(5)->get();

        // Recent snacks
        $recentSnacks = Snack::with('category')->latest()->take(5)->get();

        return view('worker.dashboard', compact(
            'totalProductsCount',
            'totalSnacksCount',
            'activeProductsCount',
            'activeSnacksCount',
            'totalEtalaseActive',
            'totalEtalaseHidden',
            'recentProducts',
            'recentSnacks'
        ));
    }
}
