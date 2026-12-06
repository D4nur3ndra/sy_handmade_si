<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Services\AuditLogService;
use App\Services\PhotoStorageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $products = $query->latest()->paginate(10)->withQueryString();
        $categories = Category::where('type', 'handmade')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create()
    {
        $categories = Category::where('type', 'handmade')->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'estimated_price' => 'required|numeric|min:0',
            'estimated_days' => 'required|integer|min:1',
            'is_available' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'colors' => 'nullable|string',
            'sizes' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $slug = Str::slug($validated['name']);
        $uniqueSlug = $slug;
        $counter = 1;
        while (Product::where('slug', $uniqueSlug)->exists()) {
            $uniqueSlug = "{$slug}-{$counter}";
            $counter++;
        }

        $variationOptions = [];
        if (!empty($validated['colors'])) {
            $variationOptions['colors'] = array_map('trim', explode(',', $validated['colors']));
        }
        if (!empty($validated['sizes'])) {
            $variationOptions['sizes'] = array_map('trim', explode(',', $validated['sizes']));
        }

        $product = Product::create([
            'category_id' => $validated['category_id'],
            'name' => trim($validated['name']),
            'slug' => $uniqueSlug,
            'description' => $validated['description'],
            'estimated_price' => $validated['estimated_price'],
            'estimated_days' => $validated['estimated_days'],
            'is_available' => $request->has('is_available'),
            'is_active' => $request->has('is_active'),
            'photo_path' => null,
            'variation_options' => !empty($variationOptions) ? $variationOptions : null,
            'created_by' => Auth::id(),
        ]);

        if ($request->hasFile('photo')) {
            PhotoStorageService::storeProductPhoto($product, $request->file('photo'));
        }

        AuditLogService::log(Auth::id(), 'create_product', 'Product', $product->id, null, ['name' => $product->name]);

        return redirect()->route('admin.products.index')->with('success', "Produk rajut '{$product->name}' berhasil ditambahkan ke katalog!");
    }

    public function edit(Product $product)
    {
        $categories = Category::where('type', 'handmade')->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'estimated_price' => 'required|numeric|min:0',
            'estimated_days' => 'required|integer|min:1',
            'is_available' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'colors' => 'nullable|string',
            'sizes' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $variationOptions = [];
        if (!empty($validated['colors'])) {
            $variationOptions['colors'] = array_map('trim', explode(',', $validated['colors']));
        }
        if (!empty($validated['sizes'])) {
            $variationOptions['sizes'] = array_map('trim', explode(',', $validated['sizes']));
        }

        $old = $product->toArray();

        $product->update([
            'category_id' => $validated['category_id'],
            'name' => trim($validated['name']),
            'description' => $validated['description'],
            'estimated_price' => $validated['estimated_price'],
            'estimated_days' => $validated['estimated_days'],
            'is_available' => $request->has('is_available'),
            'is_active' => $request->has('is_active'),
            'variation_options' => !empty($variationOptions) ? $variationOptions : null,
        ]);

        if ($request->hasFile('photo')) {
            PhotoStorageService::storeProductPhoto($product, $request->file('photo'));
        }

        AuditLogService::log(Auth::id(), 'update_product', 'Product', $product->id, $old, $product->toArray());

        return redirect()->route('admin.products.index')->with('success', 'Perubahan produk berhasil disimpan.');
    }

    public function toggleStatus(Product $product)
    {
        $product->update(['is_active' => !$product->is_active]);
        $statusText = $product->is_active ? 'diaktifkan' : 'dinonaktifkan';

        AuditLogService::log(Auth::id(), 'toggle_product_status', 'Product', $product->id, null, ['is_active' => $product->is_active]);

        return back()->with('success', "Status produk '{$product->name}' berhasil {$statusText}.");
    }

    public function destroy(Product $product)
    {
        $name = $product->name;
        $id = $product->id;
        $product->delete();

        AuditLogService::log(Auth::id(), 'delete_product', 'Product', $id, null, ['name' => $name]);

        return redirect()->route('admin.products.index')->with('success', "Produk '{$name}' telah dihapus.");
    }
}

