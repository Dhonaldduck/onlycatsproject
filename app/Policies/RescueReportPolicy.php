<?php

namespace App\Policies;

use App\Models\RescueReport;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class RescueReportPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return false;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, RescueReport $report)
    {
        // Admin boleh lihat semua
        if ($user->isAdmin()) return true;

        // Volunteer hanya laporan miliknya
        return $user->id === $report->volunteer_id;
    }

    public function create(User $user)
    {
        return $user->isUser();
    }

     /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, RescueReport $report)
    {
        return $user->isAdmin();
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, RescueReport $rescueReport): bool
    {
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, RescueReport $rescueReport): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, RescueReport $rescueReport): bool
    {
        return false;
    }
}
