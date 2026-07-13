<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class MetricsController extends Controller
{
    public function showDashboard()
    {
        $user = Auth::user();
        $today = Carbon::today();

        // ----------------------------------------------------
        // 1. TODAY'S PROGRESS CARD
        // ----------------------------------------------------
        $todayTasksQuery = Task::where('user_id', $user->id)
            ->whereDate('created_at', $today);

        $todayTotal = (clone $todayTasksQuery)->count();
        $todayCompleted = (clone $todayTasksQuery)->where('is_completed', true)->count();
        
        $todayPercentage = $todayTotal > 0 ? round(($todayCompleted / $todayTotal) * 100) : 0;

        // ----------------------------------------------------
        // 2. TASK SUMMARY CARD (Today, Week, Month)
        // ----------------------------------------------------
        $summary = [
            'today' => $this->getMetricsForPeriod($user->id, $today, Carbon::now()->endOfDay()),
            'week'  => $this->getMetricsForPeriod($user->id, Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()),
            'month' => $this->getMetricsForPeriod($user->id, Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()),
        ];

        // ----------------------------------------------------
        // 3. CURRENT STREAK ALGORITHM (Using updated_at)
        // ----------------------------------------------------
        $streak = $this->calculateStreak($user->id);

        // ----------------------------------------------------
        // PASS DATA TO THE BLADE VIEW
        // ----------------------------------------------------
        return view('dashboard', [
            'progress' => [
                'percentage' => $todayPercentage,
                'completed'  => $todayCompleted,
                'total'      => $todayTotal
            ],
            'summary' => $summary,
            'streak'  => $streak
        ]);
    }

    /**
     * Helper to retrieve Total, Completed, and Pending tasks for a date range.
     */
    private function getMetricsForPeriod($userId, $startDate, $endDate)
    {
        $tasks = Task::where('user_id', $userId)
            ->whereBetween('created_at', [$startDate, $endDate])
            ->get();

        $total = $tasks->count();
        $completed = $tasks->where('is_completed', true)->count();
        $pending = $total - $completed;

        return [
            'total'     => $total,
            'completed' => $completed,
            'pending'   => $pending
        ];
    }

    /**
     * Helper to track successive daily task logs.
     */
    private function calculateStreak($userId)
    {
        // Gather unique formatted dates when tasks were marked true
        $completedDates = Task::where('user_id', $userId)
            ->where('is_completed', true)
            ->selectRaw('DATE(updated_at) as date')
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->pluck('date')
            ->map(fn($date) => Carbon::parse($date));

        if ($completedDates->isEmpty()) {
            return 0;
        }

        $today = Carbon::today();
        $yesterday = Carbon::yesterday();
        $latestCompletionDate = $completedDates->first();

        // Halt if no tasks were resolved today or yesterday
        if (!$latestCompletionDate->equalTo($today) && !$latestCompletionDate->equalTo($yesterday)) {
            return 0;
        }

        $streak = 1;
        
        // Loop down through dates verifying consecutive 1-day spacing gaps
        for ($i = 0; $i < $completedDates->count() - 1; $i++) {
            $current = $completedDates[$i];
            $next = $completedDates[$i + 1];

            if ($current->diffInDays($next) === 1) {
                $streak++;
            } else {
                break;
            }
        }

        return $streak;
    }
}
