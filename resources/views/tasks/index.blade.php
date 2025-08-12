@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Tasks</h1>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @can('create', App\Models\Task::class)
        <a href="{{ route('tasks.create') }}" class="btn btn-primary mb-3">
            <i class="bi bi-plus-circle"></i> Create New Task
        </a>
    @endcan

    @if ($tasks->count())
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle text-center">
                <thead class="table-dark">
                    <tr>
                        <th scope="col">Title</th>
                        <th scope="col">Project</th>
                        <th scope="col">Assigned To</th>
                        <th scope="col">Status</th>
                        <th scope="col">Due Date</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tasks as $task)
                        <tr>
                            <td class="text-start">
                                <a href="{{ route('tasks.show', $task) }}" class="text-decoration-none">
                                    {{ $task->title }}
                                </a>
                            </td>
                            <td>{{ $task->project->name }}</td>
                            <td>{{ $task->assignee?->name ?? 'Unassigned' }}</td>
                            <td>
                                <span class="badge 
                                    @if($task->status === 'completed') bg-success
                                    @elseif($task->status === 'in-progress') bg-warning
                                    @else bg-secondary
                                    @endif">
                                    {{ ucfirst($task->status) }}
                                </span>
                            </td>
                            <td>{{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('Y-m-d') : '-' }}</td>
                            <td>
                                <div class="d-flex justify-content-center gap-2">
                                    @can('update', $task)
                                        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-sm btn-outline-secondary">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                    @endcan

                                    @can('delete', $task)
                                        <form action="{{ route('tasks.destroy', $task) }}" method="POST" 
                                              onsubmit="return confirm('Are you sure?');">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger">
                                                <i class="bi bi-trash"></i> Delete
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $tasks->links() }}
    @else
        <div class="alert alert-info">No tasks found.</div>
    @endif
</div>
@endsection
