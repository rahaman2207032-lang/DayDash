<!-- Delete Task Modal -->
<div
    x-show="openDeleteModal"
    x-transition
    class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm"
    style="display:none;">

    <!-- Modal -->
    <div
        @click.away="openDeleteModal = false"
        class="w-full max-w-md bg-white dark:bg-zinc-900 rounded-2xl shadow-2xl border border-gray-200 dark:border-zinc-700 p-6 md:p-8">

        <!-- Icon -->
        <div class="flex justify-center mb-5">

            <div class="w-16 h-16 rounded-full bg-red-100 flex items-center justify-center">

                <span class="text-3xl text-red-600">
                    🗑
                </span>

            </div>

        </div>

        <!-- Title -->
        <h2 class="text-xl md:text-2xl font-bold text-center mb-3">

            Delete Task

        </h2>

        <!-- Message -->
        <p class="text-center text-gray-500 mb-8">

            Are you sure you want to delete this task?

            <br>

            <span class="font-semibold text-gray-700 dark:text-gray-300" x-text="selectedTask.title"></span>

            <br><br>

            This action cannot be undone.

        </p>

        <form
            :action="selectedTask.id ? `/tasks/${selectedTask.id}` : '#'"
            method="POST">

            @csrf
            @method('DELETE')

            <div class="flex justify-center gap-4">

                <button
                    type="button"
                    @click="openDeleteModal = false"
                    class="px-4 md:px-6 py-2 md:py-3 rounded-xl bg-gray-200 dark:bg-zinc-700 hover:bg-gray-300 transition">

                    Cancel

                </button>

                <button
                    type="submit"
                    class="px-4 md:px-6 py-2 md:py-3 rounded-xl bg-red-600 text-white hover:bg-red-700 transition">

                    Delete

                </button>

            </div>

        </form>

    </div>

</div>