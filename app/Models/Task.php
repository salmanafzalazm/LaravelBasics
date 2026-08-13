<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * The Task model represents a single row in the "tasks" table.
 *
 * Eloquent lets us work with the database using plain PHP (e.g. Task::all(),
 * $task->save()) instead of writing raw SQL. Laravel automatically knows this
 * model maps to the "tasks" table by pluralising the class name ("Task" -> "tasks").
 */
class Task extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * $fillable is a safety list: only these fields can be set via
     * Task::create($data) or $task->update($data). This protects against
     * a user submitting extra, unexpected form fields.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'description',
        'status',
    ];
}
