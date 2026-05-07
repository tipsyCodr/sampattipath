<script lang="ts">
    import AppHead from '@/components/AppHead.svelte';
    import AppLayout from '@/layouts/AppLayout.svelte';
    import type { BreadcrumbItem } from '@/types';
    import { dashboard } from '@/routes';
    import { store, update, destroy, fields } from '@/routes/admin/form_templates';
    import { useForm, page } from '@inertiajs/svelte';
    import { LucidePlus, LucidePencil, LucideTrash2, LucideX, LucideClipboardList, LucideHash } from 'lucide-svelte';
    import Button from '@/components/ui/button/Button.svelte';
    import Input from '@/components/ui/input/Input.svelte';
    import Label from '@/components/ui/label/Label.svelte';

    const { templates }: any = $page.props;

    const breadcrumbs: BreadcrumbItem[] = [
        { title: 'Dashboard', href: dashboard().url },
        { title: 'Form Templates', href: '#' },
    ];

    let showModal = $state(false);
    let editingTemplate = $state<any>(null);

    const form = useForm({
        name: '',
        description: '',
    });

    function openCreateModal() {
        showModal = true;
        editingTemplate = null;
        form.defaults({
            name: '',
            description: '',
        });
        form.reset();
    }

    function openEditModal(template: any) {
        showModal = true;
        editingTemplate = template;
        form.defaults({
            name: template.name,
            description: template.description || '',
        });
        form.reset();
    }

    function closeModal() {
        showModal = false;
        editingTemplate = null;
        form.reset();
    }

    function handleSubmit() {
        if (editingTemplate) {
            form.put(update.url({ formTemplate: editingTemplate.id }), {
                onSuccess: () => closeModal(),
            });
        } else {
            form.post(store.url(), {
                onSuccess: () => closeModal(),
            });
        }
    }

    function deleteTemplate(id: number) {
        if (confirm('Are you sure you want to delete this template? All associated fields and plans will be affected.')) {
            form.delete(destroy.url({ formTemplate: id }));
        }
    }
</script>

<AppHead title="Form Templates" />

