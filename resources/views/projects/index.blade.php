@extends('layouts.app')

@section('content')
    <div class="container mt-5">
        <div
            class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-3">
            <h2 class="fw-bold text-primary mb-0 display-6">Projects</h2>
            <a href="{{ route('projects.create') }}"
                class="btn btn-primary btn-lg rounded-pill shadow-lg d-flex align-items-center gap-2 px-4">
                <i class="fas fa-plus-circle fs-4"></i> New Project
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success shadow rounded border-start border-5 border-success py-3 fs-5">
                {{ session('success') }}
            </div>
        @endif

        @if ($projects->count())
            <div class="table-responsive shadow rounded bg-white border">
                <table class="table align-middle mb-0">
                    <thead class="table-light text-secondary text-uppercase small">
                        <tr>
                            <th style="min-width: 180px;">Name</th>
                            <th class="text-center" style="min-width: 120px;">Status</th>
                            <th style="min-width: 130px;">Start Date</th>
                            <th style="min-width: 130px;">End Date</th>
                            <th class="text-center" style="min-width: 90px;">Tasks</th>
                            <th class="text-center" style="min-width: 180px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($projects as $project)
                            @php
                                $statusClasses = [
                                    'completed' => 'bg-success text-white',
                                    'in_progress' => 'bg-warning text-dark',
                                    'active' => 'bg-info text-white',
                                    'archived' => 'bg-secondary text-white',
                                ];
                                $badgeClass = $statusClasses[$project->status] ?? 'bg-secondary text-white';
                            @endphp
                            <tr class="table-row-hover">
                                <td class="fw-semibold fs-5 align-middle" style="min-width: 220px;">
                                    {{ $project->name }}
                                </td>
                                <td class="align-middle text-center">
                                    <span class="badge px-3 py-1 rounded-pill {{ $badgeClass }}"
                                        style="font-size: 0.875rem; display: inline-block; min-width: 100px;">
                                        {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                                    </span>
                                </td>
                                <td class="align-middle">{{ \Carbon\Carbon::parse($project->start_date)->format('M d, Y') }}
                                </td>
                                <td class="align-middle">{{ \Carbon\Carbon::parse($project->end_date)->format('M d, Y') }}
                                </td>
                                <td class="text-center align-middle">
                                    <span class="badge bg-primary rounded-pill px-3 py-1 shadow-sm"
                                        style="font-size: 0.875rem;">
                                        {{ $project->tasks->count() }}
                                    </span>
                                </td>
                                <td class="text-center align-middle">
                                    <div class="d-flex justify-content-center gap-2 flex-wrap">
                                        <a href="{{ route('projects.show', $project) }}" class="btn custom-btn-view"
                                            title="View Project">
                                            <i class="fas fa-folder-open"></i> <span class="d-none d-md-inline">View</span>
                                        </a>
                                        <a href="{{ route('projects.edit', $project) }}" class="btn custom-btn-edit"
                                            title="Edit Project">
                                            <i class="fas fa-pencil-alt"></i> <span class="d-none d-md-inline">Edit</span>
                                        </a>
                                        <form action="{{ route('projects.destroy', $project) }}" method="POST"
                                            onsubmit="return confirm('Are you sure you want to delete this project?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn custom-btn-delete" title="Delete Project">
                                                <i class="fas fa-trash"></i> <span class="d-none d-md-inline">Delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4 d-flex justify-content-center">
                {{ $projects->links('pagination::bootstrap-5') }}
            </div>
        @else
            <div class="alert alert-info shadow-sm rounded p-4 text-center fs-5">
                No projects found. <a href="{{ route('projects.create') }}" class="text-decoration-none fw-semibold">Create
                    one</a>.
            </div>
        @endif
    </div>

    <style>
        /* Table styling */
        .table {
            border-collapse: separate;
            border-spacing: 0;
        }

        .table td,
        .table th {
            vertical-align: middle;
            padding: 0.75rem 1rem;
        }

        /* Badge styling */
        .badge {
            font-weight: 500;
            letter-spacing: 0.4px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 26px;
        }

        /* Status badge specific styling */
        .badge.status-badge {
            min-width: 100px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            padding: 0.25rem 1rem;
        }

        /* Button styling */
        .btn {
            font-weight: 600;
            font-size: 0.9rem;
            padding: 0.45rem 1.25rem;
            border-radius: 0.4rem;
            box-shadow: 0 4px 8px rgb(0 0 0 / 0.1);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.25s ease;
            border: none;
            user-select: none;
            cursor: pointer;
            white-space: nowrap;
        }

        /* View button */
        .custom-btn-view {
            background: linear-gradient(135deg, #4a90e2 0%, #357ABD 100%);
            color: white;
        }

        .custom-btn-view:hover {
            background: linear-gradient(135deg, #357ABD 0%, #4a90e2 100%);
            box-shadow: 0 6px 12px rgba(53, 122, 189, 0.6);
            transform: translateY(-2px);
        }

        /* Edit button */
        .custom-btn-edit {
            background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%);
            color: white;
        }

        .custom-btn-edit:hover {
            background: linear-gradient(135deg, #e67e22 0%, #f39c12 100%);
            box-shadow: 0 6px 12px rgba(230, 126, 34, 0.6);
            transform: translateY(-2px);
        }

        /* Delete button */
        .custom-btn-delete {
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            color: white;
        }

        .custom-btn-delete:hover {
            background: linear-gradient(135deg, #c0392b 0%, #e74c3c 100%);
            box-shadow: 0 6px 12px rgba(192, 57, 43, 0.6);
            transform: translateY(-2px);
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .btn {
                padding: 0.4rem 0.8rem;
            }

            .btn span {
                display: none;
            }

            .btn i {
                margin-right: 0;
            }
        }
    </style>
@endsection
