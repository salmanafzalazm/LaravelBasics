<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Task Manager')</title>
    {{-- Plain CSS file served straight from /public, no build step needed. --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <a href="{{ url('/') }}" class="btn btn-secondary home-link">&larr; Home</a>

    <div class="container">
        <header class="site-header">
            <h1><a href="{{ route('tasks.index') }}">Task Manager</a></h1>
        </header>

        {{--
            Session flash data is a one-time message stored for the *next*
            request only (e.g. set with ->with('success', '...') after a
            redirect). Once it's displayed here, Laravel clears it automatically.
        --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <main>
            @yield('content')
        </main>
    </div>
</body>
</html>
