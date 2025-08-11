<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TaskPolicy
{
    /**
     * Admin can view all tasks.
     * Managers can view tasks for projects they manage.
     * Employees can view only tasks assigned to them.
     */

    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['Admin', 'Manager', 'Employee']);
    }

   
    /**
     * A task can be viewed by:
     * - Admin
     * - Manager (who created the project or has access)
     * - The employee assigned to it
     */
    public function view(User $user, Task $task): bool
    {
        return $user->hasRole('Admin')
        || $user->hasRole('Manager')
        || $user->assigned_to === $user->id;
    }

    /**
     * Only Admin and Manager can create tasks.
     */
    public function create(User $user): bool
    {
        return $user->hasAnyRole(['Admin', 'Manager']);
    }

    
    /**
     * Assigning a task is only allowed for Admin/Manager.
     */

    public function assign(User $user): bool
    {
        return $user->hasAnyRole(['Admin', 'Manager']);
    }

    /**
     * A task can be updated by:
     * - Admin
     * - Manager
     * - The assigned employee (can only change certain fields, enforce in controller)
     */

    public function update(User $user, Task $task): bool
    {
        return $user->hasRole('Admin')
        || $user->hasRole('Manager')
        ||$task->assigned_to === $user->id;
    }

    /**
     * Only Admin or Manager can delete tasks.
     */
    public function delete(User $user, Task $task): bool
    {
        return $user->hasAnyRole(['Admin', 'Manager']);
    }

    // /**
    //  * Determine whether the user can restore the model.
    //  */
    // public function restore(User $user, Task $task): bool
    // {
    //     //
    // }

    // /**
    //  * Determine whether the user can permanently delete the model.
    //  */
    // public function forceDelete(User $user, Task $task): bool
    // {
    //     //
    // }
}
