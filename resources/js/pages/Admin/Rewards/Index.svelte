<script lang="ts">
    import AppHead from '@/components/AppHead.svelte';
    import AppLayout from '@/layouts/AppLayout.svelte';
    import type { BreadcrumbItem } from '@/types';
    import { router, page } from '@inertiajs/svelte';
    import { LucidePlus, LucidePencil, LucideTrash2, LucideX, Trophy, ExternalLink } from 'lucide-svelte';
    import Button from '@/components/ui/button/Button.svelte';
    import Input from '@/components/ui/input/Input.svelte';
    import Label from '@/components/ui/label/Label.svelte';

    let { rewards = [] } = $derived($page.props as any);

    const breadcrumbs: BreadcrumbItem[] = [
        { title: 'Dashboard', href: '/dashboard' },
        { title: 'Reward & Recognition', href: '#' },
    ];

    let showModal = $state(false);
    let editingReward = $state<any>(null);
    let isProcessing = $state(false);
    let formErrors = $state<Record<string, string>>({});

    let formData = $state({
        link: '',
        text: '',
        photo: null as File | null,
    });

    function openCreateModal() {
        editingReward = null;
        formData.link = '';
        formData.text = '';
        formData.photo = null;
        formErrors = {};
        showModal = true;
    }

    function openEditModal(item: any) {
        editingReward = item;
        formData.link = item.link || '';
        formData.text = item.text;
        formData.photo = null;
        formErrors = {};
        showModal = true;
    }

    function closeModal() {
        showModal = false;
        editingReward = null;
        formErrors = {};
    }

    function handleSubmit() {
        isProcessing = true;
        
        const url = editingReward 
            ? `/admin/rewards/${editingReward.id}` 
            : '/admin/rewards';

        const payload: any = {
            link: formData.link,
            text: formData.text,
        };

        if (formData.photo) {
            payload.photo = formData.photo;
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

    function deleteReward(id: number) {
        if (confirm('Are you sure you want to delete this reward?')) {
            router.delete(`/admin/rewards/${id}`);
        }
    }
</script>

<AppHead title="Reward & Recognition" />

<AppLayout {breadcrumbs}>
    <div class="py-12 max-w-6xl mx-auto px-4 sm:px-6">
        <div class="flex items-center gap-6 mb-12">
            <div class="p-4 bg-white border border-gray-100 rounded-full shadow-sm">
                <Trophy class="h-6 w-6 text-black" />
            </div>
            <div class="space-y-1">
                <h1 class="text-4xl font-black text-gray-900 tracking-tight">Reward & Recognition</h1>
                <p class="text-sm font-semibold text-gray-400 uppercase tracking-[0.2em]">Manage achievements and recognitions</p>
            </div>
            <Button onclick={openCreateModal} class="ml-auto bg-black hover:bg-gray-800 text-white rounded-full px-8 py-6 h-auto font-black shadow-2xl flex gap-2">
                <LucidePlus class="h-5 w-5" /> Add Reward
            </Button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            {#each rewards as item (item.id)}
                <div class="bg-white border border-gray-100 rounded-4xl overflow-hidden hover:shadow-2xl hover:-translate-y-2 transition-all p-6 flex flex-col group">
                    {#if item.photo}
                        <div class="relative -m-6 mb-6 h-48 overflow-hidden rounded-t-4xl">
                            <img src={item.photo} alt="Reward" class="w-full h-full object-cover" />
                            <div class="absolute inset-0 bg-linear-to-t from-black/30 to-transparent"></div>
                        </div>
                    {/if}

                    <div class="flex-1 flex flex-col gap-4">
                        <div>
                            <p class="text-lg font-medium text-gray-700 leading-relaxed">
                                {@html item.text.replace(/(https?:\/\/[^\s]+)/g, '<a href="$1" target="_blank" class="text-blue-600 hover:underline inline-flex items-center gap-1">$1 <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-external-link"><path d="M15 3h6v6"/><path d="M10 14 21 3"/><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/></svg></a>')}
                            </p>
                            {#if item.link}
                                <a href={item.link} target="_blank" class="mt-4 inline-flex items-center gap-2 text-sm font-bold text-gray-900 bg-gray-50 px-4 py-2 rounded-full hover:bg-gray-100 transition-colors">
                                    <ExternalLink class="h-3 w-3" /> Visit Link
                                </a>
                            {/if}
                        </div>

                        <div class="flex items-center gap-2 mt-auto pt-4 border-t border-gray-100">
                            <button onclick={() => openEditModal(item)} class="p-3 hover:bg-gray-50 rounded-2xl text-gray-400 hover:text-black transition-all border border-transparent hover:border-gray-100 flex-1">
                                <LucidePencil class="h-4 w-4 mx-auto" />
                            </button>
                            <button onclick={() => deleteReward(item.id)} class="p-3 hover:bg-red-50 rounded-2xl text-gray-400 hover:text-red-500 transition-all border border-transparent hover:border-red-100 flex-1">
                                <LucideTrash2 class="h-4 w-4 mx-auto" />
                            </button>
                        </div>
                    </div>
                </div>
            {/each}

            {#if rewards.length === 0}
                <div class="col-span-full text-center py-24 bg-white border border-gray-100 rounded-[3rem]">
                    <div class="w-20 h-20 bg-gray-50 rounded-full mx-auto flex items-center justify-center mb-6">
                        <Trophy class="h-8 w-8 text-gray-300" />
                    </div>
                    <h3 class="text-2xl font-black text-gray-900 mb-2">No Rewards Yet</h3>
                    <p class="text-gray-500 font-bold mb-8">Add your first achievement or recognition.</p>
                    <Button onclick={openCreateModal} class="bg-black hover:bg-gray-800 text-white rounded-full px-8 py-5 font-black flex gap-2 mx-auto">
                        <LucidePlus class="h-5 w-5" /> Add Reward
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
                    <h2 class="text-3xl font-black text-gray-900 tracking-tight">{editingReward ? 'Edit Reward' : 'Add Reward'}</h2>
                    <button class="p-3 hover:bg-gray-100 rounded-full transition-all outline-none" onclick={closeModal}>
                        <LucideX class="h-6 w-6 text-gray-400" />
                    </button>
                </div>

                <form onsubmit={(e) => { e.preventDefault(); handleSubmit(); }}>
                    <div class="p-12 space-y-8 max-h-[60vh] overflow-y-auto">
                        <div class="space-y-2">
                            <Label class="text-[11px] font-black uppercase text-gray-400 tracking-widest ml-1">Reward Text</Label>
                            <textarea
                                bind:value={formData.text}
                                placeholder="Write about the achievement..."
                                required
                                class="w-full rounded-4xl border-gray-100 bg-gray-50 p-6 h-40 focus:bg-white focus:ring-4 focus:ring-black/5 transition-all border outline-none font-bold"
                            ></textarea>
                            {#if formErrors.text}
                                <p class="text-red-500 text-[10px] mt-1 font-bold ml-1">{formErrors.text}</p>
                            {/if}
                        </div>

                        <div class="space-y-2">
                            <Label class="text-[11px] font-black uppercase text-gray-400 tracking-widest ml-1">Main Link (Optional)</Label>
                            <Input
                                bind:value={formData.link}
                                placeholder="https://..."
                                type="url"
                                class="rounded-4xl border-gray-100 bg-gray-50 px-6 font-bold text-lg focus:bg-white focus:ring-4 focus:ring-black/5 transition-all h-14 border"
                            />
                            {#if formErrors.link}
                                <p class="text-red-500 text-[10px] mt-1 font-bold ml-1">{formErrors.link}</p>
                            {/if}
                        </div>

                        <div class="space-y-2">
                            <Label class="text-[11px] font-black uppercase text-gray-400 tracking-widest ml-1">Photo (Optional)</Label>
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
                            {isProcessing ? 'Saving...' : (editingReward ? 'Save Changes' : 'Add Reward')}
                        </Button>
                    </div>
                </form>
            </div>
        </div>
    {/if}
</AppLayout>
