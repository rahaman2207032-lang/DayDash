@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="flex flex-col lg:flex-row gap-6 min-w-0">

    <div
        x-data="{
        openTaskModal: false,
        openEditModal: false,
        openDeleteModal: false,
        showCompleteModal: {{ session('completed') ? 'true' : 'false' }},
        tab: 'pending',
        selectedTask: {
            id: null,
            title: '',
            description: '',
            due_date: '',
            priority: 'low',
            category: ''
        },
        openEditTask(task) {
            this.selectedTask = task;
            this.openEditModal = true;
        },
        openDeleteTask(task) {
            this.selectedTask = task;
            this.openDeleteModal = true;
        }
    }"
        class="flex-1 min-w-0 space-y-6">

        {{-- Calendar --}}
        @include('components.calendar')


        <!-- Top Bar -->
        <div class="flex flex-col md:flex-row justify-between items-center gap-4">

            <!-- Tabs -->
            <!-- Tabs -->
            <div class="flex items-center rounded-xl bg-gray-100 dark:bg-zinc-800 p-1">

                <button
                    @click="tab = 'pending'"
                    :class="tab === 'pending'
                    ? 'bg-white dark:bg-zinc-900 shadow text-primary'
                    : 'text-gray-500 hover:text-primary'"
                    class="h-10 md:h-12 px-4 md:px-6 rounded-lg md:rounded-xl text-sm md:text-base font-medium transition-all duration-200">

                    Pending

                </button>

                <button
                    @click="tab = 'completed'"
                    :class="tab === 'completed'
                    ? 'bg-white dark:bg-zinc-900 shadow text-primary'
                    : 'text-gray-500 hover:text-primary'"
                    class="h-10 md:h-12 px-4 md:px-6 rounded-lg md:rounded-xl text-sm md:text-base font-medium transition-all duration-200">

                    Completed

                </button>

            </div>

            <!-- Right Side -->
            <div class="flex gap-3">

                <!-- Sort -->
                <form method="GET" action="{{ route('dashboard') }}">
                    @if (request()->filled('date'))
                    <input type="hidden" name="date" value="{{ request('date') }}">
                    @endif

                    @if (request()->filled('search'))
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    @endif

                    @if (request()->filled('category'))
                    <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif

                    @if (request()->filled('setup_category'))
                    <input type="hidden" name="setup_category" value="{{ request('setup_category') }}">
                    @endif

                    <select
                        name="sort"
                        onchange="this.form.submit()"
                        class="cursor-pointer rounded-lg md:rounded-xl border border-gray-300 dark:border-zinc-700
                        bg-white dark:bg-zinc-900
                        h-10 md:h-12 px-3 md:px-4 text-sm md:text-base
                        focus:outline-none
                        focus:ring-2
                        focus:ring-primary">

                        <option value="priority" @selected(request('sort', 'priority' )==='priority' )>Priority</option>

                        <option value="due_date" @selected(request('sort')==='due_date' )>Due date</option>

                        <option value="title_asc" @selected(request('sort')==='title_asc' )>Title (A-Z)</option>

                        <option value="title_desc" @selected(request('sort')==='title_desc' )>Title (Z-A)</option>

                        <option value="newest_first" @selected(request('sort')==='newest_first' )>Newest first</option>

                        <option value="oldest_first" @selected(request('sort')==='oldest_first' )>Oldest first</option>

                    </select>
                </form>

                <!-- Add Task -->
                <button
                    @click="openTaskModal = true"
                    class="h-10 md:h-12 bg-primary text-white px-4 md:px-6 rounded-lg md:rounded-xl text-sm md:text-base hover:opacity-90 transition flex items-center">

                    + Add Task

                </button>

            </div>

        </div>

        <!-- Task List -->
        <!-- Pending -->
        <div
            x-show="tab === 'pending'"
            class="grid lg:grid-cols-1 gap-6">

            @forelse ($pendingTasks as $task)
            @include('components.task-card', ['task' => $task])
            @empty

            <div
                class="flex flex-col items-center justify-center
           rounded-2xl
           border border-dashed border-gray-300 dark:border-zinc-700
           bg-white dark:bg-zinc-900
           p-6 md:p-10
           text-center">


                <!-- Success Icon -->
                <div
                    class="w-20 h-20 rounded-full
               bg-green-100 dark:bg-green-900/30
               flex items-center justify-center
               mb-6
               animate-bounce">

                    <span class="text-5xl">
                        ✓
                    </span>

                </div>


                <!-- Message -->
                <h3 class="text-xl md:text-2xl font-bold">
                    You're all caught up! 🎉
                </h3>


                <p class="mt-2 md:mt-3 text-sm md:text-base text-gray-500 dark:text-gray-400 max-w-sm">

                    No pending tasks left.
                    Enjoy your free time or create a new goal.
                </p>
            </div>

            @endforelse

        </div>

        <!-- Completed -->
        <div
            x-show="tab === 'completed'"
            class="grid lg:grid-cols-1 gap-6">

            @forelse ($completedTasks as $task)
            @include('components.task-card', ['task' => $task])
            @empty
            <div class="rounded-2xl border border-dashed border-gray-300 dark:border-zinc-700 p-6 text-gray-500">
                No completed tasks found.
            </div>
            @endforelse

        </div>

        @include('components.task-modal')
        @include('components.edit-task-modal')
        @include('components.delete-task-modal')

        <!-- Completion Modal -->
        <div
            x-show="showCompleteModal"
            x-transition
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/40"
            style="display:none;">

            <div
                class="bg-white dark:bg-zinc-900 rounded-3xl p-6 md:p-10 text-center shadow-xl w-full max-w-sm">


                <div
                    class="mx-auto w-20 h-20 md:w-24 md:h-24 rounded-full
                   bg-green-100
                   flex items-center justify-center
                   animate-bounce">

                    <span class="text-4xl md:text-5xl text-green-600">
                        ✓
                    </span>

                </div>


                <h2 class="text-2xl md:text-3xl font-bold mt-4 md:mt-6">
                    Good job! 🎉
                </h2>


                <p class="mt-2 md:mt-3 text-sm md:text-base text-gray-500">
                    Another task completed.
                    Keep your momentum going!
                </p>


                <button
                    @click="showCompleteModal=false"
                    class="mt-4 md:mt-6 px-4 md:px-6 py-2 md:py-3 rounded-xl
                   bg-primary text-white">

                    Continue

                </button>


            </div>

        </div>

    </div>

    <div class="w-full lg:w-72 shrink-0">
        @include('components.progress-metric')
    </div>
</div>

@endsection

@if(session('completed'))
<script>
    document.addEventListener('alpine:init', () => {

        Alpine.data('dashboard', () => ({
            init() {
                this.showCompleteModal = true;
            }
        }));

    });
</script>
@endif