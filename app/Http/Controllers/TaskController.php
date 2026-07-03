<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TaskController extends Controller
{
    public function store(Request $request): RedirectResponse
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

        Task::create($validated + [
            'due date' => $validated['due_date'],
            'state' => 'pending',
        ]);

        return redirect('/dashboard')->with('success', 'Task created successfully.');
    }

    public function toggle(Task $task): RedirectResponse
    {
        $task->update([
            'state' => $task->state === 'completed' ? 'pending' : 'completed',
        ]);

        return redirect()->back();
    }
}