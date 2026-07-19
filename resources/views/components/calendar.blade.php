@php
    $dashboardDate = request('date');
    $dashboardSort = request('sort', 'priority');
    $dashboardSearch = request('search');
    $dashboardCategory = request('category');
    $dashboardSetupCategory = request('setup_category');
@endphp

<div
    x-data="{
        initialDate: @js($dashboardDate),
        dashboardSearch: @js($dashboardSearch),
        currentDate: null,
        selectedDate: null,

        init() {
            if (this.initialDate) {
                this.currentDate = this.parseLocalDate(this.initialDate);
                this.selectedDate = this.initialDate;
            } else {
                this.currentDate = new Date();
                this.selectedDate = this.formatLocalDate(this.currentDate);
            }
            this.centerScroll();
        },

        centerScroll() {
            this.$nextTick(() => {
                if (this.$refs.scrollContainer) {
                    this.$refs.scrollContainer.scrollLeft = (this.$refs.scrollContainer.scrollWidth - this.$refs.scrollContainer.clientWidth) / 2;
                }
            });
        },

        parseLocalDate(dateString) {
            const [year, month, day] = dateString.split('-').map(Number);

            return new Date(year, month - 1, day);
        },

        formatLocalDate(date) {
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');

            return `${year}-${month}-${day}`;
        },

        buildUrl(date) {
            const url = new URL('{{ route('dashboard') }}');
            url.searchParams.set('date', this.formatLocalDate(date));
            url.searchParams.set('sort', '{{ $dashboardSort }}');

            if (this.dashboardSearch) {
                url.searchParams.set('search', this.dashboardSearch);
            }

            @if ($dashboardCategory)
                url.searchParams.set('category', '{{ $dashboardCategory }}');
            @endif

            @if ($dashboardSetupCategory)
                url.searchParams.set('setup_category', '{{ $dashboardSetupCategory }}');
            @endif

            return url.toString();
        },

        getDates() {
            let dates = [];

            // Show 9 dates (4 before today, today, 4 after)
            for (let i = -4; i <= 4; i++) {

                let d = new Date(this.currentDate);
                d.setDate(this.currentDate.getDate() + i);

                dates.push({
                    full: new Date(d),
                    number: d.getDate(),
                    day: d.toLocaleDateString('en-US', {
                        weekday: 'short'
                    })
                });
            }

            return dates;
        },

        monthYear() {
            return this.currentDate.toLocaleDateString('en-US', {
                month: 'long',
                year: 'numeric'
            });
        },

        previousWeek() {
            this.currentDate.setDate(this.currentDate.getDate() - 7);
            this.currentDate = new Date(this.currentDate);
            this.centerScroll();
        },

        nextWeek() {
            this.currentDate.setDate(this.currentDate.getDate() + 7);
            this.currentDate = new Date(this.currentDate);
            this.centerScroll();
        }
    }"

    @resize.window.debounce.100ms="centerScroll()"
    class="bg-white dark:bg-zinc-900 rounded-2xl border border-gray-200 dark:border-zinc-800 shadow-sm p-6">

    <!-- Header -->
    <div class="mb-6">

        <h2
            class="text-2xl md:text-3xl font-bold"
            x-text="monthYear()">
        </h2>

        <p class="text-sm text-gray-500 mt-1">
            Select a date
        </p>

    </div>

    <!-- Date Navigation -->
    <div class="flex items-center justify-between md:justify-center gap-2 md:gap-5 w-full">

        <!-- Previous -->
        <button
            @click="previousWeek()"
            class="cursor-pointer flex items-center justify-center px-3 py-2 md:px-4 md:py-3 rounded-lg md:rounded-xl
                   bg-gray-100 dark:bg-zinc-800
                   hover:bg-primary hover:text-white
                   transition">

            ◀

        </button>

        <!-- Dates -->
        <div x-ref="scrollContainer" class="flex gap-2 md:gap-3 overflow-x-auto snap-x pb-2 flex-1 md:flex-initial">

            <template
                x-for="date in getDates()"
                :key="date.full.toDateString()">

                <button
                    @click="selectedDate = formatLocalDate(date.full); window.location.href = buildUrl(date.full)"
                    :class="selectedDate === formatLocalDate(date.full)
                        ? 'bg-primary text-white shadow-lg scale-105'
                        : 'bg-gray-100 dark:bg-zinc-800 hover:bg-primary hover:text-white'"

                    class="cursor-pointer
                           snap-center shrink-0
                           w-14 h-16 md:w-16 md:h-20
                           rounded-xl md:rounded-2xl
                           transition-all duration-200
                           flex flex-col
                           items-center
                           justify-center">

                    <span
                        class="text-xl md:text-2xl font-bold"
                        x-text="date.number">
                    </span>

                    <span
                        class="text-xs md:text-sm mt-0.5 md:mt-1"
                        x-text="date.day">
                    </span>

                </button>

            </template>

        </div>

        <!-- Next -->
        <button
            @click="nextWeek()"
            class="cursor-pointer flex items-center justify-center px-3 py-2 md:px-4 md:py-3 rounded-lg md:rounded-xl
                   bg-gray-100 dark:bg-zinc-800
                   hover:bg-primary hover:text-white
                   transition">

            ▶

        </button>

    </div>

</div>