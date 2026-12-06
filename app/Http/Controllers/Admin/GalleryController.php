<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Services\AuditLogService;
use App\Services\PhotoStorageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::latest()->paginate(12);
        return view('admin.galleries.index', compact('galleries'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:150',
            'category_type' => 'required|in:handmade,snack,event',
            'description' => 'nullable|string|max:500',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $gallery = Gallery::create([
            'title' => trim($validated['title']),
            'category_type' => $validated['category_type'],
            'description' => $validated['description'] ?? null,
            'image_path' => '',
            'is_active' => true,
        ]);

        PhotoStorageService::storeGalleryPhoto($gallery, $request->file('image'));

        AuditLogService::log(Auth::id(), 'create_gallery', 'Gallery', $gallery->id, null, ['title' => $gallery->title]);

        return back()->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function toggleStatus(Gallery $gallery)
    {
        $gallery->update(['is_active' => !$gallery->is_active]);
        return back()->with('success', 'Status galeri diperbarui.');
    }

    public function destroy(Gallery $gallery)
    {
        $id = $gallery->id;
        $title = $gallery->title;
        $gallery->delete();

        AuditLogService::log(Auth::id(), 'delete_gallery', 'Gallery', $id, null, ['title' => $title]);

        return back()->with('success', 'Foto galeri berhasil dihapus.');
    }
}

