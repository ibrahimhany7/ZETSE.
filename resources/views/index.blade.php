@extends('layout.app')

@section('title', 'ZETSE')

@section('content')

    @php
        $total = $tasks->count();
        $done = $tasks->where('is_done', true)->count();
        $pending = $total - $done;
        $percent = $total > 0 ? round(($done / $total) * 100) : 0;
        $recent = $tasks->sortByDesc('created_at')->take(5);
    @endphp

    <!-- Hero -->
    <div class="rounded-4 p-4 p-md-5 mb-4 text-white position-relative overflow-hidden"
         style="background:linear-gradient(135deg,#7566ed 0%,#9a8dff 60%,#b4a9ff 100%);box-shadow:0 14px 30px rgba(117,102,237,.28)">

        <div style="position:absolute;right:-50px;top:-50px;width:200px;height:200px;border-radius:50%;background:rgba(255,255,255,.12)"></div>
        <div style="position:absolute;right:90px;bottom:-70px;width:150px;height:150px;border-radius:50%;background:rgba(255,255,255,.1)"></div>

        <div class="position-relative d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div>
                <h3 class="fw-bold mb-2">Welcome back, {{ auth()->user()->name }} 👋</h3>
                <p class="mb-0" style="opacity:.9">
                    @if($total == 0)
                        You have no tasks yet. Start by adding your first one.
                    @else
                        You have <strong>{{ $pending }}</strong> pending {{ $pending == 1 ? 'task' : 'tasks' }} and finished <strong>{{ $done }}</strong>.
                    @endif
                </p>
            </div>

         ~
        </div>
    </div>

    <!-- Statistics -->
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="content-card p-4 h-100 d-flex align-items-center gap-3">
                <div class="rounded-4 d-flex align-items-center justify-content-center flex-shrink-0"
                     style="width:56px;height:56px;background:#efedff;color:#7566ed">
                    <i class="bi bi-layers fs-3"></i>
                </div>
                <div>
                    <div class="text-secondary small fw-semibold">Total Tasks</div>
                    <h2 class="fw-bold mb-0">{{ $total }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="content-card p-4 h-100 d-flex align-items-center gap-3">
                <div class="rounded-4 d-flex align-items-center justify-content-center flex-shrink-0"
                     style="width:56px;height:56px;background:#dcfce7;color:#16a34a">
                    <i class="bi bi-check-circle fs-3"></i>
                </div>
                <div>
                    <div class="text-secondary small fw-semibold">Completed</div>
                    <h2 class="fw-bold mb-0">{{ $done }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="content-card p-4 h-100 d-flex align-items-center gap-3">
                <div class="rounded-4 d-flex align-items-center justify-content-center flex-shrink-0"
                     style="width:56px;height:56px;background:#fef3c7;color:#d97706">
                    <i class="bi bi-hourglass-split fs-3"></i>
                </div>
                <div>
                    <div class="text-secondary small fw-semibold">Pending</div>
                    <h2 class="fw-bold mb-0">{{ $pending }}</h2>
                </div>
            </div>
        </div>

    </div>

    <div class="row g-4">

        <!-- Progress circle -->
        <div class="col-lg-4">
            <div class="content-card p-4 h-100 text-center">
                <h6 class="fw-bold mb-4 text-start">Progress</h6>

                <div class="mx-auto d-flex align-items-center justify-content-center rounded-circle"
                     style="width:170px;height:170px;background:conic-gradient(#7566ed {{ $percent }}%, #efedff 0)">
                    <div class="bg-white rounded-circle d-flex flex-column align-items-center justify-content-center"
                         style="width:128px;height:128px">
                        <span class="fw-bold" style="font-size:32px;color:#7566ed">{{ $percent }}%</span>
                        <span class="text-secondary" style="font-size:11px">completed</span>
                    </div>
                </div>

                <p class="text-secondary small mt-4 mb-0">{{ $done }} of {{ $total }} tasks done</p>
            </div>
        </div>

        <!-- Recent Tasks -->
        <div class="col-lg-8">
            <div class="content-card p-4 h-100">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h6 class="fw-bold mb-0">Recent Tasks</h6>

                    <a href="{{ route('tasks.viewall') }}"
                       class="text-decoration-none fw-semibold small" style="color:#7566ed">
                        View all <i class="bi bi-arrow-right"></i>
                    </a>
                </div>

                @forelse($recent as $task)

                    <div class="rounded-4 p-3 mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2"
                         style="background:#faf9ff;border-left:5px solid {{ $task->is_done ? '#22c55e' : '#7566ed' }}">

                        <div class="d-flex align-items-center gap-3">
                            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                                 style="width:42px;height:42px;background:{{ $task->is_done ? '#dcfce7' : '#efedff' }};color:{{ $task->is_done ? '#16a34a' : '#7566ed' }}">
                                <i class="bi {{ $task->is_done ? 'bi-check-circle-fill' : 'bi-check2-square' }}"></i>
                            </div>

                            <div>
                                <div class="fw-bold {{ $task->is_done ? 'text-decoration-line-through text-muted' : '' }}">
                                    {{ $task->title }}
                                </div>
                                <span class="text-secondary" style="font-size:12px">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    {{ $task->created_at->timezone('Africa/Cairo')->format('d M Y') }}
                                    <i class="bi bi-clock ms-2 me-1"></i>
                                    {{ $task->created_at->timezone('Africa/Cairo')->format('h:i A') }}
                                </span>
                            </div>
                        </div>

                        <span class="badge rounded-pill px-3 py-2 {{ $task->is_done ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning-emphasis' }}">
                            {{ $task->is_done ? 'Completed' : 'Pending' }}
                        </span>

                    </div>

                @empty

                    <div class="text-center py-5">
                        <i class="bi bi-clipboard-x fs-1 text-secondary"></i>
                        <h5 class="fw-bold mt-3">No Tasks Found</h5>
                        <p class="text-secondary small">Start by creating your first task.</p>
                        <a href="{{ route('tasks.create') }}" class="btn btn-primary">
                            <i class="bi bi-plus-lg me-2"></i> Create Task
                        </a>
                    </div>

                @endforelse

            </div>
        </div>

    </div>

@endsection
