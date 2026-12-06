<?php

namespace App\Policies;

use App\Models\ProductSubmission;
use App\Models\User;

class ProductSubmissionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isWorker();
    }

    public function view(User $user, ProductSubmission $submission): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        // Worker can only view their own submissions
        return $user->isWorker() && $submission->worker_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->isWorker();
    }

    public function update(User $user, ProductSubmission $submission): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        // Worker can only edit their own submission if still PENDING_APPROVAL
        return $user->isWorker() &&
            $submission->worker_id === $user->id &&
            $submission->isPending();
    }

    public function delete(User $user, ProductSubmission $submission): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->isWorker() &&
            $submission->worker_id === $user->id &&
            $submission->isPending();
    }

    public function approve(User $user, ProductSubmission $submission): bool
    {
        // Only Admin can approve; Worker can NEVER approve
        return $user->isAdmin();
    }

    public function reject(User $user, ProductSubmission $submission): bool
    {
        // Only Admin can reject; Worker can NEVER reject
        return $user->isAdmin();
    }
}

