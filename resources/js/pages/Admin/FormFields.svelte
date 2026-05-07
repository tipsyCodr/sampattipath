<script lang="ts">
    import AppHead from '@/components/AppHead.svelte';
    import AppLayout from '@/layouts/AppLayout.svelte';
    import type { BreadcrumbItem } from '@/types';
    import admin from '@/routes/admin';
    const { form_templates } = admin as any;
    import { store, update, destroy } from '@/routes/admin/form_fields';
    import { useForm, page, router } from '@inertiajs/svelte';
    import { untrack } from 'svelte';
    import { LucidePlus, LucidePencil, LucideTrash2, LucideX, LucideGripVertical, LucideSquareDot, LucideArrowLeft } from 'lucide-svelte';
    import Button from '@/components/ui/button/Button.svelte';
    import Input from '@/components/ui/input/Input.svelte';
    import Label from '@/components/ui/label/Label.svelte';

    let { template } = $derived($page.props as any);
    let fields = $state<any[]>([]);

    $effect(() => {
        const sorted = [...template.fields].sort((a: any, b: any) => a.order - b.order);
        untrack(() => {
            fields = sorted;
            console.log('Fields synced from props:', fields.length);
        });
    });

    const breadcrumbs = $derived<BreadcrumbItem[]>([
        { title: 'Form Templates', href: form_templates().url },
        { title: 'Fields - ' + template.name, href: '#' },
    ]);

    let showModal = $state(false);
    let editingField = $state<any>(null);

    let draggedItemIndex = $state<number | null>(null);
    let dragOverItemIndex = $state<number | null>(null);

    function handleDragStart(e: DragEvent, index: number) {
        draggedItemIndex = index;
        if (e.dataTransfer) {
            e.dataTransfer.effectAllowed = 'move';
        }
    }

    function handleDragEnter(e: DragEvent, index: number) {
        e.preventDefault();
        dragOverItemIndex = index;
    }

    function handleDragOver(e: DragEvent) {
        e.preventDefault();
        if (e.dataTransfer) {
            e.dataTransfer.dropEffect = 'move';
        }
    }

    function handleDrop(e: DragEvent, index: number) {
        e.preventDefault();
        dragOverItemIndex = null;
        if (draggedItemIndex === null || draggedItemIndex === index) {
            draggedItemIndex = null;
            return;
        }

        const newFields = [...fields];
        const draggedItem = newFields[draggedItemIndex];

        newFields.splice(draggedItemIndex, 1);
        newFields.splice(index, 0, draggedItem);

        newFields.forEach((field, i) => {
            field.order = i + 1;
        });

        fields = newFields;
        draggedItemIndex = null;

        saveOrder();
    }

    function saveOrder() {
        const payload = fields.map(f => ({ id: f.id, order: f.order }));
        router.post(`/admin/form-templates/${template.id}/fields/reorder`, { fields: payload }, {
            preserveScroll: true,
        });
    }

    const form = useForm({
        label: '',
        name: '',
        type: 'text',
        is_required: false,
        options: '' as any, // Will be parsed as JSON if type is select/radio
        order: untrack(() => (template.fields?.length ?? 0) + 1),
    });

    const fieldTypes = [
        { value: 'text', label: 'Text' },
        { value: 'number', label: 'Number' },
        { value: 'amount', label: 'Amount' },
        { value: 'email', label: 'Email' },
        { value: 'tel', label: 'Phone' },
        { value: 'select', label: 'Select Dropdown' },
        { value: 'radio', label: 'Radio Selection' },
        { value: 'checkbox', label: 'Checkbox' },
        { value: 'date', label: 'Date' },
        { value: 'textarea', label: 'Text Area (Large)' },
    ];

    function openCreateModal() {
        showModal = true;
        editingField = null;
        const currentOrder = template.fields.length + 1;
        form.label = '';
        form.name = '';
        form.type = 'text';
        form.is_required = false;
        form.options = '';
        form.order = currentOrder;
    }

    function openEditModal(field: any) {
        editingField = field;
        
        let optionsStr = '';
        if (field.options) {
            optionsStr = typeof field.options === 'string' ? field.options : JSON.stringify(field.options);
        }

        form.label = field.label || '';
        form.name = field.name || '';
        form.type = field.type || 'text';
        form.is_required = !!field.is_required;
        form.options = optionsStr;
        form.order = field.order || fields.length + 1;
        
        showModal = true;
    }

    function closeModal() {
        showModal = false;
        editingField = null;
        form.reset();
    }

    function handleSubmit() {
        form.transform((data) => {
            let parsedOptions = data.options;
            if (data.options) {
                try {
                    parsedOptions = JSON.parse(data.options as string);
                } catch {
                    // Try comma separated first, then newline
                    if ((data.options as string).includes(',')) {
                        parsedOptions = (data.options as string).split(',').map((o: string) => o.trim()).filter((o: string) => o);
                    } else {
                        parsedOptions = (data.options as string).split('\n').map((o: string) => o.trim()).filter((o: string) => o);
                    }
                }
            }
            return { ...data, options: parsedOptions };
        });

        if (editingField) {
            form.put(update.url({ formField: editingField.id }), {
                onSuccess: () => closeModal(),
            });
        } else {
            form.post(store.url({ formTemplate: template.id }), {
                onSuccess: () => closeModal(),
            });
        }
    }

    function deleteField(id: number) {
        if (confirm('Are you sure you want to remove this field?')) {
            form.delete(destroy.url({ formField: id }));
        }
    }
