<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'estimated_price',
        'estimated_days',
        'is_available',
        'is_active',
        'photo_path',
        'variation_options',
        'created_by',
        'submission_id',
    ];

    protected $casts = [
        'estimated_price' => 'decimal:2',
        'is_available' => 'boolean',
        'is_active' => 'boolean',
        'variation_options' => 'array',
        'estimated_days' => 'integer',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function submission()
    {
        return $this->belongsTo(ProductSubmission::class, 'submission_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getFormattedPriceAttribute(): string
    {
        if ($this->estimated_price <= 0) {
            return 'Konsultasi / Sesuai Permintaan';
        }
        return 'Rp ' . number_format($this->estimated_price, 0, ',', '.');
    }

    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo_path) {
            return asset($this->photo_path);
        }
        return asset('images/logo.png');
    }
}
