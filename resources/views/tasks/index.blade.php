@extends('layouts.app')

@section('title', 'All Tasks')

@section('content')
    <div class="top-actions">
        <a href="{{ route('tasks.create') }}" class="btn btn-primary">+ Add Task</a>
    </div>

    @if ($tasks->isEmpty())
        <p>No tasks yet. Click "Add Task" to create your first one.</p>
    @else
        <table class="task-list">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                {{-- @foreach loops over the $tasks collection passed from the controller. --}}
                @foreach ($tasks as $task)
                    <tr>
                        <td>{{ $task->title }}</td>
                        <td>{{ $task->description }}</td>
                        <td>
                            <span class="status status-{{ $task->status }}">{{ $task->status }}</span>
                        </td>
                        <td>{{ $task->created_at->format('M d, Y') }}</td>
                        <td class="actions">
                            <a href="{{ route('tasks.show', $task) }}" class="btn btn-secondary">View</a>
                            <a href="{{ route('tasks.edit', $task) }}" class="btn btn-secondary">Edit</a>

                            {{--
                                HTML forms only support GET and POST. @method('DELETE')
                                adds a hidden _method field so Laravel routes this
                                submission to the destroy() method instead of store().
                            --}}
                            <form action="{{ route('tasks.destroy', $task) }}" method="POST"
                                onsubmit="return confirm('Delete this task?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
