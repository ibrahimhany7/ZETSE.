
@extends('layout.app')

@section('title', 'My Tasks | ZETSE')

@section('content')
<div class="content-card p-4">


  <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h3 class="fw-bold mb-2">Recent Tasks</h3>
            <p class="text-secondary small mb-0">
                    Manage and track your activities.
            </p>
        </div>

        <a href="{{ route('tasks.create') }}" class="btn btn-primary px-4 py-3">
            <i class="bi bi-plus-lg me-2"></i>
            Add New Task
        </a>

    </div>
 


<div class="d-flex align-items-center gap-2 mb-3">

    {{-- Status Filter --}}
    <form action="{{ url()->current() }}" method="GET">

        <select name="status"
                class="form-select form-select-sm rounded-3"
                style="width: 125px;"
                onchange="this.form.submit()">

            <option value="all"
                {{ request('status', 'all') == 'all' ? 'selected' : '' }}>
                All Tasks
            </option>

            <option value="pending"
                {{ request('status') == 'pending' ? 'selected' : '' }}>
                Pending
            </option>

            <option value="completed"
                {{ request('status') == 'completed' ? 'selected' : '' }}>
                Completed
            </option>

        </select>

        <input type="hidden" name="sort"
               value="{{ request('sort', 'desc') }}">

    </form>


    {{-- Sort Button --}}
    <a href="{{ url()->current() }}?status={{ request('status', 'all') }}&sort={{ request('sort', 'desc') == 'desc' ? 'asc' : 'desc' }}"
       class="btn btn-sm btn-outline-secondary rounded-3">

        <i class="bi bi-sort-down"></i>

        {{ request('sort', 'desc') == 'desc' ? 'Newest' : 'Oldest' }}

    </a>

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

                <div class="d-flex flex-wrap gap-2">

                    @if(!$task->is_done)

                        <form method="POST" action="/tasks/{{ $task->id }}/done">
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm">
                                <i class="bi bi-check-lg me-1"></i>
                                Done
                            </button>
                        </form>

                    @else

                        <button class="btn btn-success btn-sm" disabled>
                            <i class="bi bi-check-circle me-1"></i>
                            Completed
                        </button>

                    @endif

                    <a href="{{ route('tasks.view', $task->id) }}"
                       class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-eye me-1"></i>
                        View
                    </a>
 @if(!$task->is_done)
                    <a href="{{ route('tasks.edit', $task->id) }}"
                       class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-pencil me-1"></i>
                        Edit
                    </a>
@else
  <button class="btn btn-success btn-sm" disabled>
                            
                            Edit
                        </button>
                        @endif
                    <form method="POST"
                          action="{{ route('tasks.delete', $task->id) }}"
                          onsubmit="return confirm('Are you sure you want to delete this task?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-outline-danger btn-sm">
                            <i class="bi bi-trash me-1"></i>
                            Delete
                        </button>

                    </form>

                </div>

            </div>

        @empty

            <div class="text-center py-5">
                <i class="bi bi-clipboard-x fs-1 text-secondary"></i>

                <h5 class="fw-bold mt-3">No Tasks Found</h5>

                <p class="text-secondary small">
                    Start by creating your first task.
                </p>

                <a href="{{ route('tasks.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-2"></i>
                    Create Task
                </a>
            </div>
</div>

        @endforelse

@endsection
