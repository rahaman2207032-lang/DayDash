<header class="bg-white dark:bg-zinc-900 border-b border-gray-200 dark:border-zinc-800 shadow-sm">

    <div class="flex items-center justify-between px-8 py-4">

        <!-- Left -->
        <div class="flex items-center space-x-10">

            <form
                action="{{ route('dashboard') }}"
                method="GET"
                class="w-full"
                x-data="{ search: @js(request('search', '')) }">

                @if (request()->filled('date'))
                <input type="hidden" name="date" value="{{ request('date') }}">
                @endif

                @if (request()->filled('category'))
                <input type="hidden" name="category" value="{{ request('category') }}">
                @endif

                @if (request()->filled('setup_category'))
                <input type="hidden" name="setup_category" value="{{ request('setup_category') }}">
                @endif

                @if (request()->filled('sort'))
                <input type="hidden" name="sort" value="{{ request('sort') }}">
                @endif

                <div class="relative hidden md:block">

                    <!-- Search Icon -->
                    <svg xmlns="http://www.w3.org/2000/svg"
                        class="absolute left-4 top-1/2 -translate-y-1/2 h-5 w-5 text-gray-400"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor">

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M21 21l-5-5m2-5a7 7 0 11-14 0a7 7 0 0114 0z" />

                    </svg>

                    <input
                        x-ref="searchInput"
                        x-model="search"
                        type="text"
                        name="search"
                        placeholder="Search tasks..."
                        class="w-80 rounded-xl border border-gray-200 dark:border-zinc-700
                   bg-gray-50 dark:bg-zinc-800
                   py-3 pl-11 pr-16
                   focus:outline-none
                   focus:ring-2
                   focus:ring-primary">

                    <!-- Clear Button -->
                    <div class="absolute right-2 top-1/2 -translate-y-1/2 flex items-center gap-2">

                        <!-- Search -->
                        <button
                            type="submit"
                            class="px-3 py-1 rounded-lg text-sm
               bg-primary text-white
               hover:opacity-90
               cursor-pointer">

                            Search

                        </button>

                        <!-- Clear -->
                        <button
                            x-show="search.length > 0"
                            type="button"
                            @click="search=''; $refs.searchInput.focus()"
                            class="text-gray-500 hover:text-red-500 cursor-pointer">

                            ✕

                        </button>

                    </div>

                </div>

            </form>

        </div>

        <!-- Right -->
        <div class="flex items-center space-x-5">

            <!-- Theme Toggle -->
            <button
                x-data="{ darkMode: localStorage.getItem('theme') === 'dark' }"
                @click="
                    darkMode = !darkMode;
                    localStorage.setItem('theme', darkMode ? 'dark' : 'light');

                    if (darkMode) {
                        document.documentElement.classList.add('dark')
                    } else {
                        document.documentElement.classList.remove('dark')
                    }
                "
                class="cursor-pointer w-10 h-10 rounded-full
                       bg-gray-100 dark:bg-zinc-800
                       hover:bg-gray-200 dark:hover:bg-zinc-700
                       transition">

                <span x-show="!darkMode" class="text-lg">🌙</span>
                <span x-show="darkMode" class="text-lg">☀️</span>

            </button>

            <!-- Profile -->
            <button
                class="cursor-pointer flex items-center space-x-3 rounded-full
                       bg-gray-100 dark:bg-zinc-800
                       px-3 py-2
                       hover:bg-gray-200 dark:hover:bg-zinc-700
                       transition">

                <div
                    class="w-9 h-9 rounded-full bg-primary
                           text-white flex items-center justify-center font-bold">

                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}

                </div>

                <div class="hidden lg:block text-left">

                    <p class="text-sm font-semibold">
                        {{ auth()->user()->name }}
                    </p>

                    <p class="text-xs text-gray-500">
                        Logged in
                    </p>

                </div>

            </button>

        </div>

    </div>

</header>