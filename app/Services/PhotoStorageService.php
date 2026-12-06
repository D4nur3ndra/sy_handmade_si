<?php

namespace App\Services;

use App\Models\Gallery;
use App\Models\Product;
use App\Models\ProductSubmission;
use App\Models\Snack;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class PhotoStorageService
{
    protected static array $allowedExtensions = [
        'jpg',
        'jpeg',
        'png',
        'webp',
    ];

    /**
     * Validate an uploaded image file.
     */
    public static function validateImageFile(UploadedFile $file, int $maxBytes = 5242880): void
    {
        if ($file->getSize() > $maxBytes) {
            throw new \InvalidArgumentException('Ukuran foto melebihi batas maksimal (' . round($maxBytes / 1048576) . ' MB).');
        }

        $ext = strtolower($file->getClientOriginalExtension());
        if (!in_array($ext, static::$allowedExtensions, true)) {
            throw new \InvalidArgumentException('Format file hanya boleh JPG, JPEG, PNG, atau WEBP.');
        }

        $imageInfo = @getimagesize($file->getRealPath());
        if ($imageInfo === false) {
            throw new \InvalidArgumentException('File yang diunggah bukan file gambar valid.');
        }
    }

    /**
     * Store uploaded file into public/uploads/{subfolder} and return relative path.
     */
    public static function uploadFile(UploadedFile $file, string $subfolder): string
    {
        static::validateImageFile($file);

        $destDir = public_path('uploads/' . trim($subfolder, '/'));
        if (!file_exists($destDir)) {
            @mkdir($destDir, 0755, true);
        }

        $extension = $file->getClientOriginalExtension();
        $fileName = time() . '_' . Str::random(8) . '.' . $extension;
        $file->move($destDir, $fileName);

        return 'uploads/' . trim($subfolder, '/') . '/' . $fileName;
    }

    /**
     * Store avatar photo for user.
     */
    public static function storeAvatar(User $user, UploadedFile $file): string
    {
        $path = static::uploadFile($file, 'avatars');
        $user->update(['avatar_path' => $path]);
        return $path;
    }

    /**
     * Store product photo.
     */
    public static function storeProductPhoto(Product $product, UploadedFile $file): string
    {
        $path = static::uploadFile($file, 'products');
        $product->update(['photo_path' => $path]);
        return $path;
    }

    /**
     * Store snack photo.
     */
    public static function storeSnackPhoto(Snack $snack, UploadedFile $file): string
    {
        $path = static::uploadFile($file, 'snacks');
        $snack->update(['photo_path' => $path]);
        return $path;
    }

    /**
     * Store gallery photo.
     */
    public static function storeGalleryPhoto(Gallery $gallery, UploadedFile $file): string
    {
        $path = static::uploadFile($file, 'gallery');
        $gallery->update(['image_path' => $path]);
        return $path;
    }

    /**
     * Store submission photo from worker.
     */
    public static function storeSubmissionPhoto(ProductSubmission $submission, UploadedFile $file): string
    {
        $path = static::uploadFile($file, 'submissions');
        $submission->update([
            'proposed_photo_path' => $path,
            'proposed_photo_mime' => $file->getClientMimeType(),
        ]);
        return $path;
    }
}
