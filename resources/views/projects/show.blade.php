@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="mb-4">
            <h1 class="display-4">{{ $project->name }}</h1>
            @if ($project->description)
                <p class="lead text-muted">{{ $project->description }}</p>
            @endif
            <div>
                <span class="badge 
                {{ $project->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                    {{ ucfirst($project->status) }}
                </span>
                @if ($project->start_date)
                    <small class="text-muted ms-3">
                        Start: {{ \Carbon\Carbon::parse($project->start_date)->format('M d, Y') }}
                    </small>
                @endif
                @if ($project->end_date)
                    <small class="text-muted ms-2">
                        End: {{ \Carbon\Carbon::parse($project->end_date)->format('M d, Y') }}
                    </small>
                @endif
            </div>
        </div>

        <h4 class="mb-3">Tasks</h4>

        @if ($project->tasks->count())
            <div class="row row-cols-1 row-cols-md-2 g-3">
                @foreach ($project->tasks as $task)
                    <div class="col">
                        <div class="card h-100 shadow-sm">
                            <div class="card-body d-flex flex-column justify-content-between">
                                <h5 class="card-title">{{ $task->title }}</h5>
                                @if ($task->description)
                                    <p class="card-text text-truncate">{{ $task->description }}</p>
                                @endif
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <span
                                        class="badge
                                    @switch($task->status)
                                        @case('todo') bg-warning text-dark @break
                                        @case('in-progress') bg-primary @break
                                        @case('done') bg-success @break
                                        @default bg-secondary
                                    @endswitch
                                ">
                                        {{ ucfirst($task->status) }}
                                    </span>
                                    @if ($task->due_date)
                                        <small class="text-muted">
                                            Due: {{ \Carbon\Carbon::parse($task->due_date)->format('M d, Y') }}
                                        </small>
                                    @endif
                                </div>
                            </div>
                            <div class="card-footer text-muted small">
                                Assigned to: {{ $task->assignee?->name ?? 'Unassigned' }}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-muted fst-italic">No tasks created for this project yet.</p>
        @endif
    </div>
@endsection
