@props([
    'task'
])

<div class="bg-white dark:bg-zinc-900 rounded-2xl border border-gray-200 dark:border-zinc-800 shadow-sm p-4 md:p-5">

    <div class="flex justify-between items-start">

        <div class="flex items-start gap-4">

            <!-- Checkbox -->
            <form action="{{ route('tasks.toggle', $task) }}" method="POST" class="mt-1" 
            @submit="showCompleteModal = true">
                @csrf
                @method('PATCH')

                <input
                    type="checkbox"
                    {{ $task->state === 'completed' ? 'checked' : '' }}
                    onchange="this.form.submit()"
                    class="w-5 h-5 rounded text-primary focus:ring-primary">
            </form>

            <div>

                <!-- Title -->
                <h3 class="text-base md:text-lg font-bold
                    {{ $task->state === 'completed' ? 'line-through text-gray-400 dark:text-gray-500' : '' }}">

                    {{ $task->title }}

                </h3>

                <!-- Description -->
                <p class="text-sm md:text-base text-gray-500 mt-1">

                    {{ $task->description ?? 'No description provided.' }}

                </p>

            </div>

        </div>

        <div x-data="{ open: false }" class="relative">

            <button type="button" @click="open = !open">
                ⋮
            </button>

            <div
                x-show="open"
                @click.away="open = false"
                class="absolute right-0 mt-2 w-40 bg-white dark:bg-zinc-900 rounded-xl shadow-lg border">

                <button type="button" @click="
                        open = false;
                        openEditTask(@js([
                            'id' => $task->id,
                            'title' => $task->title,
                            'description' => $task->description,
                            'due_date' => \Illuminate\Support\Carbon::parse($task->{'due date'})->format('Y-m-d'),
                            'priority' => $task->priority,
                            'category' => $task->category,
                        ]));
                    "
                    class="w-full text-left px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-zinc-800 hover:text-primary transition">
                    ✏ Edit Task
                </button>

                <button type="button" @click="
                        open = false;
                        openDeleteTask(@js([
                            'id' => $task->id,
                            'title' => $task->title,
                        ]));
                    "
                    class="w-full text-left px-4 py-2 text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 transition">
                    🗑 Delete Task
                </button>

            </div>

        </div>

    </div>

    <div class="flex flex-wrap gap-2 md:gap-3 mt-4 md:mt-5">

        <span class="px-2 md:px-3 py-0.5 md:py-1 rounded-full bg-red-100 text-red-700 text-xs md:text-sm">
            {{ ucfirst($task->priority) }}
        </span>

        <span class="px-2 md:px-3 py-0.5 md:py-1 rounded-full bg-blue-100 text-blue-700 text-xs md:text-sm">
            {{ \Illuminate\Support\Carbon::parse($task->{'due date'})->format('M d, Y') }}
        </span>

        <span class="px-2 md:px-3 py-0.5 md:py-1 rounded-full bg-green-100 text-green-700 text-xs md:text-sm">
            {{ $task->category }}
        </span>

    </div>

</div>