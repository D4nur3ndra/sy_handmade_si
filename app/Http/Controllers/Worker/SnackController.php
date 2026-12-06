<?php

namespace App\Http\Controllers\Worker;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Snack;
use App\Services\AuditLogService;
use App\Services\PhotoStorageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SnackController extends Controller
{
    public function index(Request $request)
    {
        $query = Snack::with('category');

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

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        $snacks = $query->latest()->paginate(10)->withQueryString();
        $categories = Category::where('type', 'snack')->get();

        return view('worker.snacks.index', compact('snacks', 'categories'));
    }

    public function create()
    {
        $categories = Category::where('type', 'snack')->get();
        return view('worker.snacks.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'estimated_price' => 'required|numeric|min:0',
            'min_quantity' => 'required|integer|min:1',
            'is_available' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'photo' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $slug = Str::slug($validated['name']);
        $uniqueSlug = $slug;
        $counter = 1;
        while (Snack::where('slug', $uniqueSlug)->exists()) {
            $uniqueSlug = "{$slug}-{$counter}";
            $counter++;
        }

        // Langsung terupload di etalase tanpa harus konfirmasi admin
        $snack = Snack::create([
            'category_id' => $validated['category_id'],
            'name' => trim($validated['name']),
            'slug' => $uniqueSlug,
            'description' => $validated['description'],
            'estimated_price' => $validated['estimated_price'],
            'min_quantity' => $validated['min_quantity'],
            'is_available' => $request->has('is_available'),
            'is_active' => $request->has('is_active'), // default checked = langsung aktif di etalase
            'photo_path' => null,
            'created_by' => Auth::id(),
        ]);

        if ($request->hasFile('photo')) {
            PhotoStorageService::storeSnackPhoto($snack, $request->file('photo'));
        }

        AuditLogService::log(
            Auth::id(),
            'worker_upload_snack_direct',
            'Snack',
            $snack->id,
            null,
            ['name' => $snack->name, 'worker' => Auth::user()->name]
        );

        return redirect()->route('worker.snacks.index')->with(
            'success',
            "Produk snack catering '{$snack->name}' berhasil diunggah langsung dan aktif di etalase!"
        );
    }

    public function edit(Snack $snack)
    {
        $categories = Category::where('type', 'snack')->get();
        return view('worker.snacks.edit', compact('snack', 'categories'));
    }

    public function update(Request $request, Snack $snack)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'category_id' => 'required|exists:categories,id',
            'description' => 'required|string',
            'estimated_price' => 'required|numeric|min:0',
            'min_quantity' => 'required|integer|min:1',
            'is_available' => 'nullable|boolean',
            'is_active' => 'nullable|boolean',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $old = $snack->toArray();

        $snack->update([
            'category_id' => $validated['category_id'],
            'name' => trim($validated['name']),
            'description' => $validated['description'],
            'estimated_price' => $validated['estimated_price'],
            'min_quantity' => $validated['min_quantity'],
            'is_available' => $request->has('is_available'),
            'is_active' => $request->has('is_active'),
        ]);

        if ($request->hasFile('photo')) {
            PhotoStorageService::storeSnackPhoto($snack, $request->file('photo'));
        }

        AuditLogService::log(
            Auth::id(),
            'worker_update_snack',
            'Snack',
            $snack->id,
            $old,
            $snack->toArray()
        );

        return redirect()->route('worker.snacks.index')->with('success', "Perubahan snack catering '{$snack->name}' berhasil disimpan.");
    }

    public function toggleStatus(Snack $snack)
    {
        $snack->update(['is_active' => !$snack->is_active]);
        $statusText = $snack->is_active ? 'ditampilkan di etalase' : 'disembunyikan dari etalase';

        AuditLogService::log(
            Auth::id(),
            'worker_toggle_snack_etalase',
            'Snack',
            $snack->id,
            null,
            ['is_active' => $snack->is_active]
        );

        return back()->with('success', "Snack '{$snack->name}' berhasil {$statusText}.");
    }

    public function destroy(Snack $snack)
    {
        $name = $snack->name;
        $id = $snack->id;
        $snack->delete();

        AuditLogService::log(
            Auth::id(),
            'worker_delete_snack',
            'Snack',
            $id,
            null,
            ['name' => $name]
        );

        return redirect()->route('worker.snacks.index')->with('success', "Snack '{$name}' telah dihapus.");
    }
}
