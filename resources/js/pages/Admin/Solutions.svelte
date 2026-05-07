<script lang="ts">
    import AppHead from '@/components/AppHead.svelte';
    import AppLayout from '@/layouts/AppLayout.svelte';
    import type { BreadcrumbItem } from '@/types';
    import { dashboard } from '@/routes';
    import { store, update, destroy } from '@/routes/admin/solutions';
    import admin from '@/routes/admin';
    const { plans: plansRoute } = admin as any;
    import { useForm, page } from '@inertiajs/svelte';
    import { LucidePlus, LucidePencil, LucideTrash2, LucideX } from 'lucide-svelte';
    import Button from '@/components/ui/button/Button.svelte';
    import Input from '@/components/ui/input/Input.svelte';
    import Label from '@/components/ui/label/Label.svelte';

    const { solutions }: any = $page.props;

    const breadcrumbs: BreadcrumbItem[] = [
        { title: 'Dashboard', href: dashboard().url },
        { title: 'Solutions', href: '#' },
    ];

    let showModal = $state(false);
    let editingSolution = $state<any>(null);

    const form = useForm({
        name: '',
    });

    function openCreateModal() {
        editingSolution = null;
        form.defaults({ name: '' });
        form.reset();
        showModal = true;
    }

    function openEditModal(solution: any) {
        editingSolution = solution;
        form.defaults({ name: solution.name });
        form.reset();
        showModal = true;
    }

    function closeModal() {
        showModal = false;
        editingSolution = null;
        form.reset();
    }

    function handleSubmit() {
        if (editingSolution) {
            form.put(update.url({ solution: editingSolution.id }), {
                onSuccess: () => closeModal(),
            });
        } else {
            form.post(store.url(), {
                onSuccess: () => closeModal(),
            });
        }
    }

    function deleteSolution(id: number) {
        if (confirm('Are you sure you want to delete this solution? All associated plans will also be deleted.')) {
            form.delete(destroy.url({ solution: id }));
        }
    }
</script>

<AppHead title="Solutions" />

<AppLayout {breadcrumbs}>
    <div class="py-8 max-w-6xl mx-auto px-4 sm:px-6">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold tracking-tight">Solutions</h1>
                <p class="text-muted-foreground mt-1 text-sm">
                    Manage service categories like Health, Life, etc.
                </p>
            </div>
            <Button onclick={openCreateModal} class="flex items-center gap-2 px-6 shadow-lg hover:shadow-xl transition-all">
                <LucidePlus class="h-4 w-4" /> Add Solution
            </Button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            {#each solutions as solution}
                <div class="bg-white rounded-2xl border shadow-sm hover:shadow-md transition-all p-6 group">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="text-xl font-bold text-gray-900 mb-1">{solution.name}</h3>
                            <p class="text-xs font-medium text-gray-400 uppercase tracking-widest">{solution.slug}</p>
                        </div>
                        <div class="flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                            <Button variant="ghost" size="sm" onclick={() => openEditModal(solution)}>
                                <LucidePencil class="h-4 w-4 text-gray-500" />
                            </Button>
                            <Button variant="ghost" size="sm" onclick={() => deleteSolution(solution.id)}>
                                <LucideTrash2 class="h-4 w-4 text-red-500" />
                            </Button>
                        </div>
                    </div>
                    <div class="mt-6 pt-6 border-t flex justify-between items-center">
                        <span class="text-sm font-semibold text-gray-500">
                            {solution.plans_count} Plans
                        </span>
                        <a href={plansRoute.url({ query: { solution_id: solution.id } })} class="text-xs font-bold text-primary hover:underline uppercase tracking-wider">
                            View Plans &rarr;
                        </a>
                    </div>
                </div>
            {/each}
        </div>
    </div>

    <!-- Modal -->
    {#if showModal}
        <div class="fixed inset-0 bg-black/60 z-50 flex items-center justify-center p-4 backdrop-blur-sm">
            <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md overflow-hidden animate-in fade-in zoom-in duration-200">
                <div class="px-6 py-5 border-b flex justify-between items-center bg-gray-50/50">
                    <h2 class="text-xl font-bold text-gray-900">{editingSolution ? 'Edit Solution' : 'Add New Solution'}</h2>
                    <button class="p-2 hover:bg-gray-200 rounded-full transition-colors" onclick={closeModal}>
                        <LucideX class="h-5 w-5 text-gray-500" />
                    </button>
                </div>
                
                <form onsubmit={(e) => { e.preventDefault(); handleSubmit(); }}>
                    <div class="p-6 space-y-4">
                        <div class="space-y-2">
                            <Label for="name">Solution Name</Label>
                            <Input 
                                id="name" 
                                bind:value={form.name} 
                                placeholder="e.g. Health Insurance" 
                                required 
                                class="rounded-xl"
                            />
                            {#if form.errors.name}
                                <p class="text-red-500 text-xs mt-1 font-medium">{form.errors.name}</p>
                            {/if}
                        </div>
                    </div>
                    
                    <div class="px-6 py-5 bg-gray-50 border-t flex justify-end gap-3">
                        <Button variant="ghost" onclick={closeModal} type="button">Cancel</Button>
                        <Button type="submit" disabled={form.processing} class="px-8 shadow-md">
                            {editingSolution ? 'Update' : 'Create'}
                        </Button>
                    </div>
                </form>
            </div>
        </div>
    {/if}
</AppLayout>
