<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\PhotoStorageService;
use App\Services\AuditLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    /**
     * Display edit profile page.
     */
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    /**
     * Update basic profile info (name, email, phone).
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => ['required', 'email', 'max:150', Rule::unique('users')->ignore($user->id)],
            'phone' => ['required', 'string', 'max:20', 'regex:/^(\+62|62|0)[0-9]{8,15}$/'],
        ], [
            'email.unique' => 'Email ini sudah digunakan oleh akun lain.',
            'phone.regex' => 'Format nomor WhatsApp/HP tidak valid.',
        ]);

        $oldValues = [
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
        ];

        // Never allow role modification via profile update
        $user->update([
            'name' => trim($validated['name']),
            'email' => trim($validated['email']),
            'phone' => trim($validated['phone']),
        ]);

        AuditLogService::log(
            $user->id,
            'update_profile',
            'User',
            $user->id,
            $oldValues,
            $validated
        );

        return back()->with('success', 'Informasi profil berhasil diperbarui.');
    }

    /**
     * Upload / Change profile photo (stored directly as MySQL LONGBLOB).
     */
    public function updatePhoto(Request $request)
    {
        $request->validate([
            'photo' => 'required|file|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'photo.required' => 'Silakan pilih file foto terlebih dahulu.',
            'photo.mimes' => 'Format foto hanya boleh JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 5 MB.',
        ]);

        try {
            $user = Auth::user();
            PhotoStorageService::storeAvatar($user, $request->file('photo'));
            return back()->with('success', 'Foto profil berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    /**
     * Remove profile photo.
     */
    public function deletePhoto()
    {
        $user = Auth::user();
        if ($user->avatar_path && file_exists(public_path($user->avatar_path))) {
            @unlink(public_path($user->avatar_path));
        }
        $user->update([
            'avatar_path' => null,
            'profile_photo' => null,
            'profile_photo_mime' => null,
            'profile_photo_name' => null,
        ]);
        return back()->with('success', 'Foto profil berhasil dihapus.');
    }

    /**
     * Stream binary photo from database with security headers.
     */
    public function photo(User $user)
    {
        // Photos can be viewed by the user, admin, or public avatar if needed
        return PhotoStorageService::streamProfilePhoto($user->id);
    }

    /**
     * Change password.
     */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => 'required|string',
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'password.min' => 'Password minimal 8 karakter dengan kombinasi huruf dan angka.',
        ]);

        if (!Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini tidak sesuai.']);
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        AuditLogService::log(
            $user->id,
            'change_password',
            'User',
            $user->id,
            null,
            ['status' => 'password_updated']
        );

        return back()->with('success', 'Password berhasil diubah. Gunakan password baru saat login berikutnya.');
    }
}

