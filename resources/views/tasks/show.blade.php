@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Task Details</h1>

        <div class="card mb-3">
            <div class="card-header">
                <h3>{{ $task->title }}</h3>
            </div>
            <div class="card-body">
                <p><strong>Project:</strong> {{ $task->project->name }}</p>
                <p><strong>Assigned To:</strong> {{ $task->assignee?->name ?? 'Unassigned' }}</p>
                <p><strong>Status:</strong> {{ ucfirst($task->status) }}</p>
                <p><strong>Due Date:</strong>
                    {{ $task->due_date ? \Carbon\Carbon::parse($task->due_date)->format('Y-m-d') : '-' }}
                </p>
                <p><strong>Description:</strong></p>
                <p>{{ $task->description ?: 'No description provided.' }}</p>
            </div>
            <div class="card-footer">
                @can('update', $task)
                    <a href="{{ route('tasks.edit', $task) }}" class="btn btn-secondary">Edit Task</a>
                @endcan
                <a href="{{ route('tasks.index') }}" class="btn btn-light">Back to List</a>
            </div>
        </div>
    </div>
@endsection
