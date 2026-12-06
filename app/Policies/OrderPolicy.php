<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isAdmin() || $user->isMember();
    }

    public function view(User $user, Order $order): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        // Member can only view their own order
        return $user->isMember() && $order->customer_user_id === $user->id;
    }

    public function update(User $user, Order $order): bool
    {
        return $user->isAdmin();
    }

    public function cancel(User $user, Order $order): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        // Member can cancel only if still PENDING_CONFIRMATION
        return $user->isMember() &&
            $order->customer_user_id === $user->id &&
            $order->status === 'PENDING_CONFIRMATION';
    }
}

