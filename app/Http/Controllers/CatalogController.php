<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Snack;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function handmadeIndex(Request $request)
    {
        $categories = Category::where('type', 'handmade')->get();
        $query = Product::with('category')->where('is_active', true);

        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->sort === 'price_asc') {
            $query->orderBy('estimated_price', 'asc');
        } elseif ($request->sort === 'price_desc') {
            $query->orderBy('estimated_price', 'desc');
        } else {
            $query->latest();
        }

        $products = $query->paginate(9)->withQueryString();

        return view('frontend.catalog.handmade-index', compact('products', 'categories'));
    }

    public function handmadeShow(string $slug)
    {
        $product = Product::with('category')->where('slug', $slug)->where('is_active', true)->firstOrFail();
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->take(3)
            ->get();

        return view('frontend.catalog.handmade-show', compact('product', 'relatedProducts'));
    }

    public function snackIndex(Request $request)
    {
        $categories = Category::where('type', 'snack')->get();
        $query = Snack::with('category')->where('is_active', true);

        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->sort === 'price_asc') {
            $query->orderBy('estimated_price', 'asc');
        } elseif ($request->sort === 'price_desc') {
            $query->orderBy('estimated_price', 'desc');
        } else {
            $query->latest();
        }

        $snacks = $query->paginate(9)->withQueryString();

        return view('frontend.catalog.snack-index', compact('snacks', 'categories'));
    }

    public function snackShow(string $slug)
    {
        $snack = Snack::with('category')->where('slug', $slug)->where('is_active', true)->firstOrFail();
        $relatedSnacks = Snack::where('category_id', $snack->category_id)
            ->where('id', '!=', $snack->id)
            ->where('is_active', true)
            ->take(3)
            ->get();

        return view('frontend.catalog.snack-show', compact('snack', 'relatedSnacks'));
    }
}

