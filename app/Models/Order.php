<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'customer_user_id',
        'guest_tracking_token_hash',
        'customer_name',
        'customer_phone',
        'customer_email',
        'requested_date',
        'approved_date',
        'pickup_time',
        'estimated_total',
        'final_total',
        'status',
        'cancellation_reason',
        'notes',
    ];

    protected $casts = [
        'requested_date' => 'date',
        'approved_date' => 'date',
        'estimated_total' => 'decimal:2',
        'final_total' => 'decimal:2',
    ];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_user_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function attachments()
    {
        return $this->hasMany(OrderAttachment::class);
    }

    public function tasks()
    {
        return $this->hasMany(WorkerTask::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function getEffectiveTotalAttribute(): float
    {
        return (float) ($this->final_total !== null ? $this->final_total : $this->estimated_total);
    }

    public function getFormattedTotalAttribute(): string
    {
        return 'Rp ' . number_format($this->effective_total, 0, ',', '.');
    }

    public function getTotalPaidAttribute(): float
    {
        return (float) $this->payments()->sum('amount');
    }

    public function getRemainingPaymentAttribute(): float
    {
        return max(0, $this->effective_total - $this->total_paid);
    }

    public function isFullyPaid(): bool
    {
        return $this->total_paid >= $this->effective_total && $this->effective_total > 0;
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'PENDING_CONFIRMATION' => 'Menunggu Konfirmasi Admin',
            'WAITING_CUSTOMER_APPROVAL' => 'Menunggu Persetujuan Pelanggan',
            'CONFIRMED' => 'Terkonfirmasi & Dijadwalkan',
            'IN_PRODUCTION' => 'Sedang Diproduksi',
            'READY_FOR_PICKUP' => 'Siap Diambil (Pickup)',
            'COMPLETED' => 'Selesai',
            'CANCELLED' => 'Dibatalkan',
            default => $this->status,
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'PENDING_CONFIRMATION' => 'bg-amber-100 text-amber-800 border-amber-300',
            'WAITING_CUSTOMER_APPROVAL' => 'bg-purple-100 text-purple-800 border-purple-300',
            'CONFIRMED' => 'bg-blue-100 text-blue-800 border-blue-300',
            'IN_PRODUCTION' => 'bg-sky-100 text-sky-800 border-sky-300',
            'READY_FOR_PICKUP' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
            'COMPLETED' => 'bg-slate-100 text-slate-800 border-slate-300',
            'CANCELLED' => 'bg-rose-100 text-rose-800 border-rose-300',
            default => 'bg-gray-100 text-gray-800 border-gray-300',
        };
    }
}

