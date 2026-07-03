<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\TaskController;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/auth/login', function () {
    return view('auth.login');
});

Route::get('/auth/register', function () {
    return view('auth.register');
});

Route::post('/login', LoginController::class)->name('login.store');
Route::post('/register', RegisterController::class)->name('register.store');

Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
Route::put('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
Route::patch('/tasks/{task}/toggle', [TaskController::class, 'toggle'])->name('tasks.toggle');
Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');

Route::get('/dashboard', function (Request $request) {
    $sort = $request->query('sort', 'priority');

    $tasks = match ($sort) {
        'due_date' => Task::query()->orderByRaw('`due date` asc')->get(),
        'title_asc' => Task::query()->orderBy('title')->get(),
        'title_desc' => Task::query()->orderByDesc('title')->get(),
        'newest_first' => Task::query()->latest()->get(),
        'oldest_first' => Task::query()->oldest()->get(),
        default => Task::query()
            ->orderByRaw("CASE `priority` WHEN 'high' THEN 1 WHEN 'medium' THEN 2 WHEN 'low' THEN 3 ELSE 4 END")
            ->get(),
    };

    return view('dashboard', [
        'allTasks' => $tasks,
        'pendingTasks' => $tasks->where('state', 'pending')->values(),
        'completedTasks' => $tasks->where('state', 'completed')->values(),
    ]);
})->name('dashboard');