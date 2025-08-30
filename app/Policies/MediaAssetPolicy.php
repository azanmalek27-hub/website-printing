<?php

namespace App\Policies;

use App\Models\MediaAsset;
use App\Models\User;

class MediaAssetPolicy
{
    /**
     * Determine jika user boleh lihat senarai media assets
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
     * Determine jika user boleh lihat media asset tertentu
     */
    public function view(User $user, MediaAsset $mediaAsset): bool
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

        // Creator boleh view media mereka sendiri
        return $mediaAsset->created_by === $user->id;
    }

    /**
     * Determine jika user boleh create media assets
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
     * Determine jika user boleh update media asset
     */
    public function update(User $user, MediaAsset $mediaAsset): bool
    {
        // Super Admin dan Admin boleh edit semua
        if ($user->hasAnyRole(['super-admin', 'admin'])) {
            return true;
        }

        // Marketing boleh edit semua media
        if ($user->hasRole('marketing')) {
            return true;
        }

        // Moderator dan Designer boleh edit tapi tidak boleh delete
        if ($user->hasAnyRole(['moderator', 'designer'])) {
            return true;
        }

        // Creator boleh edit media mereka sendiri
        return $mediaAsset->created_by === $user->id;
    }

    /**
     * Determine jika user boleh delete media asset (soft delete)
     */
    public function delete(User $user, MediaAsset $mediaAsset): bool
    {
        // Auditor tidak boleh delete
        if ($user->hasRole('auditor')) {
            return false;
        }

        // Moderator dan Designer tidak boleh delete
        if ($user->hasAnyRole(['moderator', 'designer'])) {
            return false;
        }

        // Super Admin dan Admin boleh delete semua
        if ($user->hasAnyRole(['super-admin', 'admin'])) {
            return true;
        }

        // Marketing boleh delete media
        if ($user->hasRole('marketing')) {
            return true;
        }

        // Creator boleh delete media mereka sendiri jika tidak digunakan
        if ($mediaAsset->created_by === $user->id) {
            return $mediaAsset->getUsageCount() === 0;
        }

        return false;
    }

    /**
     * Determine jika user boleh force delete media asset (permanent delete)
     */
    public function forceDelete(User $user, MediaAsset $mediaAsset): bool
    {
        // Hanya Super Admin boleh force delete
        return $user->hasRole('super-admin');
    }

    /**
     * Determine jika user boleh restore media asset yang di-soft delete
     */
    public function restore(User $user, MediaAsset $mediaAsset): bool
    {
        return $user->hasAnyRole(['super-admin', 'admin']);
    }

    /**
     * Determine jika user boleh attach media ke entities
     */
    public function attach(User $user): bool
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
     * Determine jika user boleh detach media dari entities
     */
    public function detach(User $user): bool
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
     * Determine jika user boleh replace media files
     */
    public function replace(User $user, MediaAsset $mediaAsset): bool
    {
        // Same logic sebagai update, tapi lebih restrictive
        if ($user->hasAnyRole(['super-admin', 'admin', 'marketing'])) {
            return true;
        }

        // Moderator dan Designer boleh replace jika mereka creator
        if ($user->hasAnyRole(['moderator', 'designer'])) {
            return $mediaAsset->created_by === $user->id;
        }

        return false;
    }

    /**
     * Determine jika user boleh rollback media versions
     */
    public function rollback(User $user, MediaAsset $mediaAsset): bool
    {
        // Hanya Super Admin, Admin dan Marketing boleh rollback
        return $user->hasAnyRole(['super-admin', 'admin', 'marketing']);
    }

    /**
     * Determine jika user boleh download original files
     */
    public function download(User $user, MediaAsset $mediaAsset): bool
    {
        // Semua yang boleh view boleh download
        return $this->view($user, $mediaAsset);
    }

    /**
     * Determine jika user boleh lihat usage statistics
     */
    public function viewUsage(User $user, MediaAsset $mediaAsset): bool
    {
        // Semua role boleh view usage statistics
        return $this->view($user, $mediaAsset);
    }

    /**
     * Determine jika user boleh bulk operations
     */
    public function bulkOperations(User $user): bool
    {
        return $user->hasAnyRole(['super-admin', 'admin', 'marketing']);
    }

    /**
     * Determine jika user boleh manage media settings
     */
    public function manageSettings(User $user): bool
    {
        return $user->hasAnyRole(['super-admin', 'admin']);
    }
}