</script>

<AppHead title="Form Fields" />

<AppLayout {breadcrumbs}>
    <div class="py-12 max-w-5xl mx-auto px-4 sm:px-6">
        <div class="flex items-center gap-6 mb-12">
            <a href={form_templates().url} class="p-4 bg-white border border-gray-100 rounded-full hover:shadow-xl transition-all group">
                <LucideArrowLeft class="h-6 w-6 text-gray-400 group-hover:text-black" />
            </a>
            <div class="space-y-1">
                <h1 class="text-4xl font-black text-gray-900 tracking-tight">{template.name} <span class="text-gray-300 font-extralight ml-2">Fields</span></h1>
                <p class="text-sm font-semibold text-gray-400 uppercase tracking-[0.2em]">Configure your questions and inputs</p>
            </div>
            <Button onclick={openCreateModal} class="ml-auto bg-black hover:bg-gray-800 text-white rounded-full px-8 py-6 h-auto font-black shadow-2xl flex gap-2">
                <LucidePlus class="h-5 w-5" /> Add Field
            </Button>
        </div>

        <div class="space-y-4">
            {#each fields as field, index (field.id)}
                <div
                    role="listitem"
                    draggable="true"
                    ondragstart={(e) => handleDragStart(e, index)}
                    ondragenter={(e) => handleDragEnter(e, index)}
                    ondragover={handleDragOver}
                    ondrop={(e) => handleDrop(e, index)}
                    class="group bg-white border border-gray-100 rounded-2xl p-6 flex items-center gap-6 hover:shadow-2xl hover:border-black/5 transition-all duration-500 {dragOverItemIndex === index ? 'border-dashed border-2 border-indigo-400 opacity-50' : ''} {draggedItemIndex === index ? 'opacity-30' : ''}"
                >
                    <div class="cursor-grab text-gray-200 group-hover:text-gray-400">
                        <LucideGripVertical class="h-6 w-6" />
                    </div>

                    <div class="flex-1">
                        <div class="flex items-center gap-3 mb-1">
                            <h4 class="text-xl font-bold text-gray-900">{field.label || field.name || 'Unnamed Field'}</h4>
                            {#if !field.label}
                                <span class="text-[10px] font-black uppercase tracking-widest text-orange-500 bg-orange-50 px-2 py-0.5 rounded-full border border-orange-100">No Label</span>
                            {/if}
                            {#if field.is_required}
                                <span class="text-[10px] font-black uppercase tracking-widest text-red-500 bg-red-50 px-2 py-0.5 rounded-full border border-red-100">Required</span>
                            {/if}
                        </div>
                        <div class="flex items-center gap-6">
                            <span class="text-xs font-bold text-gray-400 flex items-center gap-2">
                                <LucideSquareDot class="h-3 w-3" /> {field.name}
                            </span>
                            <span class="text-xs font-black uppercase text-indigo-500 tracking-widest bg-indigo-50 px-3 py-1 rounded-full">{field.type}</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 opacity-0 group-hover:opacity-100 transition-opacity">
                        <button onclick={(e) => { e.stopPropagation(); openEditModal(field); }} class="p-3 hover:bg-gray-50 rounded-2xl text-gray-400 hover:text-black transition-all">
                            <LucidePencil class="h-5 w-5" />
                        </button>
                        <button onclick={(e) => { e.stopPropagation(); deleteField(field.id); }} class="p-3 hover:bg-red-50 rounded-2xl text-gray-400 hover:text-red-500 transition-all">
                            <LucideTrash2 class="h-5 w-5" />
                        </button>
                    </div>
                </div>
            {/each}

            {#if fields.length === 0}
                <div class="bg-gray-50 border-2 border-dashed border-gray-100 rounded-[3rem] p-32 text-center">
                    <div class="bg-white p-8 rounded-full w-fit mx-auto mb-8 shadow-xl">
                        <LucidePlus class="h-12 w-12 text-gray-100" />
                    </div>
                    <h3 class="text-2xl font-black text-gray-300">No fields created yet</h3>
                    <button onclick={openCreateModal} class="mt-8 text-black font-black uppercase tracking-widest hover:translate-y-1 transition-transform">Get Started &darr;</button>
                </div>
            {/if}
        </div>
    </div>

    <!-- Modal -->
    {#if showModal}
        <div class="fixed inset-0 bg-black/60 z-100 flex items-center justify-center p-4 backdrop-blur-xl">
            <div class="bg-white rounded-[3rem] shadow-2xl w-full max-w-xl overflow-hidden animate-in fade-in zoom-in duration-300 border border-white/20">
                <div class="px-12 py-10 border-b border-gray-50 flex justify-between items-center bg-gray-100/10">
                    <h2 class="text-3xl font-black text-gray-900 tracking-tight">{editingField ? 'Configure Field' : 'New Input Field'}</h2>
                    <button class="p-3 hover:bg-gray-100 rounded-full transition-all outline-none" onclick={closeModal}>
                        <LucideX class="h-6 w-6 text-gray-400" />
                    </button>
                </div>

                <form onsubmit={(e) => { e.preventDefault(); handleSubmit(); }}>
                    <div class="p-12 space-y-8 max-h-[60vh] overflow-y-auto">
                        {#if Object.keys(form.errors || {}).length > 0}
                            <div class="bg-red-50 text-red-600 p-4 rounded-2xl text-xs font-bold border border-red-100 flex items-center gap-2 animate-in slide-in-from-top-2">
                                <span class="bg-red-600 text-white w-5 h-5 rounded-full flex items-center justify-center text-[10px]">!</span>
                                Please correct the highlighted errors below.
                            </div>
                        {/if}

                        <div class="grid grid-cols-2 gap-8">
                            <div class="space-y-2">
                                <Label class="text-[11px] font-black uppercase text-gray-400 tracking-widest ml-1">Field Label</Label>
                                <Input
                                    bind:value={form.label}
                                    placeholder="e.g. Your Full Name"
                                    required
                                    class="rounded-2xl border-gray-100 bg-gray-50 px-6 font-bold text-lg focus:bg-white focus:ring-4 focus:ring-black/5 transition-all h-14 border"
                                />
                                {#if form.errors.label}
                                    <p class="text-red-500 text-[10px] mt-1 font-bold ml-1">{form.errors.label}</p>
                                {/if}
                            </div>
                            <div class="space-y-2">
                                <Label class="text-[11px] font-black uppercase text-gray-400 tracking-widest ml-1">Database Name (Unique)</Label>
                                <Input
                                    bind:value={form.name}
                                    placeholder="e.g. full_name"
                                    required
                                    class="rounded-2xl border-gray-100 bg-gray-50 px-6 font-bold text-lg focus:bg-white focus:ring-4 focus:ring-black/5 transition-all h-14 border"
                                />
                                {#if form.errors.name}
                                    <p class="text-red-500 text-[10px] mt-1 font-bold ml-1">{form.errors.name}</p>
                                {/if}
                            </div>
                        </div>

                        <div class="space-y-4">
                            <Label class="text-[11px] font-black uppercase text-gray-400 tracking-widest ml-1">Input Type</Label>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-3 p-1 bg-gray-50/50 rounded-4xl border border-gray-100">
                                {#each fieldTypes as type (type.value)}
                                    <label 
                                        class="flex flex-col p-5 rounded-3xl border-2 transition-all cursor-pointer group relative overflow-hidden
                                        {form.type === type.value ? 'border-indigo-600 bg-white shadow-xl ring-4 ring-indigo-500/5' : 'border-transparent bg-transparent hover:bg-white/60'}"
                                    >
                                        <input 
                                            type="radio" 
                                            name="type" 
                                            value={type.value} 
                                            bind:group={form.type} 
                                            class="absolute inset-0 opacity-0 cursor-pointer"
                                        />
                                        <span class="text-[9px] font-black uppercase tracking-widest mb-1 {form.type === type.value ? 'text-indigo-600' : 'text-gray-400 opacity-60'}">{type.value}</span>
                                        <span class="text-xs font-black {form.type === type.value ? 'text-black' : 'text-gray-500/80'}">{type.label}</span>
                                        
                                        {#if form.type === type.value}
                                            <div class="absolute -right-2 -bottom-2 bg-indigo-600/10 w-8 h-8 rounded-full blur-xl"></div>
                                        {/if}
                                    </label>
                                {/each}
                            </div>
                            {#if form.errors.type}
                                <p class="text-red-500 text-[10px] mt-1 font-bold ml-1">{form.errors.type}</p>
                            {/if}
                        </div>

                        <div class="flex items-center gap-3 p-6 bg-gray-50 rounded-4xl border border-gray-100">
                            <input
                                type="checkbox"
                                id="req"
                                bind:checked={form.is_required}
                                class="h-6 w-6 rounded-lg text-indigo-600 focus:ring-indigo-500 transition-all cursor-pointer"
                            />
                            <Label for="req" class="text-sm font-black text-gray-600 uppercase tracking-widest cursor-pointer select-none">Mark as Required</Label>
                        </div>

                        {#if ['select', 'radio', 'checkbox'].includes(form.type)}
                            <div class="space-y-2">
                                <Label class="text-[11px] font-black uppercase text-gray-400 tracking-widest ml-1">Options (One per line or JSON)</Label>
                                <textarea
                                    bind:value={form.options}
                                    placeholder="Option A\nOption B\nOption C"
                                    required
                                    class="w-full rounded-4xl border-gray-100 bg-gray-50 p-6 h-32 focus:bg-white focus:ring-4 focus:ring-black/5 transition-all border outline-none font-bold"
                                ></textarea>
                                {#if form.errors.options}
                                    <p class="text-red-500 text-[10px] mt-1 font-bold ml-1">{form.errors.options}</p>
                                {/if}
                            </div>
                        {/if}
                    </div>

                    <div class="px-12 py-10 bg-gray-50/50 border-t border-gray-50 flex justify-end gap-4">
                        <Button variant="ghost" onclick={closeModal} type="button" class="font-black text-gray-400 hover:text-gray-900 px-8">Discard</Button>
                        <Button type="submit" disabled={form.processing} class="bg-black text-white rounded-full px-12 py-4 h-auto font-black shadow-2xl transition-all">
                            {editingField ? 'Save Field' : 'Add to Form'}
                        </Button>
                    </div>
                </form>
            </div>
        </div>
    {/if}
</AppLayout>
