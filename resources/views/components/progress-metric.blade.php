<aside
  x-data="{
        summaryTab: 'today',
        stats: {{ json_encode([
            'summary' => $summary
        ]) }}
    }"
  class="w-full space-y-6">

  <!-- Today's Progress -->
  <div class="bg-white dark:bg-zinc-900 rounded-2xl border border-gray-200 dark:border-zinc-800 shadow-sm p-5 lg:p-6">

    <h3 class="text-base lg:text-lg font-bold mb-4 lg:mb-6">
      Today's Progress
    </h3>

    <div class="text-center">
      <!-- Echo percentage straight from Blade -->
      <p class="text-4xl lg:text-5xl font-extrabold text-primary">
        {{ $progress['percentage'] }}%
      </p>

      <p class="text-sm text-gray-500 mt-1">
        Completed
      </p>
    </div>

    <!-- Progress Bar -->
    <div class="mt-6">
      <div class="w-full h-3 rounded-full bg-gray-200 dark:bg-zinc-700 overflow-hidden">
        <!-- Explicit Blade-generated style width -->
        <div
          class="h-full rounded-full bg-primary"
          style="width: {{ $progress['percentage'] }}%;">
        </div>
      </div>
    </div>

    <!-- Counters from Blade -->
    <p class="text-center text-gray-600 dark:text-gray-400 mt-5">
      <span class="font-semibold">
        {{ $progress['completed'] }} / {{ $progress['total'] }}
      </span>
      Tasks Completed
    </p>

  </div>

  <!-- Task Summary -->
  <div class="bg-white dark:bg-zinc-900 rounded-2xl border border-gray-200 dark:border-zinc-800 shadow-sm p-5 lg:p-6">

    <h3 class="text-base lg:text-lg font-bold mb-4 lg:mb-5">
      Task Summary
    </h3>

    <!-- Filter Actions -->
    <div class="flex rounded-xl bg-gray-100 dark:bg-zinc-800 p-1 mb-6">
      <button
        @click="summaryTab='today'"
        :class="summaryTab === 'today' ? 'bg-white dark:bg-zinc-900 shadow text-primary' : 'text-gray-500'"
        class="flex-1 py-2 rounded-lg font-medium transition">
        Today
      </button>

      <button
        @click="summaryTab='week'"
        :class="summaryTab === 'week' ? 'bg-white dark:bg-zinc-900 shadow text-primary' : 'text-gray-500'"
        class="flex-1 py-2 rounded-lg font-medium transition">
        Week
      </button>

      <button
        @click="summaryTab='month'"
        :class="summaryTab === 'month' ? 'bg-white dark:bg-zinc-900 shadow text-primary' : 'text-gray-500'"
        class="flex-1 py-2 rounded-lg font-medium transition">
        Month
      </button>
    </div>

    <!-- Alpine.js monitors the dynamic tab selection updates -->
    <div class="space-y-4">
      <div class="flex justify-between">
        <span class="text-gray-500">Total</span>
        <span class="font-semibold" x-text="stats.summary[summaryTab].total"></span>
      </div>

      <div class="flex justify-between">
        <span class="text-gray-500">Completed</span>
        <span class="font-semibold text-green-600" x-text="stats.summary[summaryTab].completed"></span>
      </div>

      <div class="flex justify-between">
        <span class="text-gray-500">Pending</span>
        <span class="font-semibold text-yellow-600" x-text="stats.summary[summaryTab].pending"></span>
      </div>
    </div>

  </div>

  <!-- Streak -->
  <div class="bg-white dark:bg-zinc-900 rounded-2xl border border-gray-200 dark:border-zinc-800 shadow-sm p-5 lg:p-6">

    <h3 class="text-base lg:text-lg font-bold mb-4 lg:mb-5">
      Current Streak
    </h3>

    <div class="text-center">
      <div class="text-5xl lg:text-6xl">🔥</div>

      <!-- Echo streak integer count via Blade -->
      <p class="text-3xl lg:text-4xl font-extrabold mt-2 lg:mt-3">
        {{ $streak }}
      </p>

      <p class="text-gray-500">
        Days
      </p>
    </div>

    <div class="mt-5 rounded-xl bg-orange-50 dark:bg-orange-900/20 p-4">
      <p class="text-center text-sm text-orange-700 dark:text-orange-300">
        Keep it going!
      </p>
    </div>

  </div>

</aside>
