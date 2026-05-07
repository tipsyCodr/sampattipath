<script lang="ts">
    import type { Snippet } from 'svelte';
    import GuestHeader from '@/components/GuestHeader.svelte';
    import Footer from '@/components/Footer.svelte';

    let {
        children,
    }: {
        children?: Snippet;
    } = $props();

/*
    function handleContextMenu(e: MouseEvent) {
        e.preventDefault();
    }

    function handleKeydown(e: KeyboardEvent) {
        // Disable Ctrl+C, Ctrl+U, Ctrl+Shift+I, F12
        if (
            (e.ctrlKey && (e.key === 'c' || e.key === 'u' || e.key === 's')) ||
            (e.ctrlKey && e.shiftKey && e.key === 'I') ||
            e.key === 'F12'
        ) {
            e.preventDefault();
        }
    }
*/
</script>

<!-- <svelte:window oncontextmenu={handleContextMenu} onkeydown={handleKeydown} /> -->

<style>
    :global(body) {
        /* user-select: none;
        -webkit-user-select: none;
        -moz-user-select: none;
        -ms-user-select: none; */
    }
</style>

<div class="guest-layout flex flex-col min-h-screen">
    <GuestHeader />

    <main class="grow">
        {@render children?.()}
    </main>

    <Footer />
</div>
