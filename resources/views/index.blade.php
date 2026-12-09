
@extends('layout.app')

@section('title', 'ZETSE')

@section('content')

    <!-- Page Heading -->
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h3 class="fw-bold mb-2">Dashboard Overview</h3>
            <p class="text-secondary small mb-0">
                Welcome back! Here's what's happening with your tasks.
            </p>
        </div>
    </div>


    <!-- Statistics -->
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="content-card p-4 h-100">
                <div class="d-flex justify-content-between">
                    <span class="text-secondary small fw-semibold">Total Tasks</span>
                    <i class="bi bi-layers fs-4" style="color:#7566ed"></i>
                </div>
                <h2 class="fw-bold mt-3 mb-1">{{ $tasks->count() }}</h2>
                <small class="text-secondary">All tasks</small>
            </div>
        </div>

        <div class="col-md-4">
            <div class="content-card p-4 h-100">
                <div class="d-flex justify-content-between">
                    <span class="text-secondary small fw-semibold">Completed</span>
                    <i class="bi bi-check-circle fs-4 text-success"></i>
                </div>
                <h2 class="fw-bold mt-3 mb-1">
                    {{ $tasks->where('is_done', true)->count() }}
                </h2>
                <small class="text-secondary">Finished tasks</small>
            </div>
        </div>

        <div class="col-md-4">
            <div class="content-card p-4 h-100">
                <div class="d-flex justify-content-between">
                    <span class="text-secondary small fw-semibold">Pending</span>
                    <i class="bi bi-hourglass-split fs-4 text-warning"></i>
                </div>
                <h2 class="fw-bold mt-3 mb-1">
                    {{ $tasks->where('is_done', false)->count() }}
                </h2>
                <small class="text-secondary">Tasks in progress</small>
            </div>
        </div>

    </div>


    <!-- Tasks Section -->
    <div class="content-card p-4">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h5 class="fw-bold mb-1">ALL Tasks</h5>
                
            </div>

            <span class="badge rounded-pill px-3 py-2"
                  style="background:#efedff;color:#7566ed">
                {{ $tasks->count() }} Tasks
            </span>

        </div>

        @forelse($tasks as $task)

            <div class="border rounded-3 p-3 mb-3">

                <div class="d-flex justify-content-between flex-wrap gap-3">

                    <div class="d-flex align-items-center gap-3">

                        <div class="rounded-3 d-flex align-items-center justify-content-center"
                             style="width:45px;height:45px;background:#efedff;color:#7566ed">
                            <i class="bi bi-check2-square fs-5"></i>
                        </div>

                        <div>
                            <h6 class="fw-bold mb-2 {{ $task->is_done ? 'text-decoration-line-through text-muted' : '' }}">
                                {{ $task->title }}
                            </h6>

                            <span class="badge {{ $task->is_done ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning-emphasis' }}">
                                {{ $task->is_done ? 'Completed' : 'Pending' }}
                            </span>
                        </div>

                    </div>

                    <div class="text-secondary text-end" style="font-size:11px">
                        <div>
                            <i class="bi bi-calendar3 me-1"></i>
                            {{ $task->created_at->timezone('Africa/Cairo')->format('d M Y') }}
                        </div>

                        <div class="mt-2">
                            <i class="bi bi-clock me-1"></i>
                            {{ $task->created_at->timezone('Africa/Cairo')->format('h:i A') }}
                        </div>
                    </div>

                </div>

                <hr>
            </div>

        @empty

            <div class="text-center py-5">
                <i class="bi bi-clipboard-x fs-1 text-secondary"></i>

                <h5 class="fw-bold mt-3">No Tasks Found</h5>

                <p class="text-secondary small">
                    Start by creating your first task.
                </p>

                <a href="{{ route('tasks.view') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-2"></i>
                    Create Task
                </a>
            </div>

        @endforelse

    </div>

@endsection
