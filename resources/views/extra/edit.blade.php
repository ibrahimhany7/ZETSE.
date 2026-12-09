@extends('../layout.app')

@section('title')
    Add Task
@endsection

@section('content')

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="card shadow-sm">
        <div class="card-body">

          <h4 class="mb-4">Edit Task</h4>

          <form action="{{ route('tasks.update', $task->id) }}" method="POST">
            @csrf
@method('put')
            <div class="mb-3">
              <label for="title" class="form-label">Task Title</label>
              <input type="text"
                     class="form-control @error('title') is-invalid @enderror"
                     id="title"
                     name="title"
                     value="{{ old('title', $task->title) }}"
                     maxlength="255"
                     required>
              @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label for="description" class="form-label">Description</label>
              <textarea class="form-control @error('description') is-invalid @enderror"
                        id="description"
                        name="description"
                        rows="4">{{ old('description', $task->description) }}</textarea>
              @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="d-flex gap-2">
              <button type="submit" class="btn btn-primary">Edit Task</button>
              <a href="{{ route('tasks.viewall') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
          </form>

        </div>
      </div>
    </div>
  </div>
</div>
@endsection