<!-- Edit Task Modal -->
<div
    x-show="openEditModal"
    x-transition
    class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm"
    style="display: none;">

    <!-- Modal -->
    <div
        @click.away="openEditModal = false"
        class="w-full max-w-lg bg-white dark:bg-zinc-900 rounded-2xl shadow-2xl border border-gray-200 dark:border-zinc-700 p-8">

        <!-- Header -->
        <div class="flex justify-between items-center mb-6">

            <h2 class="text-2xl font-bold">
                Edit Task
            </h2>

            <button
                @click="openEditModal = false"
                class="text-2xl text-gray-500 hover:text-red-500">

                &times;

            </button>

        </div>

        <!-- Backend: Replace # with route('tasks.update') -->
        <form action="#" method="POST">

            @csrf
            @method('PUT')

            <!-- Backend: Populate task details -->

            <!-- Title -->
            <div class="mb-5">

                <label class="block mb-2 font-semibold">
                    Title
                </label>

                <input
                    type="text"
                    value="Demo"
                    class="w-full rounded-xl border border-gray-300 dark:border-zinc-700
                           bg-white dark:bg-zinc-800
                           px-4 py-3
                           focus:outline-none
                           focus:ring-2
                           focus:ring-primary">

            </div>

            <!-- Description -->
            <div class="mb-5">

                <label class="block mb-2 font-semibold">
                    Description
                </label>

                <textarea
                    rows="4"
                    class="w-full rounded-xl border border-gray-300 dark:border-zinc-700
                           bg-white dark:bg-zinc-800
                           px-4 py-3
                           resize-none
                           focus:outline-none
                           focus:ring-2
                           focus:ring-primary">Description</textarea>

            </div>

            <!-- Due Date -->
            <div class="mb-5">

                <label class="block mb-2 font-semibold">
                    Due Date
                </label>

                <input
                    type="date"
                    value="2026-07-12"
                    class="w-full rounded-xl border border-gray-300 dark:border-zinc-700
                           bg-white dark:bg-zinc-800
                           px-4 py-3
                           focus:outline-none
                           focus:ring-2
                           focus:ring-primary">

            </div>

            <!-- Priority -->
            <div class="mb-5">

                <label class="block mb-3 font-semibold">
                    Priority
                </label>

                <div class="flex gap-8">

                    <label class="flex items-center gap-2 cursor-pointer">
                        <input
                            type="radio"
                            name="priority"
                            checked
                            class="text-primary">

                        Low
                    </label>

                    <label class="flex items-center gap-2 cursor-pointer">
                        <input
                            type="radio"
                            name="priority"
                            class="text-primary">

                        Medium
                    </label>

                    <label class="flex items-center gap-2 cursor-pointer">
                        <input
                            type="radio"
                            name="priority"
                            class="text-primary">

                        High
                    </label>

                </div>

            </div>

            <!-- Category -->
            <div class="mb-8">

                <label class="block mb-2 font-semibold">
                    Category
                </label>

                <!-- Backend: Load categories from database -->

                <select
                    class="w-full rounded-xl border border-gray-300 dark:border-zinc-700
                           bg-white dark:bg-zinc-800
                           px-4 py-3
                           focus:outline-none
                           focus:ring-2
                           focus:ring-primary">

                    <option>Study</option>
                    <option>Personal</option>
                    <option>Work</option>

                </select>

            </div>

            <!-- Buttons -->
            <div class="flex justify-end gap-4">

                <button
                    type="button"
                    @click="openEditModal=false"
                    class="px-6 py-3 rounded-xl bg-gray-200 dark:bg-zinc-700 hover:bg-gray-300">

                    Cancel

                </button>

                <button
                    type="submit"
                    class="px-6 py-3 rounded-xl bg-primary text-white hover:opacity-90">

                    Save Changes

                </button>

            </div>

        </form>

    </div>

</div>