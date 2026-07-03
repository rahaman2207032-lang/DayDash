<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'name')->where(fn ($query) => $query->where('user_id', Auth::id())),
            ],
        ]);

        $category = Category::create([
            'categoryname' => $validated['name'],
            'name' => $validated['name'],
            'user_id' => Auth::id(),
        ]);

        return redirect()
            ->route('dashboard', ['setup_category' => $category->id])
            ->with('success', 'Category created successfully.');
    }

    public function assign(Request $request, Category $category): RedirectResponse
    {
        abort_unless($category->user_id === Auth::id(), 403);

        $validated = $request->validate([
            'task_ids' => ['nullable', 'array'],
            'task_ids.*' => [
                'integer',
                Rule::exists('tasks', 'id')->where(fn ($query) => $query->where('user_id', Auth::id())),
            ],
        ]);

        $taskIds = $validated['task_ids'] ?? [];

        if ($taskIds !== []) {
            Task::query()
                ->where('user_name', Auth::user()?->name)
                ->whereIn('id', $taskIds)
                ->update([
                    'category' => $category->name,
                ]);
        }

        return redirect()
            ->route('dashboard', ['category' => $category->id])
            ->with('success', 'Tasks assigned to category successfully.');
    }
}
