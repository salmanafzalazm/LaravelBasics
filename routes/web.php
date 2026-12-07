<?php

use App\Http\Controllers\CarController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\TestModelController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/test', [TestModelController::class,'index'])->name('test.index');
Route::resource('test', TestModelController::class);

// Route::post('/stor-test', [TestModelController::class,'store'])->name('test.store') ;

// Route::get('/cars', [CarController::class,'index'])->name('car.store') ;

Route::resource('cars', CarController::class);

/*
 * Route::resource() is a shortcut that creates 7 routes for the TaskController
 * in one line, covering the full CRUD lifecycle. It is equivalent to writing:
 *
 * Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
 * Route::get('/tasks/create', [TaskController::class, 'create'])->name('tasks.create');
 * Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
 * Route::get('/tasks/{task}', [TaskController::class, 'show'])->name('tasks.show');
 * Route::get('/tasks/{task}/edit', [TaskController::class, 'edit'])->name('tasks.edit');
 * Route::put('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
 * Route::patch('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
 * Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
 *
 * GET requests just fetch/display data (index, create, show, edit).
 * POST creates a new record (store). PUT/PATCH updates an existing record
 * (update). DELETE removes a record (destroy). Blade forms only support
 * GET and POST natively, so @method('PUT') / @method('DELETE') spoof the
 * other HTTP verbs via a hidden _method input.
 */
Route::resource('tasks', TaskController::class);
