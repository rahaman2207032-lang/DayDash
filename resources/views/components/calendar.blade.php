<div
    x-data="{
        currentDate: new Date(),
        selectedDate: new Date().toDateString(),

        getDates() {
            let dates = [];

            // Show 9 dates (4 before today, today, 4 after)
            for (let i = -7; i <= 7; i++) {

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
        },

        nextWeek() {
            this.currentDate.setDate(this.currentDate.getDate() + 7);
            this.currentDate = new Date(this.currentDate);
        }
    }"

    class="bg-white dark:bg-zinc-900 rounded-2xl border border-gray-200 dark:border-zinc-800 shadow-sm p-6">

    <!-- Backend: Filter tasks according to selectedDate -->

    <!-- Header -->
    <div class="mb-6">

        <h2
            class="text-3xl font-bold"
            x-text="monthYear()">
        </h2>

        <p class="text-sm text-gray-500 mt-1">
            Select a date
        </p>

    </div>

    <!-- Date Navigation -->
    <div class="flex items-center justify-center gap-5">

        <!-- Previous -->
        <button
            @click="previousWeek()"
            class="cursor-pointer flex items-center justify-center
                   w-12 h-12 rounded-xl
                   bg-gray-100 dark:bg-zinc-800
                   hover:bg-primary hover:text-white
                   transition">

            ◀

        </button>

        <!-- Dates -->
        <div class="flex gap-4">

            <template
                x-for="date in getDates()"
                :key="date.full.toDateString()">

                <button
                    @click="selectedDate = date.full.toDateString()"
                    :class="selectedDate === date.full.toDateString()
                        ? 'bg-primary text-white shadow-lg scale-105'
                        : 'bg-gray-100 dark:bg-zinc-800 hover:bg-primary hover:text-white'"

                    class="cursor-pointer
                           w-20 h-24
                           rounded-2xl
                           transition-all duration-200
                           flex
                           flex-col
                           items-center
                           justify-center">

                    <span
                        class="text-3xl font-bold"
                        x-text="date.number">
                    </span>

                    <span
                        class="text-sm mt-1"
                        x-text="date.day">
                    </span>

                </button>

            </template>

        </div>

        <!-- Next -->
        <button
            @click="nextWeek()"
            class="cursor-pointer flex items-center justify-center
                   w-12 h-12 rounded-xl
                   bg-gray-100 dark:bg-zinc-800
                   hover:bg-primary hover:text-white
                   transition">

            ▶

        </button>

    </div>

</div>