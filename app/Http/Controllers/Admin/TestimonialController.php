<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TestimonialController extends Controller
{
    public function index()
    {
        $testimonials = Testimonial::latest()->paginate(12);
        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:100',
            'event_type' => 'nullable|string|max:100',
            'content' => 'required|string|max:1000',
            'rating' => 'required|integer|min:1|max:5',
            'is_featured' => 'nullable|boolean',
        ]);

        $testimonial = Testimonial::create([
            'customer_name' => trim($validated['customer_name']),
            'event_type' => $validated['event_type'] ?? null,
            'content' => trim($validated['content']),
            'rating' => $validated['rating'],
            'is_featured' => $request->has('is_featured'),
            'is_approved' => true,
        ]);

        AuditLogService::log(Auth::id(), 'create_testimonial', 'Testimonial', $testimonial->id, null, ['customer_name' => $testimonial->customer_name]);

        return back()->with('success', 'Testimoni pelanggan berhasil ditambahkan.');
    }

    public function toggleFeatured(Testimonial $testimonial)
    {
        $testimonial->update(['is_featured' => !$testimonial->is_featured]);
        return back()->with('success', 'Status unggulan testimoni diperbarui.');
    }

    public function toggleApproval(Testimonial $testimonial)
    {
        $testimonial->update(['is_approved' => !$testimonial->is_approved]);
        return back()->with('success', 'Status publikasi testimoni diperbarui.');
    }

    public function destroy(Testimonial $testimonial)
    {
        $id = $testimonial->id;
        $customer = $testimonial->customer_name;
        $testimonial->delete();

        AuditLogService::log(Auth::id(), 'delete_testimonial', 'Testimonial', $id, null, ['customer' => $customer]);

        return back()->with('success', 'Testimoni berhasil dihapus.');
    }
}

