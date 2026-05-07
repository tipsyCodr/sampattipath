<script lang="ts">
    import AppHead from '@/components/AppHead.svelte';
    import AppLayout from '@/layouts/AppLayout.svelte';
    import type { BreadcrumbItem } from '@/types';
    import { router, page } from '@inertiajs/svelte';
    import { LucidePlus, LucidePencil, LucideTrash2, LucideX, Image as ImageIcon } from 'lucide-svelte';
    import Button from '@/components/ui/button/Button.svelte';
    import Input from '@/components/ui/input/Input.svelte';
    import Label from '@/components/ui/label/Label.svelte';

    let { images = [] } = $derived($page.props as any);

    const breadcrumbs: BreadcrumbItem[] = [
        { title: 'Dashboard', href: '/dashboard' },
        { title: 'Photo Gallery', href: '#' },
    ];

    let showModal = $state(false);
    let editingImage = $state<any>(null);
    let isProcessing = $state(false);
    let formErrors = $state<Record<string, string>>({});

    let formData = $state({
        title: '',
        order: 0,
        image: null as File | null,
    });

    function openCreateModal() {
        editingImage = null;
        formData.title = '';
        formData.order = images.length > 0 ? Math.max(...images.map((img: any) => img.order)) + 1 : 1;
        formData.image = null;
        formErrors = {};
        showModal = true;
    }

    function openEditModal(item: any) {
        editingImage = item;
        formData.title = item.title || '';
        formData.order = item.order;
        formData.image = null;
        formErrors = {};
        showModal = true;
    }

    function closeModal() {
        showModal = false;
        editingImage = null;
        formErrors = {};
    }

    function handleSubmit() {
        isProcessing = true;
        
        const url = editingImage 
            ? `/admin/gallery/${editingImage.id}` 
            : '/admin/gallery';

        const payload: any = {
            title: formData.title,
            order: formData.order,
        };

        if (formData.image) {
            payload.image = formData.image;
        }

        router.post(url, payload, {
            onSuccess: () => closeModal(),
            onError: (errors: any) => {
                formErrors = errors;
            },
            onFinish: () => {
                isProcessing = false;
            }
        });
    }

    function deleteImage(id: number) {
        if (confirm('Are you sure you want to remove this image from the gallery?')) {
            router.delete(`/admin/gallery/${id}`);
        }
    }
</script>

<AppHead title="Photo Gallery" />

