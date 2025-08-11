<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index()
    {
        $user = Auth::user();

        // Example: show only projects the user can view
        $projects = Project::with('tasks')
            ->where('created_by' , $user->id)
            ->latest()
            ->take(5)
            ->get();

        // Example: recent tasks assigned to the logged-in user
        $tasks = Task::where('assigned_to', $user->id)
            ->latest()
            ->take(5)
            ->get();

        // Aggregate counts (customize as needed)
        $stats = [
            'total_projects' => Project::count(),
            'total_tasks'    => Task::count(),
            'my_tasks'       => Task::where('assigned_to', $user->id)->count(),
        ];

        return view('dashboard', compact('projects', 'tasks', 'stats'));
    }
}
