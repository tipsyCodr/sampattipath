<script lang="ts">
    import AppHead from '@/components/AppHead.svelte';
    import AppLayout from '@/layouts/AppLayout.svelte';
    import type { BreadcrumbItem } from '@/types';
    import { router, page } from '@inertiajs/svelte';
    import { LucidePlus, LucidePencil, LucideTrash2, LucideX, MessageCircle, ExternalLink } from 'lucide-svelte';
    import Button from '@/components/ui/button/Button.svelte';
    import Input from '@/components/ui/input/Input.svelte';
    import Label from '@/components/ui/label/Label.svelte';

    let { customer_reviews = [] } = $derived($page.props as any);

    const breadcrumbs: BreadcrumbItem[] = [
        { title: 'Dashboard', href: '/dashboard' },
        { title: 'Customer Reviews', href: '#' },
    ];

    let showModal = $state(false);
    let editingReview = $state<any>(null);
    let isProcessing = $state(false);
    let formErrors = $state<Record<string, string>>({});

    let formData = $state({
        name: '',
        text: '',
        photo: null as File | null,
    });

    function openCreateModal() {
        editingReview = null;
        formData.name = '';
        formData.text = '';
        formData.photo = null;
        formErrors = {};
        showModal = true;
    }

    function openEditModal(item: any) {
        editingReview = item;
        formData.name = item.name;
        formData.text = item.text;
        formData.photo = null;
        formErrors = {};
        showModal = true;
    }

    function closeModal() {
        showModal = false;
        editingReview = null;
        formErrors = {};
    }

    function handleSubmit() {
        isProcessing = true;
        
        const url = editingReview 
            ? `/admin/customer-reviews/${editingReview.id}` 
            : '/admin/customer-reviews';

        // Prepare payload: avoid sending null photo on edit to prevent overwriting
        const payload: any = {
            name: formData.name,
            text: formData.text,
        };
        
        if (formData.photo) {
            payload.photo = formData.photo;
        }


        router.post(url, payload, {
            onSuccess: () => closeModal(),
            onError: (errors) => {
                formErrors = errors;
            },
            onFinish: () => {
                isProcessing = false;
            }
        });
    }

    function deleteReview(id: number) {
        if (confirm('Are you sure you want to delete this review?')) {
            router.delete(`/admin/customer-reviews/${id}`);
        }
    }
</script>

<AppHead title="Customer Reviews" />

