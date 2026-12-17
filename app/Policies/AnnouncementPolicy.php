<?php

namespace App\Policies;

use App\Models\Announcement;
use App\Models\User;

class AnnouncementPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Announcement $announcement): bool
    {
        if ($announcement->is_published) {
            return true;
        }

        return $user && ($user->isAdmin() || $user->isRepresentative());
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isRepresentative();
    }

    public function update(User $user, Announcement $announcement): bool
    {
        return $user->isAdmin() || $user->isRepresentative();
    }

    public function delete(User $user, Announcement $announcement): bool
    {
        return $user->isAdmin() || $user->isRepresentative();
    }
}
