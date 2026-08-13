<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * Handles: GET /tasks
     * Talks to the database: yes, fetches every task with Eloquent's Task::all().
     * Returns: the tasks.index view with the full list of tasks.
     */
    public function index(): View
    {
        $tasks = Task::all();

        return view('tasks.index', ['tasks' => $tasks]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * Handles: GET /tasks/create
     * Talks to the database: no, this just displays an empty form.
     * Returns: the tasks.create view.
     */
    public function create(): View
    {
        return view('tasks.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * Handles: POST /tasks
     * Talks to the database: yes, validates the request then inserts a new row
     * with Task::create().
     * Returns: a redirect back to the task list with a success message.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:pending,completed'],
        ]);

        Task::create($validated);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * Handles: GET /tasks/{task}
     * Talks to the database: yes, Laravel's route model binding automatically
     * fetches the matching Task (or 404s) before the method runs.
     * Returns: the tasks.show view for that single task.
     */
    public function show(Task $task): View
    {
        return view('tasks.show', ['task' => $task]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * Handles: GET /tasks/{task}/edit
     * Talks to the database: yes, via route model binding.
     * Returns: the tasks.edit view pre-filled with the task's current values.
     */
    public function edit(Task $task): View
    {
        return view('tasks.edit', ['task' => $task]);
    }

    /**
     * Update the specified resource in storage.
     *
     * Handles: PUT/PATCH /tasks/{task}
     * Talks to the database: yes, validates the request then updates the row
     * with $task->update().
     * Returns: a redirect back to the task list with a success message.
     */
    public function update(Request $request, Task $task): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:pending,completed'],
        ]);

        $task->update($validated);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * Handles: DELETE /tasks/{task}
     * Talks to the database: yes, removes the row with $task->delete().
     * Returns: a redirect back to the task list with a success message.
     */
    public function destroy(Task $task): RedirectResponse
    {
        $task->delete();

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task deleted successfully.');
    }
}
