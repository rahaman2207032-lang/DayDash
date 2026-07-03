@php
    $currentSort = request('sort', 'priority');
    $currentDate = request('date');
    $currentSearch = request('search');
    $selectedCategoryId = request('category');
@endphp

<aside
    x-data="{
        addingCategory: {{ $setupCategory ? 'true' : 'false' }}
    }"
    class="w-72 bg-white dark:bg-zinc-900 border-r border-gray-200 dark:border-zinc-800 flex flex-col">

    <!-- Sidebar Header -->
    <div class="px-8 py-6 border-b border-gray-200 dark:border-zinc-800">

        <h1 class="text-3xl font-extrabold text-yellow-600 dark:text-yellow-500">
            DayDash
        </h1>

    </div>

    <!-- Navigation -->
    <nav class="flex-1 px-4 py-6 overflow-y-auto">

        <a
            href="{{ route('dashboard', array_filter(['sort' => $currentSort, 'date' => $currentDate, 'search' => $currentSearch])) }}"
            class="flex items-center gap-3 px-4 py-3 rounded-xl w-full text-left font-medium transition cursor-pointer {{ blank($selectedCategoryId) ? 'bg-primary text-white shadow' : 'hover:bg-gray-100 dark:hover:bg-zinc-800' }}">

            <span class="text-xl">📋</span>

            <span>All Tasks</span>

        </a>

        <div class="mt-8">

            <div class="flex items-center justify-between mb-3 px-2">

                <h3 class="text-sm uppercase tracking-wider font-semibold text-gray-500">
                    Categories
                </h3>

            </div>

            @forelse ($categories as $category)
                <a
                    href="{{ route('dashboard', array_filter(['sort' => $currentSort, 'date' => $currentDate, 'search' => $currentSearch, 'category' => $category->id])) }}"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl w-full text-left font-medium transition cursor-pointer mt-2 {{ (string) $selectedCategoryId === (string) $category->id ? 'bg-primary text-white shadow' : 'hover:bg-gray-100 dark:hover:bg-zinc-800' }}">

                    <span class="text-xl">🏷</span>

                    <span class="truncate">{{ $category->name }}</span>

                </a>
            @empty
                <div class="px-2 py-3 text-sm text-gray-500">
                    No categories yet.
                </div>
            @endforelse

            <div
                x-show="addingCategory"
                x-transition
                class="mt-4 rounded-xl border border-gray-300 dark:border-zinc-700 p-4">

                <form action="{{ route('categories.store') }}" method="POST">

                    @csrf

                    <input
                        type="text"
                        name="name"
                        placeholder="Category Name"
                        required
                        class="w-full rounded-lg border border-gray-300 dark:border-zinc-700
                       bg-white dark:bg-zinc-800
                       px-3 py-2
                       focus:outline-none
                       focus:ring-2
                       focus:ring-primary">

                    <div class="flex justify-end gap-2 mt-3">

                        <button
                            type="button"
                            @click="addingCategory = false"
                            class="px-4 py-2 rounded-lg bg-gray-200 dark:bg-zinc-700 hover:bg-gray-300 transition cursor-pointer">

                            Cancel

                        </button>

                        <button
                            type="submit"
                            class="px-4 py-2 rounded-lg bg-primary text-white hover:opacity-90 transition cursor-pointer">

                            Add

                        </button>

                    </div>

                </form>

            </div>

            <button
                x-show="!addingCategory"
                @click="addingCategory = true"
                class="mt-4 w-full flex items-center justify-center gap-2
               rounded-xl border-2 border-dashed
               border-primary text-primary
               py-3 font-medium
               hover:bg-primary hover:text-white
               transition cursor-pointer">

                <span class="text-lg">+</span>

                Add Category

            </button>

            @if ($setupCategory)
                <div class="mt-6 rounded-2xl border border-primary/20 bg-primary/5 p-4">
                    <div class="flex items-center justify-between gap-3 mb-4">
                        <div>
                            <p class="text-sm font-semibold text-primary">New category</p>
                            <h4 class="text-lg font-bold">{{ $setupCategory->name }}</h4>
                        </div>
                        <span class="text-xs uppercase tracking-wide text-gray-500">Select tasks</span>
                    </div>

                    <form action="{{ route('categories.assign', $setupCategory) }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PATCH')

                        <div class="max-h-72 overflow-y-auto space-y-2 pr-1">
                            @forelse ($assignableTasks as $task)
                                <label class="flex items-center gap-3 rounded-xl border border-gray-200 dark:border-zinc-700 bg-white dark:bg-zinc-900 px-3 py-2 cursor-pointer">
                                    <input
                                        type="checkbox"
                                        name="task_ids[]"
                                        value="{{ $task->id }}"
                                        @checked($task->category === $setupCategory->name)
                                        class="rounded border-gray-300 text-primary focus:ring-primary">

                                    <span class="min-w-0">
                                        <span class="block font-medium truncate">{{ $task->title }}</span>
                                        <span class="block text-xs text-gray-500 truncate">{{ $task->priority }} priority</span>
                                    </span>
                                </label>
                            @empty
                                <div class="rounded-xl border border-dashed border-gray-300 dark:border-zinc-700 p-4 text-sm text-gray-500">
                                    No tasks available yet.
                                </div>
                            @endforelse
                        </div>

                        <button
                            type="submit"
                            class="w-full px-4 py-3 rounded-xl bg-primary text-white font-medium hover:opacity-90 transition cursor-pointer">

                            Save Tasks

                        </button>
                    </form>
                </div>
            @endif

        </div>

    </nav>

    <div class="border-t border-gray-200 dark:border-zinc-800 p-4">

        <a href="#"
            class="flex items-center gap-3 px-4 py-3 rounded-xl
                   hover:bg-gray-100 dark:hover:bg-zinc-800 transition">

            <span class="text-lg">⚙️</span>

            <span>Settings</span>

        </a>

    </div>

</aside>