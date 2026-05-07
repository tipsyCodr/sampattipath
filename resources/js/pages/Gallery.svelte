<script lang='ts'>
    import Layout from "@/layouts/GuestLayout.svelte";
    import { page } from "@inertiajs/svelte";
    import { LucideX, LucideZoomIn } from "lucide-svelte";
    import { fade, scale } from "svelte/transition";
    
    let { images = [] } = $derived($page.props as any);

    let selectedImage = $state<any>(null);

    function openModal(image: any) {
        selectedImage = image;
        // Prevent scrolling on background
        if (typeof document !== 'undefined') {
            document.body.style.overflow = 'hidden';
        }
    }

    function closeModal() {
        selectedImage = null;
        if (typeof document !== 'undefined') {
            document.body.style.overflow = '';
        }
    }

    function handleKeydown(e: KeyboardEvent) {
        if (e.key === 'Escape') closeModal();
    }
</script>

<svelte:window onkeydown={handleKeydown} />

<Layout>
    <div class="container mx-auto px-4 py-20">
        <div class="text-center mb-16 relative">
            <h2 class="text-5xl font-black mb-4 text-gray-900 tracking-tight">Photo Gallery</h2>
            <p class="text-gray-500 font-medium text-lg uppercase tracking-widest">Moments from our events and activities</p>
            <div class="absolute left-1/2 -top-10 -translate-x-1/2 w-48 h-48 bg-blue-600/5 rounded-full blur-3xl -z-10"></div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            {#each images as image}
                <button 
                    type="button"
                    class="rounded-4xl overflow-hidden shadow-md cursor-pointer group relative border border-gray-100 hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 text-left w-full p-0" 
                    onclick={() => openModal(image)}
                >
                    <img src={image.image} alt={image.title || 'Gallery'} class="w-full h-72 object-cover transition-transform duration-700 group-hover:scale-105" />
                    
                    <div class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex flex-col items-center justify-center">
                        <div class="bg-white/20 backdrop-blur-md p-4 rounded-full text-white transform translate-y-4 group-hover:translate-y-0 transition-all duration-300">
                            <LucideZoomIn class="w-8 h-8" />
                        </div>
                        {#if image.title}
                            <p class="text-white font-bold mt-4 text-center px-4 transform translate-y-4 group-hover:translate-y-0 transition-all duration-300 delay-75">{image.title}</p>
                        {/if}
                    </div>
                </button>
            {/each}
        </div>
    </div>

    <!-- Lightbox Modal -->
    {#if selectedImage}
        <div 
            role="button"
            tabindex="0"
            onkeydown={(e) => e.key === 'Enter' && closeModal()}
            class="fixed inset-0 z-200 flex items-center justify-center bg-black/95 backdrop-blur-lg p-4" 
            onclick={closeModal} 
            transition:fade={{duration: 200}}
        >
            
            <button class="absolute top-6 right-6 p-4 bg-white/10 hover:bg-white/20 backdrop-blur-md text-white rounded-full transition-all" onclick={closeModal}>
                <LucideX class="w-8 h-8" />
            </button>

            <div class="max-w-6xl w-full max-h-screen flex flex-col items-center justify-center pointer-events-none" transition:scale={{duration: 300, start: 0.95}}>
                <!-- svelte-ignore a11y_click_events_have_key_events -->
                <!-- svelte-ignore a11y_no_noninteractive_element_interactions -->
                <img 
                    src={selectedImage.image} 
                    alt={selectedImage.title || 'Gallery Fullscreen'} 
                    class="max-w-full max-h-[85vh] object-contain rounded-2xl shadow-2xl pointer-events-auto border border-white/10" 
                    onclick={(e) => e.stopPropagation()} 
                />
                
                {#if selectedImage.title}
                    <div class="mt-6 text-center">
                        <h3 class="text-white text-2xl font-bold tracking-wide pointer-events-auto">{selectedImage.title}</h3>
                    </div>
                {/if}
            </div>
            
        </div>
    {/if}
</Layout>