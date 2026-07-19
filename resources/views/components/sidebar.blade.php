@php
$currentSort = request('sort', 'priority');
$currentDate = request('date');
$currentSearch = request('search');
$selectedCategoryId = request('category');
@endphp

<!-- Mobile Backdrop -->
<div 
    x-show="sidebarOpen" 
    @click="sidebarOpen = false" 
    class="fixed inset-0 z-40 bg-black/50 md:hidden"
    style="display: none;">
</div>

<aside
    x-data="{
        addingCategory: {{ $setupCategory ? 'true' : 'false' }},
        showCategories: true,
        categories: @js($categories)
    }"
    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
    class="fixed inset-y-0 left-0 z-50 transform md:relative md:translate-x-0 transition duration-200 ease-in-out
           w-56 shrink-0 bg-white dark:bg-zinc-900 border-r border-gray-200 dark:border-zinc-800 flex flex-col">

    <!-- Sidebar Header -->
    <div class="px-8 h-20 flex flex-col justify-center border-b border-gray-200 dark:border-zinc-800">

        <h1 class="text-2xl md:text-3xl font-extrabold text-yellow-600 dark:text-yellow-500">
            DayDash
        </h1>

    </div>
    <!-- Navigation -->
    <nav class="flex-1 px-4 py-6 overflow-y-auto">
        <!-- All Tasks -->
        <a
            href="{{ route('dashboard', array_filter([
                'sort' => $currentSort,
                'date' => $currentDate,
                'search' => $currentSearch
            ])) }}"
            class="flex items-center gap-3 px-3 md:px-4 py-2 md:py-3 rounded-xl font-medium transition
            {{ blank($selectedCategoryId)
                ? 'bg-primary text-white shadow'
                : 'hover:bg-gray-100 dark:hover:bg-zinc-800' }}">

            <span class="text-lg md:text-xl">
                📋
            </span>

            <span>
                All Tasks
            </span>

        </a>
        <!-- Categories -->
        <div class="mt-8">

            <!-- Category Header -->
            <div
                @click="showCategories = !showCategories"
                class="flex items-center justify-between mb-3 px-2 cursor-pointer">

                <h3 class="text-sm uppercase tracking-wider font-semibold text-gray-500">
                    Categories
                </h3>
                <span
                    class="text-gray-500 transition-transform duration-200"
                    :class="showCategories ? 'rotate-180' : ''">

                    ▼

                </span>
            </div>
            <!-- Category List -->
            <div
                x-show="showCategories"
                x-transition
                class="space-y-2">

                @foreach($categories as $category)

                <div
                    x-data="{
                        openMenu:false,
                        editing:false,
                        deleted:false,
                        name:'{{ $category->name }}'
                    }"
                    x-show="!deleted"
                    class="relative flex items-center gap-2">

                    <!-- Category Button -->
                    <a
                        href="{{ route('dashboard', [
                            'category'=>$category->id
                        ]) }}"
                                            class="flex-1 flex items-center gap-3 px-3 md:px-4 py-2 md:py-3 rounded-xl
                        font-medium transition
                        {{ (string)$selectedCategoryId === (string)$category->id
                            ? 'bg-primary text-white shadow'
                            : 'hover:bg-gray-100 dark:hover:bg-zinc-800' }}">
                        <span class="text-lg md:text-xl">
                            🏷
                        </span>
                        <!-- Normal Name -->
                        <span
                            x-show="!editing"
                            class="truncate"
                            x-text="name">
                        </span>
                        <!-- Edit Input -->
                        <input
                            x-show="editing"
                            x-model="name"
                            @keydown.enter="editing=false"
                            class="w-full rounded-lg px-2 py-1 border
                            bg-white dark:bg-zinc-800">
                    </a>
                    <!-- Three Dot -->
                    <button
                        @click="openMenu=!openMenu"
                        class="w-8 h-8 rounded-lg
                        hover:bg-gray-100 dark:hover:bg-zinc-800">

                        ⋮

                    </button>
                    <!-- Menu -->
                    <div
                        x-show="openMenu"
                        x-transition
                        @click.away="openMenu=false"
                        class="absolute right-0 top-12 z-50
                        w-32
                        bg-white dark:bg-zinc-900
                        border border-gray-200 dark:border-zinc-700
                        rounded-xl shadow-lg overflow-hidden">
                        <!-- Edit -->
                        <button
                            @click="
                                editing=true;
                                openMenu=false
                            "
                            class="w-full text-left px-4 py-2
                            hover:bg-gray-100 dark:hover:bg-zinc-800">

                            ✏️ Edit

                        </button>
                        <!-- Delete -->
                        <button
                            @click="
                                deleted=true;
                                openMenu=false
                            "
                            class="w-full text-left px-4 py-2
                            text-red-500
                            hover:bg-red-50 dark:hover:bg-red-900/20">

                            🗑 Delete
                        </button>
                    </div>
                </div>
                @endforeach
            </div>
            <!-- Add Category Form -->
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
                        class="w-full rounded-lg border
                        bg-white dark:bg-zinc-800
                        px-3 py-2">


                    <div class="flex justify-end gap-2 mt-3">
                        <button
                            type="button"
                            @click="addingCategory=false"
                            class="px-4 py-2 rounded-lg bg-gray-200 dark:text-black">

                            Cancel

                        </button>
                        <button
                            type="submit"
                            class="px-4 py-2 rounded-lg bg-primary text-white">

                            Add

                        </button>
                    </div>
                </form>
            </div>
            <!-- Add Category Button -->
            <button
                x-show="!addingCategory"
                @click="addingCategory=true"
                class="mt-4 w-full flex items-center justify-center gap-2
                rounded-xl border-2 border-dashed
                border-primary text-primary
                py-2 md:py-3 font-medium
                hover:bg-primary hover:text-white transition">

                <span class="text-lg">
                    +
                </span>

                Add Category

            </button>
        </div>

    </nav>

    <div class="border-t border-gray-200 dark:border-zinc-800 p-4">

        <form method="POST" action="{{ route('logout') }}">

            @csrf

            <button
                type="submit"
                class="w-full flex items-center gap-3 px-3 md:px-4 py-2 md:py-3 rounded-xl
            hover:bg-gray-100 dark:hover:bg-zinc-800 transition">

                <span>
                    🚪
                </span>

                <span>
                    Log out
                </span>

            </button>

        </form>

    </div>
</aside>