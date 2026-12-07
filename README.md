# Laravel Basics Demo Project

## 1. Project Overview

This is a simple **Task Management** application built with Laravel. It lets a
user create, view, edit, and delete tasks. There is no authentication, no API,
and no JavaScript framework — just plain Laravel, Blade templates, and MySQL.
It exists purely as a **first Laravel project** to learn the framework's core
concepts hands-on.

## 2. Learning Objectives

This project demonstrates:

- Laravel project structure
- MVC architecture (Model–View–Controller)
- Routing, including resource routing
- Controllers
- Eloquent ORM and Models
- Migrations
- MySQL + phpMyAdmin
- Blade templates
- HTML forms, CSRF protection
- Request validation
- Full CRUD (Create, Read, Update, Delete)
- HTTP methods (GET, POST, PUT/PATCH, DELETE) and method spoofing
- Sessions / flash messages
- Artisan commands

## 3. Requirements

- PHP 8.4 (managed here by [Laravel Herd](https://herd.laravel.com/))
- Composer
- Laravel 13
- MySQL
- phpMyAdmin (or any MySQL client/GUI)
- A code editor

## 4. Project Setup

### 4.1 How to Create a New Project

The commands below are what created/would create a project like this from
scratch:

```bash
composer create-project laravel/laravel Laravel-Basics-Demo-Project
cd Laravel-Basics-Demo-Project
php artisan serve
```

Since this app runs on [Laravel Herd](https://herd.laravel.com/), it is served
automatically at a `.test` domain based on the folder name — no need to run
`php artisan serve` manually.

### 4.2 How to Run the Existing Project

This project already exists as a cloned/downloaded Laravel install. To get it
running locally:

```bash
cd LaravelBasicsSalman
composer install
cp .env.example .env
php artisan key:generate
```

Then set up the database (see [MySQL Setup](#5-mysql-setup) and
[Environment Configuration](#6-environment-configuration) below) and run:

```bash
php artisan migrate
```

Since this app runs on [Laravel Herd](https://herd.laravel.com/), it is served
automatically at a `.test` domain based on the folder name — no need to run
`php artisan serve` manually. If not using Herd/Valet, run `php artisan serve`
instead.

## 5. MySQL Setup

Steps used to set up the database with phpMyAdmin (or the MySQL CLI):

1. Start MySQL (already running via Homebrew/Herd on this machine).
2. Open phpMyAdmin (or connect with a MySQL client).
3. Create a database named `laravel_basics_demo`.
4. Configure Laravel's `.env` file to point at that database (see below).
5. Run `php artisan migrate` to create the tables.
6. Open phpMyAdmin again, select `laravel_basics_demo`, and check the `tasks`
   table exists with the expected columns.

## 6. Environment Configuration

The `.env` file controls how Laravel connects to MySQL:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_basics_demo
DB_USERNAME=root
DB_PASSWORD=
```

- `DB_CONNECTION` — which database driver to use (`mysql` here).
- `DB_HOST` — where the MySQL server is running (`127.0.0.1` = local machine).
- `DB_PORT` — MySQL's default port is `3306`.
- `DB_DATABASE` — the name of the database Laravel will read/write to.
- `DB_USERNAME` / `DB_PASSWORD` — your local MySQL credentials. `root` with no
  password is common for local development, but this **depends on your own
  MySQL installation** — never hardcode real production credentials here.

## 7. Migration

Two commands created and applied the `tasks` table:

```bash
php artisan make:model Task -m
php artisan migrate
```

`make:model Task -m` generated `app/Models/Task.php` and a migration file in
`database/migrations/`. The `-m` flag means "also make a migration for this
model." The migration defines the table structure in PHP:

```php
Schema::create('tasks', function (Blueprint $table) {
    $table->id();
    $table->string('title');
    $table->text('description')->nullable();
    $table->string('status')->default('pending');
    $table->timestamps();
});
```

Running `php artisan migrate` executed this and created the real `tasks` table
in the `laravel_basics_demo` MySQL database — verified via phpMyAdmin/`DESCRIBE
tasks;`. **The migration file is the source of truth** for this table's
structure; if the table needs to change, a new migration is added rather than
editing MySQL directly.

## 8. MVC Structure

```
Route
  ↓
Controller
  ↓
Model
  ↓
Database
  ↓
Controller
  ↓
View
  ↓
Response
```

A browser request first hits a **Route** (`routes/web.php`), which forwards it
to a **Controller** method (`TaskController`). The controller talks to the
**Model** (`Task`), which reads/writes the **Database** (MySQL). The
controller then hands data to a **View** (a Blade template), which renders
HTML sent back as the **Response**.

## 9. CRUD Operations

| Operation | Route | Controller Method | Model Call | Blade View |
|---|---|---|---|---|
| Create | `GET /tasks/create`, `POST /tasks` | `create()`, `store()` | `Task::create()` | `create.blade.php` |
| Read (all) | `GET /tasks` | `index()` | `Task::all()` | `index.blade.php` |
| Read (one) | `GET /tasks/{task}` | `show()` | route model binding | `show.blade.php` |
| Update | `GET /tasks/{task}/edit`, `PUT /tasks/{task}` | `edit()`, `update()` | `$task->update()` | `edit.blade.php` |
| Delete | `DELETE /tasks/{task}` | `destroy()` | `$task->delete()` | redirects to `index` |

## 10. Routes

`routes/web.php` uses `Route::resource('tasks', TaskController::class);` as a
shortcut. This one line creates the 7 routes below, equivalent to writing each
one individually with `Route::get()`, `Route::post()`, etc.

| HTTP Method | URL | Controller Method | Purpose |
|-------------|-----|-------------------|---------|
| GET | /tasks | index | List all tasks |
| GET | /tasks/create | create | Show the "add task" form |
| POST | /tasks | store | Save a new task |
| GET | /tasks/{task} | show | View one task |
| GET | /tasks/{task}/edit | edit | Show the "edit task" form |
| PUT/PATCH | /tasks/{task} | update | Save changes to a task |
| DELETE | /tasks/{task} | destroy | Delete a task |

HTML forms only support `GET` and `POST` natively, so `PUT`/`PATCH`/`DELETE`
are simulated with a hidden `_method` field via Blade's `@method('PUT')` /
`@method('DELETE')` directives.

## 11. Database Structure

**Table: `tasks`**

| Column | Type | Nullable | Purpose |
|--------|------|----------|---------|
| id | bigint unsigned (auto-increment) | No | Primary key |
| title | varchar(255) | No | The task's name |
| description | text | Yes | Optional extra detail |
| status | varchar(255), default `pending` | No | `pending` or `completed` |
| created_at | timestamp | Yes | When the task was created |
| updated_at | timestamp | Yes | When the task was last updated |

## 12. Laravel Files Created

- `app/Models/Task.php` — Eloquent model representing a row in `tasks`.
- `app/Http/Controllers/TaskController.php` — handles all 7 CRUD actions.
- `database/migrations/..._create_tasks_table.php` — defines the `tasks` table.
- `routes/web.php` — registers `Route::resource('tasks', ...)`.
- `resources/views/layouts/app.blade.php` — shared page layout.
- `resources/views/tasks/index.blade.php` — task list page.
- `resources/views/tasks/create.blade.php` — "add task" form.
- `resources/views/tasks/edit.blade.php` — "edit task" form.
- `resources/views/tasks/show.blade.php` — single task detail page.
- `public/css/app.css` — small hand-written stylesheet (no build step required).

## 13. Artisan Commands Learned

| Command | What it does | When to use it |
|---|---|---|
| `php artisan serve` | Runs a local dev server | When not using Herd/Valet |
| `php artisan make:model Task -m` | Creates a model + matching migration | Starting a new Eloquent-backed feature |
| `php artisan make:controller TaskController --resource --model=Task` | Creates a controller with all 7 CRUD method stubs | Building CRUD for a resource |
| `php artisan migrate` | Runs pending migrations against the database | After creating/changing a migration |
| `php artisan migrate:fresh` | Drops all tables and re-runs every migration | Resetting a dev database (destructive!) |
| `php artisan route:list` | Lists every registered route | Checking routes exist/are named correctly |
| `php artisan tinker` | Opens an interactive PHP shell with the app loaded | Quickly testing Eloquent queries |

## 14. Laravel Concepts Learned

- **Eloquent Model** — `Task.php` is a PHP class that represents the `tasks`
  table. Laravel matches the model name to a table by pluralising it
  (`Task` → `tasks`), so no manual configuration was needed.
- **`$fillable`** — a whitelist of attributes that can be mass-assigned via
  `Task::create($data)` or `$task->update($data)`, protecting against
  unexpected form fields being saved.
- **Route model binding** — writing `show(Task $task)` in the controller lets
  Laravel automatically fetch the matching `Task` by its `{task}` ID from the
  URL (or return a 404 if it doesn't exist) before the method body runs.
- **Validation** — `$request->validate([...])` checks incoming form data
  against rules (`required`, `max:255`, `in:pending,completed`) before it ever
  touches the database, and automatically redirects back with errors if it fails.
- **CSRF protection** — `@csrf` in every form outputs a hidden token Laravel
  checks on submission, blocking forged requests from other sites.
- **Session flash data** — `->with('success', 'Task created successfully.')`
  stores a one-time message for the *next* request only; the layout displays
  it once, then Laravel clears it automatically.
- **`old()`** — repopulates a form field with its previous value after a
  failed validation redirect, so the user doesn't have to retype everything.

## 15. How the Request Works

Example: loading the task list at `GET /tasks`.

```
Browser
  ↓
Route (routes/web.php: Route::resource('tasks', TaskController::class))
  ↓
TaskController@index
  ↓
Task Model  ->  Task::all()
  ↓
MySQL  (SELECT * FROM tasks)
  ↓
TaskController  (passes $tasks to the view)
  ↓
Blade View  (tasks/index.blade.php renders the HTML)
  ↓
HTTP Response  (rendered HTML page)
  ↓
Browser
```

## 16. What I Learned

Building this project walked through the full Laravel request lifecycle: a
URL maps to a named route, the route hands off to a controller method, the
controller uses an Eloquent model to talk to MySQL, and the result is handed
to a Blade view for rendering. Along the way, resource routing, request
validation, CSRF protection, route model binding, and flash messaging all
came together to make a small but complete CRUD application — the same
pattern used in much larger Laravel apps.

## 17. Future Improvements

Ideas to extend this project once the basics feel solid:

- Add authentication (e.g. Laravel Breeze)
- Add a task priority field
- Add a due date field
- Add search/filtering
- Add pagination
- Add relationships (e.g. tasks belonging to a user or project)
- Convert it into an API (using API Resources)
- Add automated tests (Pest)

