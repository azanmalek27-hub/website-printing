<?php

namespace App\Policies;

use App\Models\MediaCollection;
use App\Models\User;

class MediaCollectionPolicy
{
    /**
     * Determine jika user boleh lihat semua collections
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
     * Determine jika user boleh lihat collection tertentu
     */
    public function view(User $user, MediaCollection $collection): bool
    {
        // Semua role yang ada akses ke media library boleh view
        if ($user->hasAnyRole([
            'super-admin', 
            'admin', 
            'marketing', 
            'moderator', 
            'designer', 
            'auditor'
        ])) {
            return true;
        }

        // Creator boleh view collection mereka sendiri
        return $collection->created_by === $user->id;
    }

    /**
     * Determine jika user boleh create collection baru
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
     * Determine jika user boleh update collection
     */
    public function update(User $user, MediaCollection $collection): bool
    {
        // Super Admin, Admin dan Marketing boleh edit semua
        if ($user->hasAnyRole(['super-admin', 'admin', 'marketing'])) {
            return true;
        }

        // Moderator dan Designer boleh edit collection mereka sendiri
        if ($user->hasAnyRole(['moderator', 'designer'])) {
            return $collection->created_by === $user->id;
        }

        return false;
    }

    /**
     * Determine jika user boleh delete collection
     */
    public function delete(User $user, MediaCollection $collection): bool
    {
        // Auditor tidak boleh delete
        if ($user->hasRole('auditor')) {
            return false;
        }

        // Super Admin, Admin dan Marketing boleh delete
        if ($user->hasAnyRole(['super-admin', 'admin', 'marketing'])) {
            return true;
        }

        // Creator boleh delete collection kosong mereka sendiri
        if ($collection->created_by === $user->id) {
            return $collection->getMediaCount() === 0;
        }

        return false;
    }

    /**
     * Determine jika user boleh add/remove media dari collection
     */
    public function manageMedia(User $user, MediaCollection $collection): bool
    {
        return $this->update($user, $collection);
    }
}