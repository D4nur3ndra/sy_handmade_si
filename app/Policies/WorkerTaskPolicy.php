<?php

namespace App\Policies;

use App\Models\WorkerTask;
use App\Models\User;

class WorkerTaskPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isWorker();
    }

    public function view(User $user, WorkerTask $task): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isWorker() && $task->worker_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, WorkerTask $task): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        // Worker can only update their own assigned task
        return $user->isWorker() && $task->worker_id === $user->id;
    }

    public function delete(User $user, WorkerTask $task): bool
    {
        return $user->isAdmin();
    }
}

