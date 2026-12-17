<?php

namespace App\Policies;

use App\Enums\ReportStatus;
use App\Models\Report;
use App\Models\User;

class ReportPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(?User $user, Report $report): bool
    {
        if ($report->is_public) {
            return true;
        }

        if (! $user) {
            return false;
        }

        return $user->id === $report->user_id
            || $user->isRepresentative()
            || $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->is_active;
    }

    public function update(User $user, Report $report): bool
    {
        if ($user->isAdmin() || $user->isRepresentative()) {
            return true;
        }

        return $user->id === $report->user_id
            && in_array($report->status, [ReportStatus::PENDIENTE, ReportStatus::EN_REVISION], true);
    }

    public function delete(User $user, Report $report): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->id === $report->user_id
            && $report->status === ReportStatus::PENDIENTE;
    }

    public function manageStatus(User $user, Report $report): bool
    {
        return $user->isAdmin() || $user->isRepresentative();
    }

    public function assignEntity(User $user, Report $report): bool
    {
        return $user->isAdmin() || $user->isRepresentative();
    }

    public function comment(User $user, Report $report): bool
    {
        return $user->is_active && $this->view($user, $report);
    }
}
