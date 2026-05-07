<script>
    let { 
        type = 'text', 
        id = '', 
        label = '', 
        value = $bindable(), 
        required = false, 
        options = [], 
        class: className = '' 
    } = $props();

    let focused = $state(false);
    let hasValue = $derived(value !== '' && value !== undefined && value !== null);
    let inputElement = $state();

    function handleInput(e) {
        if (type === 'tel' && typeof value === 'string' && value.length === 11 && value.startsWith('0')) {
            value = value.slice(1);
        }
    }
</script>

<div class="relative">
    <label
        for={id}
        class="absolute left-4 transition-all duration-300 ease-in-out pointer-events-none text-neutral-400 max-w-[calc(100%-2rem)]
               {focused || hasValue
                   ? 'top-1 text-xs font-semibold text-blue-600 whitespace-nowrap overflow-hidden text-ellipsis'
                   : 'top-1/2 -translate-y-1/2 text-base'}"
    >
        {label}
    </label>

    {#if type === 'select'}
        <select
            bind:this={inputElement}
            {id}
            bind:value
            {required}
            class="w-full bg-neutral-50 border border-neutral-400 rounded-xl px-4 pt-2 pb-2 outline-none transition-all duration-300
                   focus:border-blue-600 focus:bg-white {className}
                   {focused || hasValue ? 'pt-7 pb-2' : 'pt-2 pb-2'}"
            onfocus={() => focused = true}
            onblur={() => focused = false}
        >
            {#each options as option, index (option)}
                <option value={option}>{option}</option>
            {/each}
        </select>
    {:else}
        <input
            bind:this={inputElement}
            {id}
            {type}
            bind:value
            {required}
            class="w-full bg-neutral-50 border border-neutral-400 rounded-xl px-4 pt-2 pb-2 outline-none transition-all duration-300
                   focus:border-blue-600 focus:bg-white {className}
                   {focused || hasValue ? 'pt-7 pb-2' : 'pt-2 pb-2'}"
            onfocus={() => focused = true}
            onblur={() => focused = false}
            oninput={handleInput}
        />
    {/if}
</div>