<AppLayout {breadcrumbs}>
    <div class="py-12 max-w-6xl mx-auto px-4 sm:px-6">
        <div class="flex items-center gap-6 mb-12">
            <div class="p-4 bg-white border border-gray-100 rounded-full shadow-sm">
                <MessageCircle class="h-6 w-6 text-black" />
            </div>
            <div class="space-y-1">
                <h1 class="text-4xl font-black text-gray-900 tracking-tight">Customer Reviews</h1>
                <p class="text-sm font-semibold text-gray-400 uppercase tracking-[0.2em]">Manage customer testimonials and reviews</p>
            </div>
            <Button onclick={openCreateModal} class="ml-auto bg-black hover:bg-gray-800 text-white rounded-full px-8 py-6 h-auto font-black shadow-2xl flex gap-2">
                <LucidePlus class="h-5 w-5" /> Add Review
            </Button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            {#each customer_reviews as item (item.id)}
                <div class="bg-white border border-gray-100 rounded-4xl overflow-hidden hover:shadow-2xl hover:-translate-y-2 transition-all p-6 flex flex-col group">
                    {#if item.photo}
                        <div class="relative -m-6 mb-6 h-40 overflow-hidden rounded-t-4xl">
                            <img src={item.photo} alt={item.name} class="w-full h-full object-cover" />
                            <div class="absolute inset-0 bg-linear-to-t from-black/30 to-transparent"></div>
                        </div>
                    {/if}

                    <div class="flex-1 flex flex-col gap-4">
                        <div>
                            <h3 class="text-lg font-black text-gray-900 mb-2">{item.name}</h3>
                            <p class="text-sm font-medium text-gray-600 line-clamp-3">{item.text}</p>
                        </div>

                        <div class="flex items-center gap-2 mt-auto pt-4 border-t border-gray-100">
                            <button onclick={() => openEditModal(item)} class="p-3 hover:bg-gray-50 rounded-2xl text-gray-400 hover:text-black transition-all border border-transparent hover:border-gray-100 flex-1">
                                <LucidePencil class="h-4 w-4 mx-auto" />
                            </button>
                            <button onclick={() => deleteReview(item.id)} class="p-3 hover:bg-red-50 rounded-2xl text-gray-400 hover:text-red-500 transition-all border border-transparent hover:border-red-100 flex-1">
                                <LucideTrash2 class="h-4 w-4 mx-auto" />
                            </button>
                        </div>
                    </div>
                </div>
            {/each}

            {#if customer_reviews.length === 0}
                <div class="col-span-full text-center py-24 bg-white border border-gray-100 rounded-[3rem]">
                    <div class="w-20 h-20 bg-gray-50 rounded-full mx-auto flex items-center justify-center mb-6">
                        <MessageCircle class="h-8 w-8 text-gray-300" />
                    </div>
                    <h3 class="text-2xl font-black text-gray-900 mb-2">No Reviews Yet</h3>
                    <p class="text-gray-500 font-bold mb-8">Add your first customer review or testimonial.</p>
                    <Button onclick={openCreateModal} class="bg-black hover:bg-gray-800 text-white rounded-full px-8 py-5 font-black flex gap-2 mx-auto">
                        <LucidePlus class="h-5 w-5" /> Add Review
                    </Button>
                </div>
            {/if}
        </div>
    </div>

    <!-- Modal -->
    {#if showModal}
        <div class="fixed inset-0 bg-black/60 z-100 flex items-center justify-center p-4 backdrop-blur-xl">
            <div class="bg-white rounded-[3rem] shadow-2xl w-full max-w-2xl overflow-hidden animate-in fade-in zoom-in duration-300 border border-white/20">
                <div class="px-12 py-10 border-b border-gray-50 flex justify-between items-center bg-gray-100/10">
                    <h2 class="text-3xl font-black text-gray-900 tracking-tight">{editingReview ? 'Edit Review' : 'Add Customer Review'}</h2>
                    <button class="p-3 hover:bg-gray-100 rounded-full transition-all outline-none" onclick={closeModal}>
                        <LucideX class="h-6 w-6 text-gray-400" />
                    </button>
                </div>

                <form onsubmit={(e) => { e.preventDefault(); handleSubmit(); }}>
                    <div class="p-12 space-y-8 max-h-[60vh] overflow-y-auto">
                        <div class="space-y-2">
                            <Label class="text-[11px] font-black uppercase text-gray-400 tracking-widest ml-1">Customer Name</Label>
                            <Input
                                bind:value={formData.name}
                                placeholder="Enter customer name"
                                required
                                class="rounded-4xl border-gray-100 bg-gray-50 px-6 font-bold text-lg focus:bg-white focus:ring-4 focus:ring-black/5 transition-all h-14 border"
                            />
                            {#if formErrors.name}
                                <p class="text-red-500 text-[10px] mt-1 font-bold ml-1">{formErrors.name}</p>
                            {/if}
                        </div>

                        <div class="space-y-2">
                            <Label class="text-[11px] font-black uppercase text-gray-400 tracking-widest ml-1">Review Text</Label>
                            <textarea
                                bind:value={formData.text}
                                placeholder="Write the customer review..."
                                required
                                class="w-full rounded-4xl border-gray-100 bg-gray-50 p-6 h-40 focus:bg-white focus:ring-4 focus:ring-black/5 transition-all border outline-none font-bold"
                            ></textarea>
                            {#if formErrors.text}
                                <p class="text-red-500 text-[10px] mt-1 font-bold ml-1">{formErrors.text}</p>
                            {/if}
                        </div>

                        <div class="space-y-2">
                            <Label class="text-[11px] font-black uppercase text-gray-400 tracking-widest ml-1">Customer Photo (Optional)</Label>
                            <input
                                type="file"
                                accept="image/*"
                                class="w-full rounded-4xl border-gray-100 bg-gray-50 p-6 focus:bg-white focus:ring-4 focus:ring-black/5 transition-all border outline-none font-bold text-gray-700"
                                onchange={(e) => formData.photo = e.currentTarget.files?.[0] || null}
                            />
                            {#if formErrors.photo}
                                <p class="text-red-500 text-[10px] mt-1 font-bold ml-1">{formErrors.photo}</p>
                            {/if}
                        </div>
                    </div>

                    <div class="px-12 py-10 bg-gray-50/50 border-t border-gray-50 flex justify-end gap-4">
                        <Button variant="ghost" onclick={closeModal} type="button" class="font-black text-gray-400 hover:text-gray-900 px-8">Discard</Button>
                        <Button type="submit" disabled={isProcessing} class="bg-black text-white rounded-full px-12 py-4 h-auto font-black shadow-2xl transition-all">
                            {isProcessing ? 'Saving...' : (editingReview ? 'Save Changes' : 'Add Review')}
                        </Button>
                    </div>
                </form>
            </div>
        </div>
    {/if}
</AppLayout>
