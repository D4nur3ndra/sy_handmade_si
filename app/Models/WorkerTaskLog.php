<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkerTaskLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'worker_task_id',
        'user_id',
        'action',
        'notes',
    ];

    public function task()
    {
        return $this->belongsTo(WorkerTask::class, 'worker_task_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

