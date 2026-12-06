<?php

namespace App\Http\Controllers\Worker;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Notification;
use App\Models\ProductSubmission;
use App\Models\User;
use App\Services\AuditLogService;
use App\Services\PhotoStorageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class SubmissionController extends Controller
{
    public function index(Request $request)
    {
        $workerId = Auth::id();
        $query = ProductSubmission::with(['category', 'admin'])
            ->where('worker_id', $workerId);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $submissions = $query->latest()->paginate(10)->withQueryString();

        return view('worker.submissions.index', compact('submissions'));
    }

    public function create()
    {
        $categories = Category::all()->groupBy('type');
        return view('worker.submissions.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_type' => 'required|in:handmade,snack',
            'proposed_name' => 'required|string|max:150',
            'proposed_category_id' => 'required|exists:categories,id',
            'proposed_price' => 'required|numeric|min:1',
            'proposed_description' => 'required|string|max:2000',
            'proposed_minimum_quantity' => 'nullable|integer|min:1',
            'proposed_production_time' => 'nullable|string|max:50',
            'photo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'photo.required' => 'Wajib mengunggah foto contoh produk untuk persetujuan Bu Endang.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $submission = ProductSubmission::create([
            'worker_id' => Auth::id(),
            'product_type' => $validated['product_type'],
            'proposed_name' => trim($validated['proposed_name']),
            'proposed_description' => trim($validated['proposed_description']),
            'proposed_category_id' => $validated['proposed_category_id'],
            'proposed_price' => $validated['proposed_price'],
            'proposed_minimum_quantity' => $validated['proposed_minimum_quantity'] ?? null,
            'proposed_production_time' => $validated['proposed_production_time'] ?? null,
            'proposed_photo_path' => null,
            'status' => 'PENDING_APPROVAL',
        ]);

        if ($request->hasFile('photo')) {
            PhotoStorageService::storeSubmissionPhoto($submission, $request->file('photo'));
        }

        // Notify Admin Bu Endang
        $admins = User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            Notification::create([
                'user_id' => $admin->id,
                'title' => 'Pengajuan Produk Baru dari Pekerja',
                'message' => Auth::user()->name . " mengajukan produk baru '{$submission->proposed_name}' untuk di-review.",
                'type' => 'new_product_submission',
                'link' => route('admin.submissions.show', $submission->id),
            ]);
        }

        AuditLogService::log(
            Auth::id(),
            'worker_create_product_submission',
            'ProductSubmission',
            $submission->id,
            null,
            ['name' => $submission->proposed_name, 'type' => $submission->product_type]
        );

        return redirect()->route('worker.submissions.index')->with('success', 'Pengajuan produk baru berhasil dikirim dan sedang menunggu persetujuan Bu Endang.');
    }

    public function show(ProductSubmission $submission)
    {
        $this->authorize('view', $submission);

        $submission->load(['category', 'admin']);
        return view('worker.submissions.show', compact('submission'));
    }

    public function edit(ProductSubmission $submission)
    {
        $this->authorize('update', $submission);

        $categories = Category::all()->groupBy('type');
        return view('worker.submissions.edit', compact('submission', 'categories'));
    }

    public function update(Request $request, ProductSubmission $submission)
    {
        $this->authorize('update', $submission);

        $validated = $request->validate([
            'product_type' => 'required|in:handmade,snack',
            'proposed_name' => 'required|string|max:150',
            'proposed_category_id' => 'required|exists:categories,id',
            'proposed_price' => 'required|numeric|min:1',
            'proposed_description' => 'required|string|max:2000',
            'proposed_minimum_quantity' => 'nullable|integer|min:1',
            'proposed_production_time' => 'nullable|string|max:50',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $old = $submission->toArray();

        $submission->update([
            'product_type' => $validated['product_type'],
            'proposed_name' => trim($validated['proposed_name']),
            'proposed_description' => trim($validated['proposed_description']),
            'proposed_category_id' => $validated['proposed_category_id'],
            'proposed_price' => $validated['proposed_price'],
            'proposed_minimum_quantity' => $validated['proposed_minimum_quantity'] ?? null,
            'proposed_production_time' => $validated['proposed_production_time'] ?? null,
        ]);

        if ($request->hasFile('photo')) {
            PhotoStorageService::storeSubmissionPhoto($submission, $request->file('photo'));
        }

        AuditLogService::log(
            Auth::id(),
            'worker_update_product_submission',
            'ProductSubmission',
            $submission->id,
            $old,
            $submission->toArray()
        );

        return redirect()->route('worker.submissions.show', $submission->id)->with('success', 'Perubahan pengajuan produk berhasil disimpan.');
    }

    public function destroy(ProductSubmission $submission)
    {
        $this->authorize('delete', $submission);

        $name = $submission->proposed_name;
        $id = $submission->id;
        $submission->delete();

        AuditLogService::log(Auth::id(), 'worker_delete_product_submission', 'ProductSubmission', $id, null, ['name' => $name]);

        return redirect()->route('worker.submissions.index')->with('success', "Pengajuan produk '{$name}' telah dibatalkan.");
    }
}

