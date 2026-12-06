<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkerTask extends Model
{
    use HasFactory;

    protected $fillable = [
        'worker_id',
        'order_id',
        'order_item_id',
        'title',
        'description',
        'quantity',
        'start_date',
        'deadline',
        'status',
        'progress_percent',
        'progress_notes',
        'completed_at',
    ];

    protected $casts = [
        'start_date' => 'date',
        'deadline' => 'datetime',
        'completed_at' => 'datetime',
        'progress_percent' => 'integer',
        'quantity' => 'integer',
    ];

    public function worker()
    {
        return $this->belongsTo(User::class, 'worker_id');
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function orderItem()
    {
        return $this->belongsTo(OrderItem::class);
    }

    public function logs()
    {
        return $this->hasMany(WorkerTaskLog::class)->orderBy('created_at', 'desc');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'ASSIGNED' => 'Ditugaskan',
            'IN_PROGRESS' => 'Sedang Dikerjakan',
            'COMPLETED' => 'Selesai',
            default => $this->status,
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'ASSIGNED' => 'bg-amber-100 text-amber-800 border-amber-300',
            'IN_PROGRESS' => 'bg-sky-100 text-sky-800 border-sky-300',
            'COMPLETED' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
            default => 'bg-gray-100 text-gray-800 border-gray-300',
        };
    }
}

