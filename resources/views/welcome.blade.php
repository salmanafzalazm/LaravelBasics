<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="welcome-hero">
        <div class="welcome-card">
            <h1>{{ config('app.name', 'Laravel') }}</h1>
            <p>A simple Laravel Task Management app built for learning the framework fundamentals by salman.</p>
            <a href="{{ route('tasks.index') }}" class="btn btn-primary btn-large">Task Manager</a>
        </div>
    </div>
</body>
</html>
