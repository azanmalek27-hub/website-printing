<?php

namespace App\Policies;

use App\Models\MediaTag;
use App\Models\User;

class MediaTagPolicy
{
    /**
     * Determine jika user boleh lihat semua tags
     */
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole([
            'super-admin', 
            'admin', 
            'marketing', 
            'moderator', 
            'designer', 
            'auditor'
        ]);
    }

    /**
     * Determine jika user boleh lihat tag tertentu
     */
    public function view(User $user, MediaTag $tag): bool
    {
        return $this->viewAny($user);
    }

    /**
     * Determine jika user boleh create tags baru
     */
    public function create(User $user): bool
    {
        return $user->hasAnyRole([
            'super-admin', 
            'admin', 
            'marketing', 
            'moderator', 
            'designer'
        ]);
    }

    /**
     * Determine jika user boleh update tags
     */
    public function update(User $user, ?MediaTag $tag = null): bool
    {
        return $user->hasAnyRole([
            'super-admin', 
            'admin', 
            'marketing'
        ]);
    }

    /**
     * Determine jika user boleh delete tags
     */
    public function delete(User $user, MediaTag $tag): bool
    {
        // Hanya Super Admin, Admin dan Marketing boleh delete tags
        return $user->hasAnyRole([
            'super-admin', 
            'admin', 
            'marketing'
        ]);
    }

    /**
     * Determine jika user boleh bulk update tag usage counts
     */
    public function updateUsageCounts(User $user): bool
    {
        return $user->hasAnyRole(['super-admin', 'admin']);
    }
}