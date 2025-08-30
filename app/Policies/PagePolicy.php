<?php

namespace App\Policies;

use App\Models\User;
use App\Models\PageStatus;
use Illuminate\Auth\Access\Response;

class PagePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can('manage-pages');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, PageStatus $page): bool
    {
        return $user->can('manage-pages');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can('manage-pages');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, PageStatus $page): bool
    {
        return $user->can('manage-pages');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, PageStatus $page): bool
    {
        return $user->can('manage-pages');
    }

    /**
     * Determine whether the user can manage pages (bulk actions).
     */
    public function manage(User $user): bool
    {
        return $user->can('manage-pages');
    }

    /**
     * Determine whether the user can perform batch actions.
     */
    public function batchActions(User $user): bool
    {
        return $user->can('manage-pages');
    }
}