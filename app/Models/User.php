<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Mass assignable attributes.
     * Note: 'role' and 'is_active' are guarded from public registration/profile updates.
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'google_id',
        'avatar_path',
        'email_verified_at',
        'profile_photo_mime',
        'profile_photo_name',
    ];

    /**
     * Hidden attributes for serialization.
     * 'profile_photo' BLOB is explicitly hidden to prevent memory exhaustion and accidental exposure.
     */
    protected $hidden = [
        'password',
        'remember_token',
        'profile_photo',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
    ];

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isWorker(): bool
    {
        return $this->role === 'worker';
    }

    public function isMember(): bool
    {
        return $this->role === 'member';
    }

    public function hasProfilePhoto(): bool
    {
        return !empty($this->profile_photo_mime);
    }

    public function getAvatarUrlAttribute(): string
    {
        if ($this->avatar_path) {
            return asset($this->avatar_path);
        }
        if ($this->hasProfilePhoto()) {
            return route('profile.photo', ['user' => $this->id]);
        }
        // Fallback default avatar with user initials
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=1768B5&color=ffffff&bold=true';
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'customer_user_id');
    }

    public function workerTasks()
    {
        return $this->hasMany(WorkerTask::class, 'worker_id');
    }

    public function productSubmissions()
    {
        return $this->hasMany(ProductSubmission::class, 'worker_id');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class)->orderBy('created_at', 'desc');
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }
}
