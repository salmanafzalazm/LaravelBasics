@extends('layouts.app')

@section('title', $task->title)

@section('content')
    <div class="top-actions">
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">&larr; Back to Tasks</a>
    </div>

    <h2>{{ $task->title }}</h2>

    <dl class="task-detail">
        <dt>Description</dt>
        <dd>{{ $task->description ?? 'No description provided.' }}</dd>

        <dt>Status</dt>
        <dd><span class="status status-{{ $task->status }}">{{ $task->status }}</span></dd>

        <dt>Created</dt>
        <dd>{{ $task->created_at->format('M d, Y H:i') }}</dd>

        <dt>Last Updated</dt>
        <dd>{{ $task->updated_at->format('M d, Y H:i') }}</dd>
    </dl>

    <div class="form-actions">
        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-secondary">Edit</a>

        <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('Delete this task?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Delete</button>
        </form>
    </div>
@endsection
