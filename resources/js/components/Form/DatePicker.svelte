<script lang="ts">
    import { ChevronDownIcon, ChevronLeft, ChevronRight } from 'lucide-svelte';
    import { onMount, onDestroy } from 'svelte';

    interface Props {
        id: string;
        label: string;
        value?: string;
        required?: boolean;
        minYear?: number;
        maxYear?: number;
        class?: string;
    }

    let {
        id,
        label,
        value = $bindable(),
        required = false,
        minYear = 1900,
        maxYear = new Date().getFullYear(),
        class: className = '',
    }: Props = $props();

    let open = $state(false);
    let view = $state<'date' | 'month' | 'year'>('date');
    let currentYear = $state(String(new Date().getFullYear()));
    let currentMonth = $state(new Date().getMonth());
    let root: HTMLDivElement;

    const monthNames = [
        'January',
        'February',
        'March',
        'April',
        'May',
        'June',
        'July',
        'August',
        'September',
        'October',
        'November',
        'December',
    ];

    const weekdays = ['S', 'M', 'T', 'W', 'T', 'F', 'S'];

    function getYears() {
        return Array.from(
            { length: maxYear - minYear + 1 },
            (_, index) => String(maxYear - index),
        );
    }

    $effect(() => {
        if (value && /^\d{4}-\d{2}-\d{2}$/.test(value)) {
            const [year, month, day] = value.split('-');
            currentYear = year;
            currentMonth = Number(month) - 1;
        }
    });

    function displayValue() {
        if (!value) return '';
        const [year, month, day] = value.split('-');
        return `${day}-${month}-${year}`;
    }

    function getDaysInMonth(yearValue: string, monthIndex: number) {
        return new Date(Number(yearValue), monthIndex + 1, 0).getDate();
    }

    function getFirstDayOfMonth(yearValue: string, monthIndex: number) {
        return new Date(Number(yearValue), monthIndex, 1).getDay();
    }

    function selectDay(day: number) {
        const year = currentYear;
        const month = String(currentMonth + 1).padStart(2, '0');
        const date = String(day).padStart(2, '0');
        value = `${year}-${month}-${date}`;
        open = false;
    }

    function previousMonth() {
        if (currentMonth === 0) {
            currentMonth = 11;
            currentYear = String(Number(currentYear) - 1);
        } else {
            currentMonth -= 1;
        }
    }

    function nextMonth() {
        if (currentMonth === 11) {
            currentMonth = 0;
            currentYear = String(Number(currentYear) + 1);
        } else {
            currentMonth += 1;
        }
    }

    function toggleYearGrid() {
        view = view === 'year' ? 'date' : 'year';
    }

    function toggleMonthGrid() {
        view = view === 'month' ? 'date' : 'month';
    }

    function selectYear(year: string) {
        currentYear = year;
        view = 'month';
    }

    function selectMonth(monthIndex: number) {
        currentMonth = monthIndex;
        view = 'date';
    }

    function closeOnOutsideClick(event: MouseEvent) {
        if (root && !root.contains(event.target as Node)) {
            open = false;
            view = 'date';
        }
    }

    onMount(() => {
        window.addEventListener('click', closeOnOutsideClick);
    });

    onDestroy(() => {
        window.removeEventListener('click', closeOnOutsideClick);
    });
</script>

<div bind:this={root} class="relative {className}">
    <label
        for={id}
        class="absolute left-4 transition-all duration-300 ease-in-out pointer-events-none text-neutral-400
            {open || value ? 'top-2 text-xs font-semibold text-blue-600' : 'top-1/2 -translate-y-1/2 text-base'}"
    >
        {label}
    </label>

    <button
        type="button"
        id={id}
        class="w-full text-left bg-neutral-50 border-2 border-neutral-300 rounded-xl px-4 pt-6 pb-4 outline-none transition-all duration-300 focus:border-blue-600 focus:bg-white"
        onclick={() => (open = !open)}
    >
        <span class="block text-neutral-900">
            {displayValue() || ''}
        </span>
    </button>

    {#if open}
        <div 
            role="presentation"
            onclick={(e) => e.stopPropagation()}
            class="absolute left-0 right-0 mt-2 rounded-3xl border border-neutral-200 bg-white shadow-2xl z-20"
        >
            <div class="flex items-center justify-between px-4 py-3 border-b border-neutral-100">

                <div class="flex items-center gap-3 text-sm font-semibold text-neutral-900">
                    <button
                        type="button"
                        class="hover:text-blue-600 transition-colors"
                        onclick={toggleMonthGrid}
                    >
                        {monthNames[currentMonth]}
                    </button>
                    <button
                        type="button"
                        class="flex gap-2 items-center rounded-full border border-neutral-200 px-3 py-1 hover:bg-neutral-100"
                        onclick={toggleYearGrid}
                    >
                        {currentYear} <ChevronDownIcon class="w-4 h-4" />
                    </button>
                </div>
                <div class="flex gap-2">
                    <button
                        type="button"
                        class="rounded-full px-4 py-2 hover:bg-neutral-100 disabled:opacity-30"
                        onclick={previousMonth}
                        disabled={view !== 'date'}
                    >
                        <ChevronLeft />
                    </button>
                    <button
                        type="button"
                        class="rounded-full px-4 text-xl py-2 hover:bg-neutral-100 disabled:opacity-30"
                        onclick={nextMonth}
                        disabled={view !== 'date'}
                    >
                        <ChevronRight />
                    </button>
                </div>
            </div>

            {#if view === 'year'}
                <div class="grid grid-cols-4 gap-2 p-4 max-h-64 overflow-y-auto">
                    {#each getYears() as year}
                        <button
                            type="button"
                            class="rounded-2xl px-3 py-2 text-sm font-semibold transition-all duration-150
                                {currentYear === year ? 'bg-blue-600 text-white' : 'bg-neutral-50 text-neutral-900 hover:bg-neutral-100'}"
                            onclick={() => selectYear(year)}
                        >
                            {year}
                        </button>
                    {/each}
                </div>
            {:else if view === 'month'}
                <div class="grid grid-cols-3 gap-2 p-4">
                    {#each monthNames as month, index}
                        <button
                            type="button"
                            class="rounded-2xl px-3 py-4 text-sm font-semibold transition-all duration-150
                                {currentMonth === index ? 'bg-blue-600 text-white' : 'bg-neutral-50 text-neutral-900 hover:bg-neutral-100'}"
                            onclick={() => selectMonth(index)}
                        >
                            {month}
                        </button>
                    {/each}
                </div>
            {:else}
                <div class="grid grid-cols-7 gap-1 px-4 pt-4 text-center text-[11px] font-black uppercase text-neutral-400">
                    {#each weekdays as day}
                        <div>{day}</div>
                    {/each}
                </div>

                <div class="grid grid-cols-7 gap-1 p-4">
                    {#each Array(getFirstDayOfMonth(currentYear, currentMonth)).fill(0) as _}
                        <div class="h-10"></div>
                    {/each}

                {#each Array(getDaysInMonth(currentYear, currentMonth)).fill(0).map((_, index) => index + 1) as day}
                    <button
                        type="button"
                        class="h-10 rounded-2xl transition-all duration-150
                            {value === `${currentYear}-${String(currentMonth + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}` ? 'bg-blue-600 text-white' : 'hover:bg-blue-50 text-neutral-900'}"
                        onclick={() => selectDay(day)}
                    >
                        {day}
                    </button>
                {/each}
            </div>
        {/if}
    </div>
    {/if}
</div>
