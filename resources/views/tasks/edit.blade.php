@extends('layouts.app')

@section('title', 'Edit Task')

@section('content')
    <h2>Edit Task</h2>

    @if ($errors->any())
        <div class="alert alert-errors">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form class="task-form" action="{{ route('tasks.update', $task) }}" method="POST">
        @csrf
        {{-- HTML forms don't support PUT, so @method('PUT') spoofs it via a hidden field. --}}
        @method('PUT')

        <label for="title">Title</label>
        <input type="text" id="title" name="title" value="{{ old('title', $task->title) }}">

        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4">{{ old('description', $task->description) }}</textarea>

        <label for="status">Status</label>
        <select id="status" name="status">
            <option value="pending" @selected(old('status', $task->status) === 'pending')>Pending</option>
            <option value="completed" @selected(old('status', $task->status) === 'completed')>Completed</option>
        </select>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Update Task</button>
            <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
@endsection
