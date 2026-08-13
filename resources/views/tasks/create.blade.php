@extends('layouts.app')

@section('title', 'Add Task')

@section('content')
    <h2>Add Task</h2>

    {{--
        $errors->any() checks if the previous request failed validation.
        Laravel automatically shares the $errors variable with every view.
    --}}
    @if ($errors->any())
        <div class="alert alert-errors">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form class="task-form" action="{{ route('tasks.store') }}" method="POST">
        {{-- @csrf adds a hidden token Laravel checks to protect against cross-site request forgery. --}}
        @csrf

        <label for="title">Title</label>
        {{-- old('title') re-fills the field with the previously submitted value if validation fails. --}}
        <input type="text" id="title" name="title" value="{{ old('title') }}">

        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4">{{ old('description') }}</textarea>

        <label for="status">Status</label>
        <select id="status" name="status">
            <option value="pending" @selected(old('status', 'pending') === 'pending')>Pending</option>
            <option value="completed" @selected(old('status') === 'completed')>Completed</option>
        </select>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save Task</button>
            <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
@endsection
