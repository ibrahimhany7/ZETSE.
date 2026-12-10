@extends('layout.app')

@section('title', 'My Tasks | ZETSE')

@section('content')

{{-- Header --}}
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h3 class="fw-bold mb-1">My Tasks</h3>
        <p class="text-secondary small mb-0">Manage and track your activities.</p>
    </div>

    <a href="{{ route('tasks.create') }}" class="btn btn-primary px-4 py-2 rounded-3 shadow-sm">
        <i class="bi bi-plus-lg me-2"></i> Add New Task
    </a>
</div>

<div class="content-card p-4">

    {{-- Toolbar --}}
    <div class="d-flex flex-wrap align-items-center gap-2 mb-4">

        {{-- Status Filter --}}
        <form action="{{ url()->current() }}" method="GET" class="m-0">
            <select name="status"
                    class="form-select form-select-sm rounded-3"
                    style="width: 130px;"
                    onchange="this.form.submit()">
                <option value="all" {{ request('status', 'all') == 'all' ? 'selected' : '' }}>All Tasks</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
            </select>
            <input type="hidden" name="sort" value="{{ request('sort', 'desc') }}">
        </form>

        {{-- Sort Button --}}
        <a href="{{ url()->current() }}?status={{ request('status', 'all') }}&sort={{ request('sort', 'desc') == 'desc' ? 'asc' : 'desc' }}"
           class="btn btn-sm btn-outline-secondary rounded-3">
            <i class="bi bi-sort-down"></i>
            {{ request('sort', 'desc') == 'desc' ? 'Newest' : 'Oldest' }}
        </a>

        {{-- Search --}}
        <form id="searchForm" action="{{ url()->current() }}" method="GET"
              class="ms-auto d-flex align-items-center bg-white border rounded-3 px-3 py-1 m-0"
              style="width: 260px; max-width: 100%;">
            <i class="bi bi-search text-secondary me-2"></i>
            <input id="searchInput" type="text" name="search" value="{{ request('search') }}"
                   placeholder="Search tasks..."
                   class="border-0 bg-transparent w-100"
                   style="outline: none; font-size: 13px;">
            <input type="hidden" name="status" value="{{ request('status', 'all') }}">
            <input type="hidden" name="sort" value="{{ request('sort', 'desc') }}">
        </form>

    </div>

    {{-- Tasks --}}
    @forelse($tasks as $task)

        <div class="rounded-4 p-3 mb-3 bg-white shadow-sm"
             style="border:1px solid #eeeaff; border-left:5px solid {{ $task->is_done ? '#22c55e' : '#7566ed' }};">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                {{-- Left: icon + title --}}
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width:46px;height:46px;background:{{ $task->is_done ? '#dcfce7' : '#efedff' }};color:{{ $task->is_done ? '#16a34a' : '#7566ed' }}">
                        <i class="bi {{ $task->is_done ? 'bi-check-circle-fill' : 'bi-check2-square' }} fs-5"></i>
                    </div>

                    <div>
                        <h6 class="fw-bold mb-1 {{ $task->is_done ? 'text-decoration-line-through text-muted' : '' }}">
                            {{ $task->title }}
                        </h6>

                        <div class="d-flex align-items-center flex-wrap gap-2">
                            <span class="badge rounded-pill {{ $task->is_done ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning-emphasis' }}">
                                {{ $task->is_done ? 'Completed' : 'Pending' }}
                            </span>

                            <span class="text-secondary" style="font-size:12px">
                                <i class="bi bi-calendar3 me-1"></i>
                                {{ $task->created_at->timezone('Africa/Cairo')->format('d M Y') }}
                                <i class="bi bi-clock ms-2 me-1"></i>
                                {{ $task->created_at->timezone('Africa/Cairo')->format('h:i A') }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Right: actions --}}
                <div class="d-flex flex-wrap gap-2">

                    @if(!$task->is_done)
                        <form method="POST" action="/tasks/{{ $task->id }}/done" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-success btn-sm rounded-3">
                                <i class="bi bi-check-lg me-1"></i> Done
                            </button>
                        </form>
                    @endif

                    <a href="{{ route('tasks.view', $task->id) }}" class="btn btn-outline-primary btn-sm rounded-3">
                        <i class="bi bi-eye me-1"></i> View
                    </a>

                    @if(!$task->is_done)
                        <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-outline-secondary btn-sm rounded-3">
                            <i class="bi bi-pencil me-1"></i> Edit
                        </a>
                    @else
                        <button class="btn btn-outline-secondary btn-sm rounded-3" disabled>
                            <i class="bi bi-pencil me-1"></i> Edit
                        </button>
                    @endif

                    <form method="POST"
                          action="{{ route('tasks.delete', $task->id) }}"
                          class="m-0"
                          onsubmit="return confirm('Are you sure you want to delete this task?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-3">
                            <i class="bi bi-trash me-1"></i> Delete
                        </button>
                    </form>

                </div>

            </div>
        </div>

    @empty

        <div class="text-center py-5">
            <i class="bi bi-clipboard-x fs-1 text-secondary"></i>
            <h5 class="fw-bold mt-3">No Tasks Found</h5>
            <p class="text-secondary small">Start by creating your first task.</p>
            <a href="{{ route('tasks.create') }}" class="btn btn-primary rounded-3">
                <i class="bi bi-plus-lg me-2"></i> Create Task
            </a>
        </div>

    @endforelse

</div>

@push('scripts')
<script>
    const searchInput = document.getElementById('searchInput');
    let timer;

    searchInput.addEventListener('input', function () {
        clearTimeout(timer);
        timer = setTimeout(function () {
            document.getElementById('searchForm').submit();
        }, 500);
    });

    // keep the cursor at the end after the page reloads
    if (searchInput.value) {
        searchInput.focus();
        searchInput.setSelectionRange(searchInput.value.length, searchInput.value.length);
    }
</script>
@endpush

@endsection
