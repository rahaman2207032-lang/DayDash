@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<div class="grid lg:grid-cols-4 gap-6 min-w-0">

    <div
        x-data="{
        openTaskModal: false,
        openEditModal: false,
        openDeleteModal: false,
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
        class="lg:col-span-3 min-w-0 space-y-6">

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
                    class="px-6 py-2 rounded-lg font-medium transition-all duration-200">

                    Pending

                </button>

                <button
                    @click="tab = 'completed'"
                    :class="tab === 'completed'
            ? 'bg-white dark:bg-zinc-900 shadow text-primary'
            : 'text-gray-500 hover:text-primary'"
                    class="px-6 py-2 rounded-lg font-medium transition-all duration-200">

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
                        class="cursor-pointer rounded-xl border border-gray-300 dark:border-zinc-700
           bg-white dark:bg-zinc-900
           px-4 py-3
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
                    class="bg-primary text-white px-6 py-3 rounded-xl hover:opacity-90 transition">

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
            <div class="rounded-2xl border border-dashed border-gray-300 dark:border-zinc-700 p-6 text-gray-500">
                No pending tasks found.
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

    </div>

    <div class="lg:col-span-1 min-w-0">
        @include('components.progress-metric')
    </div>
</div>

@endsection