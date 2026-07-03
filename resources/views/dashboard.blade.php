@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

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
    class="space-y-6">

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
            <select
                class=" cursor-pointer rounded-xl border border-gray-300 dark:border-zinc-700
           bg-white dark:bg-zinc-900
           px-4 py-3
           focus:outline-none
           focus:ring-2
           focus:ring-primary">

                <option selected disabled>Sort By</option>

                <option>Due Date</option>

                <option>Priority</option>

                <option>Title (A-Z)</option>

                <option>Title (Z-A)</option>

                <option>Newest First</option>

                <option>Oldest First</option>

            </select>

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

@endsection