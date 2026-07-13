<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\TaskController;
use App\Models\Category;
use App\Models\Task;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/auth/login', function () {
    return view('auth.login');
});

Route::get('/auth/register', function () {
    return view('auth.register');
});

Route::post('/logout', function (Request $request) {

    Auth::logout();

    $request->session()->invalidate();

    $request->session()->regenerateToken();

    return redirect('/');

})->name('logout');

Route::post('/login', LoginController::class)->name('login.store');
Route::post('/register', RegisterController::class)->name('register.store');

Route::middleware('auth')->group(function () {
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
    Route::put('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');
    Route::patch('/tasks/{task}/toggle', [TaskController::class, 'toggle'])->name('tasks.toggle');
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');

    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::patch('/categories/{category}/assign', [CategoryController::class, 'assign'])->name('categories.assign');

    Route::get('/dashboard', function (Request $request) {
        $sort = $request->query('sort', 'priority');
        $selectedDate = $request->query('date');
        $search = trim((string) $request->query('search', ''));
        $userId = Auth::id();
        $userName = Auth::user()?->name;

        $categories = Category::query()
            ->where('user_id', $userId)
            ->orderBy('name')
            ->get();

        $selectedCategory = null;
        if ($request->filled('category')) {
            $selectedCategory = $categories->firstWhere('id', $request->integer('category'));
        }

        $setupCategory = null;
        if ($request->filled('setup_category')) {
            $setupCategory = $categories->firstWhere('id', $request->integer('setup_category'));
        }

        $taskQuery = Task::query()->where('user_name', $userName);

        if ($selectedCategory) {
            $taskQuery->where('category', $selectedCategory->name);
        }

        if ($search !== '') {
            $taskQuery->where(function ($query) use ($search): void {
                $query->where('title', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        if ($request->filled('date')) {
            $taskQuery->where(function ($query) use ($selectedDate): void {
                $query->whereDate('created_at', $selectedDate)
                    ->orWhereDate('due date', $selectedDate);
            });
        }

        match ($sort) {
            'due_date' => $taskQuery->orderByRaw('`due date` asc'),
            'title_asc' => $taskQuery->orderBy('title'),
            'title_desc' => $taskQuery->orderByDesc('title'),
            'newest_first' => $taskQuery->latest(),
            'oldest_first' => $taskQuery->oldest(),
            default => $taskQuery->orderByRaw("CASE `priority` WHEN 'high' THEN 1 WHEN 'medium' THEN 2 WHEN 'low' THEN 3 ELSE 4 END"),
        };

        $tasks = $taskQuery->get();

        return view('dashboard', [
            'allTasks' => $tasks,
            'pendingTasks' => $tasks->where('state', 'pending')->values(),
            'completedTasks' => $tasks->where('state', 'completed')->values(),
            'categories' => $categories,
            'selectedCategory' => $selectedCategory,
            'setupCategory' => $setupCategory,
            'search' => $search,
            'assignableTasks' => Task::query()->where('user_name', $userName)->orderBy('title')->get(),
        ]);
    })->name('dashboard');
});