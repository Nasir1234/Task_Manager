<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ProjectPolicy
{
    /**
     * Admin can view all projects.
     * Managers can view projects they created.
     * Employees cannot view projects unless explicitly allowed later.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['Admin', 'Manager']);
    }

    /**
     * Admin or project creator (Manager) can view the project.
     */
    public function view(User $user, Project $project): bool
    {
        return $user->hasRole("Admin")
            || $project->created_by === $user->id
            || $user->hasRole('Manager');
    }

    /**
     * Only Admin and Manager can create projects.
     */
    public function create(User $user): bool
    {
        return $user->hasAnyRole(['Admin', 'Manager']);
    }

    /**
     * Only Admin or project creator (Manager) can update.
     */
    public function update(User $user, Project $project): bool
    {
        return $user->hasRole('Admin')
        || $project->created_by === $user->id;
    }

    /**
     * Only Admin or project creator (Manager) can delete.
     */
    public function delete(User $user, Project $project): bool
    {
        return $user->hasRole('Admin')
        || $project->created_by === $user->id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    // public function restore(User $user, Project $project): bool
    // {
    //     //
    // }

    // /**
    //  * Determine whether the user can permanently delete the model.
    //  */
    // public function forceDelete(User $user, Project $project): bool
    // {
    //     //
    // }
}