<AppLayout {breadcrumbs}>
    <div class="py-12 max-w-6xl mx-auto px-4 sm:px-6">
        <div class="flex justify-between items-end mb-10">
            <div class="space-y-1">
                <h1 class="text-4xl font-black tracking-tight text-gray-900">Form Templates</h1>
                <p class="text-muted-foreground text-sm font-medium">Design reusable form structures for your service plans.</p>
            </div>
            <Button onclick={openCreateModal} class="bg-black hover:bg-gray-800 text-white rounded-full px-8 py-6 h-auto font-bold shadow-2xl transition-all hover:scale-105 active:scale-95 flex gap-2">
                <LucidePlus class="h-5 w-5" /> Create Template
            </Button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            {#each templates as template, index (template.id)}
                <div class="group relative bg-white border border-gray-100 rounded-4xl p-8 shadow-sm hover:shadow-2xl hover:border-black/5 transition-all duration-500">
                    <div class="flex justify-between items-start mb-6">
                        <div class="p-4 bg-gray-50 rounded-2xl group-hover:bg-black group-hover:text-white transition-colors duration-500">
                            <LucideClipboardList class="h-8 w-8" />
                        </div>
                        <div class="flex gap-2">
                            <button onclick={() => openEditModal(template)} class="p-2 hover:bg-gray-100 rounded-full text-gray-400 hover:text-black transition-colors">
                                <LucidePencil class="h-4 w-4" />
                            </button>
                            <button onclick={() => deleteTemplate(template.id)} class="p-2 hover:bg-red-50 rounded-full text-gray-400 hover:text-red-600 transition-colors">
                                <LucideTrash2 class="h-4 w-4" />
                            </button>
                        </div>
                    </div>

                    <h3 class="text-2xl font-black text-gray-900 mb-2">{template.name}</h3>
                    <p class="text-gray-500 text-sm leading-relaxed mb-8 line-clamp-2">{template.description || 'No description provided.'}</p>

                    <div class="flex items-center justify-between mt-auto">
                        <div class="flex items-center gap-2 px-4 py-2 bg-gray-50 rounded-full border border-gray-100">
                            <LucideHash class="h-3 w-3 text-gray-400" />
                            <span class="text-xs font-black text-gray-600 uppercase tracking-tighter">{template.fields_count} Fields</span>
                        </div>

                        <a
                            href={fields.url({ formTemplate: template.id })}
                            class="text-xs font-black uppercase tracking-widest text-black hover:translate-x-1 transition-transform flex items-center gap-2"
                        >
                            Configure Fields &rarr;
                        </a>
                    </div>
                </div>
            {/each}
        </div>
    </div>

    <!-- Modal -->
    {#if showModal}
        <div class="fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4 backdrop-blur-md">
            <div class="bg-white rounded-[2.5rem] shadow-2xl w-full max-w-lg overflow-hidden animate-in fade-in zoom-in duration-300 border border-white/20">
                <div class="px-10 py-8 border-b border-gray-50 flex justify-between items-center">
                    <h2 class="text-3xl font-black text-gray-900 tracking-tight">{editingTemplate ? 'Edit Template' : 'New Template'}</h2>
                    <button class="p-3 hover:bg-gray-100 rounded-full transition-all" onclick={closeModal}>
                        <LucideX class="h-6 w-6 text-gray-400" />
                    </button>
                </div>

                <form onsubmit={(e) => { e.preventDefault(); handleSubmit(); }}>
                    <div class="p-10 space-y-8">
                        {#if Object.keys(form.errors).length > 0}
                            <div class="bg-red-50 text-red-600 p-4 rounded-2xl text-xs font-bold border border-red-100 flex items-center gap-2 animate-in slide-in-from-top-2">
                                <span class="bg-red-600 text-white w-5 h-5 rounded-full flex items-center justify-center text-[10px]">!</span>
                                Please correct the highlighted errors below.
                            </div>
                        {/if}
                        <div class="space-y-3">
                            <Label for="name" class="text-xs font-black uppercase text-gray-400 tracking-widest ml-1">Template Name</Label>
                            <Input
                                id="name"
                                bind:value={form.name}
                                placeholder="e.g. Life Insurance Form"
                                required
                                class="rounded-2xl border-gray-100 bg-gray-50/50 px-6 py-4 h-14 focus:bg-white focus:ring-4 focus:ring-black/5 transition-all text-lg font-bold"
                            />
                            {#if form.errors.name}
                                <p class="text-red-500 text-[10px] mt-1 font-bold ml-1">{form.errors.name}</p>
                            {/if}
                        </div>

                        <div class="space-y-3">
                            <Label for="description" class="text-xs font-black uppercase text-gray-400 tracking-widest ml-1">Description</Label>
                            <textarea
                                id="description"
                                bind:value={form.description}
                                placeholder="What is this template for?"
                                class="w-full rounded-2xl border-gray-100 bg-gray-50/50 p-6 h-32 focus:bg-white focus:ring-4 focus:ring-black/5 transition-all outline-none text-gray-700 font-medium border"
                            ></textarea>
                            {#if form.errors.description}
                                <p class="text-red-500 text-[10px] mt-1 font-bold ml-1">{form.errors.description}</p>
                            {/if}
                        </div>
                    </div>

                    <div class="px-10 py-8 bg-gray-50/50 border-t border-gray-50 flex justify-end gap-4">
                        <Button variant="ghost" onclick={closeModal} type="button" class="font-black text-gray-400 hover:text-gray-900 rounded-full px-8">Discard</Button>
                        <Button type="submit" disabled={form.processing} class="px-10 bg-black text-white rounded-full font-black shadow-xl hover:shadow-black/20 py-4 h-auto">
                            {editingTemplate ? 'Save Changes' : 'Create Template'}
                        </Button>
                    </div>
                </form>
            </div>
        </div>
    {/if}
</AppLayout>
