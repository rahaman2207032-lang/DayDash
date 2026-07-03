<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\TaskController;
use App\Models\Task;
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

Route::get('/dashboard', function () {
    $tasks = Task::latest()->get();

    return view('dashboard', [
        'allTasks' => $tasks,
        'pendingTasks' => $tasks->where('state', 'pending')->values(),
        'completedTasks' => $tasks->where('state', 'completed')->values(),
    ]);
})->name('dashboard');