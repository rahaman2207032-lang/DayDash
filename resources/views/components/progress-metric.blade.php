<aside
  x-data="{
        summaryTab: 'today'
    }"
  class="w-full lg:w-72 space-y-6">

  <!-- Today's Progress -->
  <div class="bg-white dark:bg-zinc-900 rounded-2xl border border-gray-200 dark:border-zinc-800 shadow-sm p-6">

    <h3 class="text-lg font-bold mb-6">
      Today's Progress
    </h3>

    <!-- Backend -->
    <div class="text-center">

      <p class="text-5xl font-extrabold text-primary">
        75%
      </p>

      <p class="text-sm text-gray-500 mt-1">
        Completed
      </p>

    </div>

    <!-- Progress Bar -->
    <div class="mt-6">

      <div class="w-full h-3 rounded-full bg-gray-200 dark:bg-zinc-700 overflow-hidden">

        <!-- Backend -->
        <div
          class="h-full rounded-full bg-primary"
          style="width:75%;">
        </div>

      </div>

    </div>

    <!-- Backend -->
    <p class="text-center text-gray-600 dark:text-gray-400 mt-5">

      <span class="font-semibold">
        9 / 12
      </span>

      Tasks Completed

    </p>

  </div>

  <!-- Task Summary -->
  <div class="bg-white dark:bg-zinc-900 rounded-2xl border border-gray-200 dark:border-zinc-800 shadow-sm p-6">

    <h3 class="text-lg font-bold mb-5">
      Task Summary
    </h3>

    <!-- Filter -->
    <div class="flex rounded-xl bg-gray-100 dark:bg-zinc-800 p-1 mb-6">

      <button
        @click="summaryTab='today'"
        :class="summaryTab === 'today'
        ? 'bg-white dark:bg-zinc-900 shadow text-primary'
        : 'text-gray-500'"
        class="flex-1 py-2 rounded-lg font-medium transition">

        Today

      </button>

      <button
        @click="summaryTab='week'"
        :class="summaryTab === 'week'
        ? 'bg-white dark:bg-zinc-900 shadow text-primary'
        : 'text-gray-500'"
        class="flex-1 py-2 rounded-lg font-medium transition">

        Week

      </button>

      <button
        @click="summaryTab='month'"
        :class="summaryTab === 'month'
        ? 'bg-white dark:bg-zinc-900 shadow text-primary'
        : 'text-gray-500'"
        class="flex-1 py-2 rounded-lg font-medium transition">

        Month

      </button>

    </div>

    <div class="space-y-4">

      <div class="flex justify-between">

        <span class="text-gray-500">
          Total
        </span>

        <!-- Backend -->
        <span class="font-semibold">
          25
        </span>

      </div>

      <div class="flex justify-between">

        <span class="text-gray-500">
          Completed
        </span>

        <!-- Backend -->
        <span class="font-semibold text-green-600">
          18
        </span>

      </div>

      <div class="flex justify-between">

        <span class="text-gray-500">
          Pending
        </span>

        <!-- Backend -->
        <span class="font-semibold text-yellow-600">
          7
        </span>

      </div>

    </div>

  </div>

  <!-- Streak -->
  <div class="bg-white dark:bg-zinc-900 rounded-2xl border border-gray-200 dark:border-zinc-800 shadow-sm p-6">

    <h3 class="text-lg font-bold mb-5">

      Current Streak

    </h3>

    <div class="text-center">

      <div class="text-6xl">

        🔥

      </div>

      <!-- Backend -->
      <p class="text-4xl font-extrabold mt-3">

        8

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