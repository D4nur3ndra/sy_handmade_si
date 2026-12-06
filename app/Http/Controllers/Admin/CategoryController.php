<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount(['products', 'snacks'])->latest()->paginate(15);
        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|in:handmade,snack',
            'description' => 'nullable|string|max:500',
        ]);

        $slug = Str::slug($validated['name']);
        $uniqueSlug = $slug;
        $counter = 1;
        while (Category::where('slug', $uniqueSlug)->exists()) {
            $uniqueSlug = "{$slug}-{$counter}";
            $counter++;
        }

        $cat = Category::create([
            'name' => trim($validated['name']),
            'slug' => $uniqueSlug,
            'type' => $validated['type'],
            'description' => $validated['description'] ?? null,
        ]);

        AuditLogService::log(Auth::id(), 'create_category', 'Category', $cat->id, null, ['name' => $cat->name]);

        return back()->with('success', "Kategori '{$cat->name}' berhasil ditambahkan.");
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|in:handmade,snack',
            'description' => 'nullable|string|max:500',
        ]);

        $old = $category->toArray();
        $category->update([
            'name' => trim($validated['name']),
            'type' => $validated['type'],
            'description' => $validated['description'] ?? null,
        ]);

        AuditLogService::log(Auth::id(), 'update_category', 'Category', $category->id, $old, $category->toArray());

        return back()->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Category $category)
    {
        $name = $category->name;
        $id = $category->id;
        $category->delete();

        AuditLogService::log(Auth::id(), 'delete_category', 'Category', $id, null, ['name' => $name]);

        return back()->with('success', "Kategori '{$name}' telah dihapus.");
    }
}

