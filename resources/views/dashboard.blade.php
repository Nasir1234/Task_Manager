@extends('layouts.app')

@section('content')
    <div class="container">
        <h1 class="mb-4">Dashboard</h1>

        {{-- Stats Row --}}
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h5>Total Projects</h5>
                        <p class="display-6">{{ $stats['total_projects'] }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h5>Total Tasks</h5>
                        <p class="display-6">{{ $stats['total_tasks'] }}</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <h5>My Tasks</h5>
                        <p class="display-6">{{ $stats['my_tasks'] }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Recent Projects --}}
        <div class="mb-4">
            <h4>Recent Projects</h4>
            <div class="list-group">
                @forelse($projects as $project)
                    <a href="{{ route('projects.show', $project) }}" class="list-group-item list-group-item-action">
                        {{ $project->name }}
                    </a>
                @empty
                    <p class="text-muted">No recent projects.</p>
                @endforelse
            </div>
        </div>

        {{-- Recent Tasks --}}
        <div>
            <h4>My Recent Tasks</h4>
            <div class="list-group">
                @forelse($tasks as $task)
                    <div class="list-group-item">
                        {{ $task->title }} - <small>{{ ucfirst($task->status) }}</small>
                    </div>
                @empty
                    <p class="text-muted">No recent tasks.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection
