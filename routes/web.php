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
use Carbon\Carbon;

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

        // --- Fetch Categories ---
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

        // --- Fetch Main Dashboard Tasks ---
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


        // =========================================================================
        // BACKEND METRICS COMPUTATION (Merged from MetricsController logic)
        // =========================================================================
        $today = Carbon::today();

        // Note: Based on your main logic, tasks are grouped under user_name rather than user_id
        $metricsBaseQuery = Task::where('user_name', $userName);

        // 1. TODAY'S PROGRESS CARD
        $todayTasksQuery = (clone $metricsBaseQuery)->whereDate('created_at', $today);
        $todayTotal = $todayTasksQuery->count();
        $todayCompleted = (clone $todayTasksQuery)->where('state', 'completed')->count();
        $todayPercentage = $todayTotal > 0 ? round(($todayCompleted / $todayTotal) * 100) : 0;

        // 2. TASK SUMMARY CARD HELPER (Using 'state' match to align with your setup)
        $getPeriodMetrics = function ($startDate, $endDate) use ($metricsBaseQuery) {
            $periodTasks = (clone $metricsBaseQuery)->whereBetween('created_at', [$startDate, $endDate])->get();
            $total = $periodTasks->count();
            $completed = $periodTasks->where('state', 'completed')->count();
            return [
                'total'     => $total,
                'completed' => $completed,
                'pending'   => $total - $completed
            ];
        };

        $summary = [
            'today' => $getPeriodMetrics($today, Carbon::now()->endOfDay()),
            'week'  => $getPeriodMetrics(Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()),
            'month' => $getPeriodMetrics(Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()),
        ];

        // 3. CURRENT STREAK ALGORITHM
        $completedDates = Task::where('user_name', $userName)
            ->where('state', 'completed')
            ->selectRaw('DATE(updated_at) as date')
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->pluck('date')
            ->map(fn($date) => Carbon::parse($date));

        $streak = 0;
        if ($completedDates->isNotEmpty()) {
            $latestCompletionDate = $completedDates->first();
            
            // Check if streak is still active (tasks done either today or yesterday)
            if ($latestCompletionDate->equalTo($today) || $latestCompletionDate->equalTo(Carbon::yesterday())) {
                $streak = 1;
                for ($i = 0; $i < $completedDates->count() - 1; $i++) {
                    if ($completedDates[$i]->diffInDays($completedDates[$i + 1]) === 1) {
                        $streak++;
                    } else {
                        break;
                    }
                }
            }
        }
        // =========================================================================


        // --- Send Data to View ---
        return view('dashboard', [
            'allTasks' => $tasks,
            'pendingTasks' => $tasks->where('state', 'pending')->values(),
            'completedTasks' => $tasks->where('state', 'completed')->values(),
            'categories' => $categories,
            'selectedCategory' => $selectedCategory,
            'setupCategory' => $setupCategory,
            'search' => $search,
            'assignableTasks' => Task::query()->where('user_name', $userName)->orderBy('title')->get(),
            
            // Appending New Metrics Variables
            'progress' => [
                'percentage' => $todayPercentage,
                'completed'  => $todayCompleted,
                'total'      => $todayTotal
            ],
            'summary' => $summary,
            'streak'  => $streak
        ]);
    })->name('dashboard');
});
