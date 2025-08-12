<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;

class TaskController extends Controller
{
    public function __construct()
    {
        // Automatically apply authorization for resource methods
        $this->authorizeResource(Task::class, 'task');
    }

    /**
     * Display a listing of tasks relevant to the user.
     */
    public function index()
    {
        $user = auth()->user();

        if ($user->hasRole('Admin')) {
            // Admin sees all tasks with project and assignee eager loaded
            $tasks = Task::with(['project', 'assignee'])->paginate(15);
        } elseif ($user->hasRole('Manager')) {
            // Manager sees tasks for projects they created
            $tasks = Task::whereHas('project', function ($query) use ($user) {
                $query->where('created_by', $user->id);
            })->with(['project', 'assignee'])->paginate(15);
        } else {
            // Employee sees only their assigned tasks
            $tasks = Task::where('assigned_to', $user->id)->with('project')->paginate(15);
        }

        return view('tasks.index', compact('tasks'));
    }

    /**
     * Show the form for creating a new task.
     */
    public function create()
    {
        $this->authorize('create', Task::class);

        // Projects list depends on role: Admin sees all, Manager sees own projects
        $user = auth()->user();
        if ($user->hasRole('Admin')) {
            $projects = Project::all();
        } elseif ($user->hasRole('Manager')) {
            $projects = Project::where('created_by', $user->id)->get();
        } else {
            abort(403, 'Unauthorized');
        }

        // Employees list to assign tasks (only employees)
        $employees = User::role('Employee')->get();

        return view('tasks.create', compact('projects', 'employees'));
    }

    /**
     * Store a newly created task.
     */
    public function store(StoreTaskRequest $request)
    {
        $this->authorize('create', Task::class);

        $data = $request->validated();
        $data['created_by'] = auth()->id();

        Task::create($data);

        return redirect()->route('tasks.index')->with('success', 'Task created successfully.');
    }

    /**
     * Display the specified task.
     */
    public function show(Task $task)
    {
        $this->authorize('view', $task);

        $task->load(['project', 'assignee']);

        return view('tasks.show', compact('task'));
    }

    /**
     * Show the form for editing the specified task.
     */
    public function edit(Task $task)
    {
        $this->authorize('update', $task);

        $user = auth()->user();

        if ($user->hasRole('Admin')) {
            $projects = Project::all();
        } elseif ($user->hasRole('Manager')) {
            $projects = Project::where('created_by', $user->id)->get();
        } else {
            abort(403, 'Unauthorized');
        }

        $employees = User::role('Employee')->get();

        return view('tasks.edit', compact('task', 'projects', 'employees'));
    }

    /**
     * Update the specified task.
     */
    public function update(UpdateTaskRequest $request, Task $task)
    {
        $this->authorize('update', $task);

        $data = $request->validated();

        $task->update($data);

        return redirect()->route('tasks.index')->with('success', 'Task updated successfully.');
    }

    /**
     * Remove the specified task.
     */
    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);

        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully.');
    }
}
