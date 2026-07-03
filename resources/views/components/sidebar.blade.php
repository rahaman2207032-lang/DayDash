<aside
    x-data="{
        selectedCategory: 'all',
        addingCategory: false
    }"
    class="w-72 bg-white dark:bg-zinc-900 border-r border-gray-200 dark:border-zinc-800 flex flex-col">

    <!-- Sidebar Header -->
    <div class="px-8 py-6 border-b border-gray-200 dark:border-zinc-800">

        <!-- Logo -->
        <h1 class="text-3xl font-extrabold text-yellow-600 dark:text-yellow-500">
            DayDash
        </h1>

    </div>

    <!-- Navigation -->
    <nav class="flex-1 px-4 py-6">

        <!-- All Tasks -->
        <button
            @click="selectedCategory = 'all'"
            :class="selectedCategory === 'all'
        ? 'bg-primary text-white shadow'
        : 'hover:bg-gray-100 dark:hover:bg-zinc-800'"
            class="flex items-center gap-3 px-4 py-3 rounded-xl w-full text-left font-medium transition cursor-pointer">

            <span class="text-xl">📋</span>

            <span>All Tasks</span>

        </button>

        <!-- Categories -->
        <div x-data="{ addingCategory: false }" class="mt-8">

            <div class="flex items-center justify-between mb-3 px-2">

                <h3 class="text-sm uppercase tracking-wider font-semibold text-gray-500">
                    Categories
                </h3>

            </div>

            <!-- Backend: Load categories from database -->

            {{-- Example:

            @foreach($categories as $category)

            <button
                @click="selectedCategory='{{ $category->id }}'"
                        :class="selectedCategory==='{{ $category->id }}'
            ? 'bg-primary text-white shadow'
            : 'hover:bg-gray-100 dark:hover:bg-zinc-800'"
            class="mt-2 flex items-center gap-3 px-4 py-3 rounded-xl w-full text-left transition cursor-pointer">

            📁 {{ $category->name }}

            </button>

            @endforeach

            --}}

            <!-- Add Category Form -->
            <div
                x-show="addingCategory"
                x-transition
                class="rounded-xl border border-gray-300 dark:border-zinc-700 p-4">

                <!-- Backend: Replace # with route('categories.store') -->
                <form>

                    @csrf

                    <input
                        type="text"
                        placeholder="Category Name"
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

            <!-- Add Category -->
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

        </div>

    </nav>

    <!-- Bottom -->
    <div class="border-t border-gray-200 dark:border-zinc-800 p-4">

        <a href="#"
            class="flex items-center gap-3 px-4 py-3 rounded-xl
                   hover:bg-gray-100 dark:hover:bg-zinc-800 transition">

            <span class="text-lg">⚙️</span>

            <span>Settings</span>

        </a>

    </div>

</aside>