<AppLayout {breadcrumbs}>
    <div class="py-12 max-w-5xl mx-auto px-4 sm:px-6">
        <div class="flex items-center gap-6 mb-12">
            <div class="p-4 bg-white border border-gray-100 rounded-full shadow-sm">
                <ImageIcon class="h-6 w-6 text-black" />
            </div>
            <div class="space-y-1">
                <h1 class="text-4xl font-black text-gray-900 tracking-tight">Photo Gallery</h1>
                <p class="text-sm font-semibold text-gray-400 uppercase tracking-[0.2em]">Manage photos displayed on the gallery page</p>
            </div>
            <Button onclick={openCreateModal} class="ml-auto bg-black hover:bg-gray-800 text-white rounded-full px-8 py-6 h-auto font-black shadow-2xl flex gap-2">
                <LucidePlus class="h-5 w-5" /> Add Photo
            </Button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            {#each images as item (item.id)}
                <div class="bg-white border border-gray-100 rounded-4xl overflow-hidden hover:shadow-2xl hover:-translate-y-2 transition-all relative group flex flex-col">
                    <img src={item.image} alt={item.title} class="w-full h-48 object-cover bg-gray-50 border-b border-gray-50" />
                    
                    <div class="absolute top-4 right-4 flex items-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                        <button onclick={() => openEditModal(item)} class="p-3 bg-white/90 backdrop-blur-sm rounded-full text-gray-600 hover:text-black hover:scale-110 shadow-sm transition-all">
                            <LucidePencil class="h-4 w-4" />
                        </button>
                        <button onclick={() => deleteImage(item.id)} class="p-3 bg-red-500/90 backdrop-blur-sm rounded-full text-white hover:bg-red-600 hover:scale-110 shadow-sm transition-all">
                            <LucideTrash2 class="h-4 w-4" />
                        </button>
                    </div>

                    <div class="p-6 flex-1 flex flex-col justify-between items-start gap-4">
                        {#if item.title}
                            <h3 class="text-lg font-black text-gray-900 line-clamp-1">{item.title}</h3>
                        {:else}
                            <h3 class="text-lg font-medium text-gray-400 italic">Untitled Photo</h3>
                        {/if}
                        <div class="px-3 py-1 bg-gray-100 rounded-full text-xs font-bold text-gray-500 uppercase tracking-widest">
                            Order: {item.order}
                        </div>
                    </div>
                </div>
            {/each}
        </div>
            
        {#if images.length === 0}
            <div class="text-center py-24 bg-white border border-gray-100 rounded-[3rem]">
                <div class="w-20 h-20 bg-gray-50 rounded-full mx-auto flex items-center justify-center mb-6">
                    <ImageIcon class="h-8 w-8 text-gray-300" />
                </div>
                <h3 class="text-2xl font-black text-gray-900 mb-2">No Photos Uploaded</h3>
                <p class="text-gray-500 font-bold mb-8">Start bringing your gallery page to life.</p>
                <Button onclick={openCreateModal} class="bg-black hover:bg-gray-800 text-white rounded-full px-8 py-5 font-black flex gap-2 mx-auto">
                    <LucidePlus class="h-5 w-5" /> Upload First Photo
                </Button>
            </div>
        {/if}
    </div>

    <!-- Modal -->
    {#if showModal}
        <div class="fixed inset-0 bg-black/60 z-100 flex items-center justify-center p-4 backdrop-blur-xl">
            <div class="bg-white rounded-[3rem] shadow-2xl w-full max-w-lg overflow-hidden animate-in fade-in zoom-in duration-300 border border-white/20">
                <div class="px-12 py-10 border-b border-gray-50 flex justify-between items-center bg-gray-100/10">
                    <h2 class="text-3xl font-black text-gray-900 tracking-tight">{editingImage ? 'Edit Photo Details' : 'Upload Photo'}</h2>
                    <button class="p-3 hover:bg-gray-100 rounded-full transition-all outline-none" onclick={closeModal}>
                        <LucideX class="h-6 w-6 text-gray-400" />
                    </button>
                </div>

                <form onsubmit={(e) => { e.preventDefault(); handleSubmit(); }}>
                    <div class="p-12 space-y-8 max-h-[60vh] overflow-y-auto">
                        <div class="space-y-2">
                            <Label class="text-[11px] font-black uppercase text-gray-400 tracking-widest ml-1">Caption / Title (Optional)</Label>
                            <Input
                                bind:value={formData.title}
                                placeholder="E.g., Company Offsite 2024"
                                class="rounded-4xl border-gray-100 bg-gray-50 px-6 font-bold text-lg focus:bg-white focus:ring-4 focus:ring-black/5 transition-all h-14 border"
                            />
                            {#if formErrors.title}
                                <p class="text-red-500 text-[10px] mt-1 font-bold ml-1">{formErrors.title}</p>
                            {/if}
                        </div>

                        <div class="space-y-2">
                            <Label class="text-[11px] font-black uppercase text-gray-400 tracking-widest ml-1">Image File {editingImage ? '(Optional)' : '*'}</Label>
                            <input
                                type="file"
                                accept="image/*"
                                required={!editingImage}
                                class="w-full rounded-4xl border-gray-100 bg-gray-50 p-6 focus:bg-white focus:ring-4 focus:ring-black/5 transition-all border outline-none font-bold text-gray-700"
                                onchange={(e) => formData.image = e.currentTarget.files?.[0] || null}
                            />
                            {#if formErrors.image}
                                <p class="text-red-500 text-[10px] mt-1 font-bold ml-1">{formErrors.image}</p>
                            {/if}
                        </div>

                        <div class="space-y-2">
                            <Label class="text-[11px] font-black uppercase text-gray-400 tracking-widest ml-1">Sort Order</Label>
                            <Input
                                type="number"
                                bind:value={formData.order}
                                required
                                class="rounded-4xl border-gray-100 bg-gray-50 px-6 font-bold text-lg focus:bg-white focus:ring-4 focus:ring-black/5 transition-all h-14 border w-32"
                            />
                            {#if formErrors.order}
                                <p class="text-red-500 text-[10px] mt-1 font-bold ml-1">{formErrors.order}</p>
                            {/if}
                        </div>
                    </div>

                    <div class="px-12 py-10 bg-gray-50/50 border-t border-gray-50 flex justify-end gap-4">
                        <Button variant="ghost" onclick={closeModal} type="button" class="font-black text-gray-400 hover:text-gray-900 px-8">Cancel</Button>
                        <Button type="submit" disabled={isProcessing} class="bg-black text-white rounded-full px-12 py-4 h-auto font-black shadow-2xl transition-all">
                            {isProcessing ? 'Saving...' : (editingImage ? 'Update Details' : 'Upload Image')}
                        </Button>
                    </div>
                </form>
            </div>
        </div>
    {/if}
</AppLayout>
