<script>
    let { types: values, selected = $bindable() } = $props();

    // Initialize if not provided
    $effect.pre(() => {
        if (selected === undefined && values && values.length > 0) {
            selected = values[0];
        }
    });
</script>

<div class="flex gap-4 my-4 transition-all" role="button">
    <div class="bg-[#A67C00]/20 rounded-full px-1 py-1">
        <button
            type="button"
            class="px-4 rounded-full py-1 font-bold transition-all"
            class:bg-[#1B4332]={selected === values[0]}
            class:bg-transparent={selected !== values[0]}
            class:text-white={selected === values[0]}
            class:text-[#1B4332]={selected !== values[0]}
            onclick={() => (selected = values[0])}
        >
            {values[0].toUpperCase()}
        </button>

        <button
            type="button"
            class="px-4 rounded-full py-1 font-bold transition-all"
            class:bg-[#1B4332]={selected === values[1]}
            class:bg-transparent={selected !== values[1]}
            class:text-white={selected === values[1]}
            class:text-[#1B4332]={selected !== values[1]}
            onclick={() => (selected = values[1])}
        >
            {values[1].toUpperCase()}
        </button>
    </div>
</div>
