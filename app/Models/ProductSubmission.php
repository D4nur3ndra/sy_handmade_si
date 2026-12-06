<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductSubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'worker_id',
        'product_type',
        'proposed_name',
        'proposed_description',
        'proposed_category_id',
        'proposed_price',
        'proposed_minimum_quantity',
        'proposed_production_time',
        'proposed_photo_path',
        'proposed_photo_mime',
        'status',
        'admin_id',
        'rejection_reason',
        'reviewed_at',
    ];

    protected $casts = [
        'proposed_price' => 'decimal:2',
        'proposed_minimum_quantity' => 'integer',
        'reviewed_at' => 'datetime',
    ];

    public function worker()
    {
        return $this->belongsTo(User::class, 'worker_id');
    }

    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'proposed_category_id');
    }

    public function product()
    {
        return $this->hasOne(Product::class, 'submission_id');
    }

    public function snack()
    {
        return $this->hasOne(Snack::class, 'submission_id');
    }

    public function isPending(): bool
    {
        return $this->status === 'PENDING_APPROVAL';
    }

    public function isApproved(): bool
    {
        return $this->status === 'APPROVED';
    }

    public function isRejected(): bool
    {
        return $this->status === 'REJECTED';
    }

    public function getFormattedPriceAttribute(): string
    {
        return 'Rp ' . number_format($this->proposed_price, 0, ',', '.');
    }

    public function getPhotoUrlAttribute(): string
    {
        if ($this->proposed_photo_path) {
            return asset($this->proposed_photo_path);
        }
        return asset('images/logo.png');
    }
}
