<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class TaskController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $taskData = $this->validatedTaskData($request);

        Task::create($taskData + [
            'user_id' => Auth::id(),
            'user_name' => Auth::user()?->name,
            'state' => 'pending',
        ]);

        return redirect('/dashboard')->with('success', 'Task created successfully.');
    }

    public function update(Request $request, Task $task): RedirectResponse
    {
        $this->ensureTaskOwnership($task);

        $taskData = $this->validatedTaskData($request);

        $task->update($taskData);

        return redirect('/dashboard')->with('success', 'Task updated successfully.');
    }

    public function toggle(Task $task): RedirectResponse
    {
        $this->ensureTaskOwnership($task);

        $wasCompleted = $task->state === 'completed';

        $task->update([
            'state' => $wasCompleted ? 'pending' : 'completed',
        ]);

        if (!$wasCompleted) {
            return redirect()->back()->with('completed', true);
        }

        return redirect()->back();
    }

    public function destroy(Task $task): RedirectResponse
    {
        $this->ensureTaskOwnership($task);

        $task->delete();

        return redirect('/dashboard')->with('success', 'Task deleted successfully.');
    }

    private function validatedTaskData(Request $request): array
    {
        $request->merge([
            'due_date' => $request->input('due_date', $request->input('due date')),
        ]);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'due_date' => ['required', 'date'],
            'priority' => ['required', Rule::in(['low', 'medium', 'high'])],
            'category' => ['required', 'string', 'max:255'],
        ]);

        return [
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'due date' => $validated['due_date'],
            'priority' => $validated['priority'],
            'category' => $validated['category'],
        ];
    }

    private function ensureTaskOwnership(Task $task): void
    {
        abort_unless($task->user_name === Auth::user()?->name, 403);
    }
}
