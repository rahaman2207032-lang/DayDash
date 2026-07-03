@props([
'completed' => false
])

<div class="bg-white dark:bg-zinc-900 rounded-2xl border border-gray-200 dark:border-zinc-800 shadow-sm p-5">

    <div class="flex justify-between items-start">

        <div class="flex items-start gap-4">

            <!-- Checkbox -->
            <input
                type="checkbox"
                {{ $completed ? 'checked' : '' }}
                class="mt-1 w-5 h-5 rounded text-primary focus:ring-primary">

            <div>

                <!-- Title -->
                <h3 class="text-lg font-bold
                    {{ $completed ? 'line-through text-gray-400 dark:text-gray-500' : '' }}">

                    DEMO

                </h3>

                <!-- Description -->
                <p class="text-gray-500 mt-1">

                    Description

                </p>

            </div>

        </div>

        <div x-data="{ open: false }" class="relative">

            <button @click="open = !open">
                ⋮
            </button>

            <div
                x-show="open"
                @click.away="open = false"
                class="absolute right-0 mt-2 w-40 bg-white dark:bg-zinc-900 rounded-xl shadow-lg border">

                <button @click="
                        open=false;
                        openEditModal=true;
                    "
                    class="w-full text-left px-4 py-2 text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-zinc-800 hover:text-primary transition">
                    ✏ Edit Task
                </button>

                <button @click="
                        open=false;
                        openDeleteModal=true;
                    "
                    class="w-full text-left px-4 py-2 text-red-500 hover:bg-red-50 dark:hover:bg-red-900/20 transition">
                    🗑 Delete Task
                </button>

            </div>

        </div>

    </div>

    <div class="flex gap-3 mt-5">

        <span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-sm">
            Priority
        </span>

        <span class="px-3 py-1 rounded-full bg-blue-100 text-blue-700 text-sm">
            Date
        </span>

        <span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-sm">
            Category
        </span>

    </div>

</div>