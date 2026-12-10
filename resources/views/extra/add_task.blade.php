@extends('../layout.app')

@section('title', 'Add Task | ZETSE')

@section('content')

<div class="mb-4 text-center mx-auto" style="max-width:640px">    <h3 class="fw-bold mb-2">Add New Task</h3>
    <p class="text-secondary small mb-0">Create a task and keep track of it.</p>
</div>

<div class="content-card p-4 mx-auto" style="max-width:640px">
    <form action="/store" method="POST">
        @csrf

        <div class="mb-3">
            <label for="title" class="form-label fw-semibold small">Task Title</label>
            <input type="text"
                   class="form-control form-control-lg rounded-3 @error('title') is-invalid @enderror"
                   id="title"
                   name="title"
                   value="{{ old('title') }}"
                   placeholder="What do you need to do?"
                   maxlength="255"
                   required>
            @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label for="description" class="form-label fw-semibold small">Description</label>
            <textarea class="form-control rounded-3 @error('description') is-invalid @enderror"
                      id="description"
                      name="description"
                      rows="4"
                      placeholder="Add some details (optional)">{{ old('description') }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary px-4">
                <i class="bi bi-plus-lg me-1"></i> Add Task
            </button>
            <a href="{{ route('tasks.viewall') }}" class="btn btn-outline-secondary rounded-3">Cancel</a>
        </div>
    </form>

</div>

@endsection
