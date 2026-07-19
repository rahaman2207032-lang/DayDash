<!-- Edit Task Modal -->
<div
    x-show="openEditModal"
    x-transition
    class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm"
    style="display: none;">

    <!-- Modal -->
    <div
        @click.away="openEditModal = false"
        class="w-full max-w-lg bg-white dark:bg-zinc-900 rounded-2xl shadow-2xl border border-gray-200 dark:border-zinc-700 p-6 md:p-8">

        <!-- Header -->
        <div class="flex justify-between items-center mb-6">

            <h2 class="text-xl md:text-2xl font-bold">
                Edit Task
            </h2>

            <button
                @click="openEditModal = false"
                class="text-xl md:text-2xl text-gray-500 hover:text-red-500">

                &times;

            </button>

        </div>

        <form
            :action="selectedTask.id ? `/tasks/${selectedTask.id}` : '#'"
            method="POST">

            @csrf
            @method('PUT')

            <!-- Title -->
            <div class="mb-5">

                <label class="block mb-2 font-semibold">
                    Title
                </label>

                <input
                    type="text"
                    name="title"
                    x-model="selectedTask.title"
                    class="w-full rounded-xl border border-gray-300 dark:border-zinc-700
                           bg-white dark:bg-zinc-800
                           px-3 md:px-4 py-2 md:py-3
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
                    name="description"
                    x-model="selectedTask.description"
                    class="w-full rounded-xl border border-gray-300 dark:border-zinc-700
                           bg-white dark:bg-zinc-800
                           px-3 md:px-4 py-2 md:py-3
                           resize-none
                           focus:outline-none
                           focus:ring-2
                          focus:ring-primary"></textarea>

            </div>

            <!-- Due Date -->
            <div class="mb-5">

                <label class="block mb-2 font-semibold">
                    Due Date
                </label>

                <input
                    type="date"
                    name="due_date"
                    x-model="selectedTask.due_date"
                    class="w-full rounded-xl border border-gray-300 dark:border-zinc-700
                           bg-white dark:bg-zinc-800
                           px-3 md:px-4 py-2 md:py-3
                           focus:outline-none
                           focus:ring-2
                           focus:ring-primary">

            </div>

            <!-- Priority -->
            <div class="mb-5">

                <label class="block mb-3 font-semibold">
                    Priority
                </label>

                <div class="flex gap-4 md:gap-8">

                    <label class="flex items-center gap-2 cursor-pointer">
                        <input
                            type="radio"
                            name="priority"
                            value="low"
                            x-model="selectedTask.priority"
                            class="text-primary">

                        Low
                    </label>

                    <label class="flex items-center gap-2 cursor-pointer">
                        <input
                            type="radio"
                            name="priority"
                            value="medium"
                            x-model="selectedTask.priority"
                            class="text-primary">

                        Medium
                    </label>

                    <label class="flex items-center gap-2 cursor-pointer">
                        <input
                            type="radio"
                            name="priority"
                            value="high"
                            x-model="selectedTask.priority"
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
                    name="category"
                    x-model="selectedTask.category"
                    class="w-full rounded-xl border border-gray-300 dark:border-zinc-700
                           bg-white dark:bg-zinc-800
                           px-3 md:px-4 py-2 md:py-3
                           focus:outline-none
                           focus:ring-2
                           focus:ring-primary">

                    <option value="" selected disabled>
                        Select Category
                    </option>
                    @foreach ($categories as $category)
                    <option value="{{ $category->name }}">
                        {{ $category->name }}
                    </option>
                    @endforeach

                </select>

            </div>

            <!-- Buttons -->
            <div class="flex justify-end gap-3 md:gap-4">

                <button
                    type="button"
                    @click="openEditModal=false"
                    class="px-4 md:px-6 py-2 md:py-3 rounded-xl bg-gray-200 dark:bg-zinc-700 hover:bg-gray-300">

                    Cancel

                </button>

                <button
                    type="submit"
                    class="px-4 md:px-6 py-2 md:py-3 rounded-xl bg-primary text-white hover:opacity-90">

                    Save Changes

                </button>

            </div>

        </form>

    </div>

</div>