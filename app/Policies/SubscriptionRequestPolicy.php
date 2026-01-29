<?php

namespace App\Policies;

use App\Models\SubscriptionRequest;
use App\Models\User;

class SubscriptionRequestPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->isSuperAdmin() || $user->isAdmin();
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, SubscriptionRequest $subscriptionRequest): bool
    {
        return $user->isSuperAdmin() || $user->isAdmin() || $subscriptionRequest->user_id === $user->id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return true; // Anyone can request a subscription
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, SubscriptionRequest $subscriptionRequest): bool
    {
        return $user->isSuperAdmin() || $user->isAdmin();
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, SubscriptionRequest $subscriptionRequest): bool
    {
        return $user->isSuperAdmin();
    }
}
