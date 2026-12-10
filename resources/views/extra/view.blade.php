@extends('../layout.app')

@section('title', 'Task Info | ZETSE')

@section('content')

<div class="mb-4 text-center mx-auto" style="max-width:640px">
    <h3 class="fw-bold mb-2">Task Info</h3>
</div>

<div class="content-card p-4 mx-auto" style="max-width:640px">

    <h5 class="fw-bold mb-3">{{ $task->title }}</h5>

    <p class="text-secondary mb-3">
        {{ $task->description ?: 'No description' }}
    </p>

    <p class="text-secondary small mb-4">
        <i class="bi bi-clock me-1"></i> {{ $task->created_at }}
    </p>

    <a href="{{ route('tasks.viewall') }}" class="btn btn-outline-secondary rounded-3">Back</a>

</div>

@endsection
