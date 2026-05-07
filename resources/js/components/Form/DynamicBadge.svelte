<script lang="ts">
    import selfIcon from '@/assets/icons/individuals/self.png';
    import spouseIcon from '@/assets/icons/individuals/spouse.png';
    import sonIcon from '@/assets/icons/individuals/son.png';
    import daughterIcon from '@/assets/icons/individuals/daughter.png';
    import fatherIcon from '@/assets/icons/individuals/father.png';
    import motherIcon from '@/assets/icons/individuals/mother.png';
    import fatherInLawIcon from '@/assets/icons/individuals/father-in-law.png';
    import motherInLawIcon from '@/assets/icons/individuals/mother-in-law.png';
    import grandfatherIcon from '@/assets/icons/individuals/grand-father.png';
    import grandmotherIcon from '@/assets/icons/individuals/grand-mother.png';

    let {
        sonCount = $bindable(0),
        daughterCount = $bindable(0),
        individual,
        selectedMembers = $bindable([]),
    } = $props();

    const icons = {
        self: selfIcon,
        spouse: spouseIcon,
        son: sonIcon,
        daughter: daughterIcon,
        father: fatherIcon,
        mother: motherIcon,
        'father-in-law': fatherInLawIcon,
        'mother-in-law': motherInLawIcon,
        grandfather: grandfatherIcon,
        grandmother: grandmotherIcon,
    };

    const isSelected = $derived(
        selectedMembers?.some((m) => m.type === individual) ?? false,
    );

    // Sync counts in the main array
    $effect(() => {
        if (!isSelected) return;

        const currentItems = selectedMembers.filter(
            (m) => m.type === individual,
        );
        const requiredCount =
            individual === 'son' || individual === 'daughter'
                ? individual === 'son'
                    ? sonCount
                    : daughterCount
                : 1;

        if (currentItems.length < requiredCount) {
            // Add more
            const newMembers = Array.from(
                { length: requiredCount - currentItems.length },
                () => ({ type: individual, dob: '' }),
            );
            selectedMembers = [...selectedMembers, ...newMembers];
        } else if (currentItems.length > requiredCount) {
            // Remove extra from the end
            let toRemove = currentItems.length - requiredCount;
            let tempMembers = [...selectedMembers];
            for (let i = 0; i < toRemove; i++) {
                const idx = tempMembers.findLastIndex(
                    (m) => m.type === individual,
                );
                if (idx !== -1) tempMembers.splice(idx, 1);
            }
            selectedMembers = tempMembers;
        }
    });

    function toggleIndividual() {
        if (isSelected) {
            selectedMembers = selectedMembers.filter(
                (m) => m.type !== individual,
            );
        } else {
            const count =
                individual === 'son' || individual === 'daughter'
                    ? individual === 'son'
                        ? sonCount || 1 // Ensure at least one added if toggled
                        : daughterCount || 1
                    : 1;

            if (individual === 'son' && sonCount === 0) sonCount = 1;
            if (individual === 'daughter' && daughterCount === 0)
                daughterCount = 1;

            const newMembers = Array.from({ length: count }, () => ({
                type: individual,
                dob: '',
            }));
            selectedMembers = [...selectedMembers, ...newMembers];
        }
    }

    function decrement(count) {
        return count > 0 ? count - 1 : count;
    }

    function increment(count) {
        return count < 5 ? count + 1 : count;
    }
</script>

<!-- Card Container -->
<div
    class="relative flex flex-col justify-center items-center gap-4 w-18 h-32 transition-all duration-300 cursor-pointer group "
    class:border-blue-600={isSelected}
    class:bg-gray-50={isSelected}
    class:border-gray-100={!isSelected}
    class:bg-white={!isSelected}
    onclick={toggleIndividual}
    role="button"
    tabindex="0"
    onkeydown={(e) => e.key === 'Enter' && toggleIndividual()}
>
    <!-- Individual Badge -->
    <div class="flex flex-col items-center gap-3">
        <div
            class="w-16 h-16 rounded-full bg-blue-50 flex items-center justify-center group-hover:bg-blue-100 transition-colors duration-300 overflow-hidden"
            class:bg-blue-100={isSelected}
        >
            <img
                src={icons[individual]}
                class="w-12 h-12 object-contain"
                alt={individual}
            />
        </div>
        <span
            class="capitalize text-xs text-gray-700 group-hover:text-blue-800 transition-colors text-center"
            class:text-blue-800={isSelected}
        >
            {individual.replace('-', ' ')}
        </span>
    </div>

    <!-- Selection Checkmark -->
    {#if isSelected}
        <div
            class="absolute -top-3 -right-3 bg-blue-600 text-white w-8 h-8 rounded-full flex items-center justify-center shadow-lg border-4 border-white"
        >
            <svg
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="3"
                class="w-4 h-4"
            >
                <path
                    d="M20 6L9 17l-5-5"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                />
            </svg>
        </div>
    {/if}

    <!-- Stepper (son or daughter) -->
    {#if (individual === 'son' || individual === 'daughter') && isSelected}
        {@const count = individual === 'son' ? sonCount : daughterCount}
        <div
            class="flex items-center justify-center gap-2 pt-2"
            onclick={(e) => e.stopPropagation()}
            role="presentation"
        >
            <button
                class="w-6 h-6 flex items-center justify-center rounded-full font-bold transition-all"
                class:bg-blue-800={count > 0}
                class:bg-gray-200={count === 0}
                class:text-white={count > 0}
                class:text-gray-400={count === 0}
                onclick={() =>
                    individual === 'son'
                        ? (sonCount = decrement(sonCount))
                        : (daughterCount = decrement(daughterCount))}
            >
                -
            </button>
            <span class="text-lg font-bold text-blue-900 w-4 text-center">
                {count}
            </span>
            <button
                class="w-6 h-6 flex items-center justify-center rounded-full font-bold transition-all"
                class:bg-blue-800={count < 5}
                class:bg-gray-200={count === 5}
                class:text-white={count < 5}
                class:text-gray-400={count === 5}
                onclick={() =>
                    individual === 'son'
                        ? (sonCount = increment(sonCount))
                        : (daughterCount = increment(daughterCount))}
            >
                +
            </button>
        </div>
    {/if}
</div>
