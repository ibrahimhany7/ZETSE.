@extends('../layout.app')
@section('title')
VIEW-TASKS
@endsection
@section('content')
 
<div class="card">
  <div class="card-header">
    Post Info
  </div>
  <div class="card-body">
    <figure>
      <blockquote class="blockquote">
        <h5 class="card-title">Title: {{$task->title}}</h5>
            <p class="card-text">Description: {{$task->description}}</p>
      </blockquote>
      <figcaption class="blockquote-footer">
         <cite title="Source Title">at:{{ $task->created_at }} </cite>

      </figcaption>
    </figure>
     <div class="d-flex gap-2">
              <a href="/" class="btn btn-outline-secondary">Back</a>
            </div>
  </div>
  @endsection