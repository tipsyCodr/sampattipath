<script lang="ts">
    import AppHead from '@/components/AppHead.svelte';
    import AppLayout from '@/layouts/AppLayout.svelte';
    import type { BreadcrumbItem } from '@/types';
    import { dashboard } from '@/routes';
    import { store, update, destroy, extra_fields } from '@/routes/admin/plans';
    import { useForm, page, router } from '@inertiajs/svelte';
    import { 
        LucidePlus, LucidePencil, LucideTrash2, LucideX, LucideLayout, 
        LucideFileText, LucideSettings2, LucideCheckSquare, LucideSquare, 
        LucideFilter, LucideChevronDown, LucideTrash, LucideSave, LucidePlusCircle
    } from 'lucide-svelte';
    import Button from '@/components/ui/button/Button.svelte';
    import Input from '@/components/ui/input/Input.svelte';
    import Label from '@/components/ui/label/Label.svelte';

    let { plans, solutions, formTemplates, currentSolutionId } = $derived($page.props as any);

    const breadcrumbs: BreadcrumbItem[] = [
        { title: 'Dashboard', href: dashboard().url },
        { title: 'Plans', href: '#' },
    ];

    let showModal = $state(false);
    let editingPlan = $state<any>(null);
    let selectedIds = $state<number[]>([]);
    let bulkOperation = $state<'template' | 'extra_fields' | 'edit_extra_fields' | null>(null);
    let commonFields = $state<any[]>([]);
    let isLoadingCommonFields = $state(false);
    let editingCommonField = $state<any>(null);

    const form = useForm({
        name: '',
        solution_id: '',
        form_template_id: '',
        key_points: '',
    });

    const bulkForm = useForm({
        ids: [] as number[],
        form_template_id: '',
        fields: [{ label: '', name: '', type: 'text', is_required: false, options: [] as any[], order: 0 }]
    });

    function openCreateModal() {
        editingPlan = null;
        form.defaults({
            name: '',
            solution_id: currentSolutionId || '',
            form_template_id: '',
            key_points: '',
        });
        form.reset();
        showModal = true;
    }

    function openEditModal(plan: any) {
        editingPlan = plan;
        form.defaults({
            name: plan.name,
            solution_id: plan.solution_id,
            form_template_id: plan.form_template_id,
            key_points: plan.key_points || '',
        });
        form.reset();
        showModal = true;
    }

    function closeModal() {
        showModal = false;
        editingPlan = null;
        form.reset();
    }

    function handleSubmit() {
        if (editingPlan) {
            form.put(update.url({ plan: editingPlan.id }), {
                onSuccess: () => closeModal(),
            });
        } else {
            form.post(store.url(), {
                onSuccess: () => closeModal(),
            });
        }
    }

    function deletePlan(id: number) {
        if (confirm('Are you sure you want to delete this plan?')) {
            form.delete(destroy.url({ plan: id }));
        }
    }

    // Selection logic
    function toggleSelectAll() {
        if (selectedIds.length === plans.length) {
            selectedIds = [];
        } else {
            selectedIds = plans.map((p: any) => p.id);
        }
    }

    function toggleSelect(id: number) {
        if (selectedIds.includes(id)) {
            selectedIds = selectedIds.filter(i => i !== id);
        } else {
            selectedIds = [...selectedIds, id];
        }
    }

    function filterBySolution(id: string) {
        router.get('/admin/plans', { solution_id: id }, { preserveState: true });
    }

    // Bulk actions
    function handleBulkDelete() {
        if (confirm(`Are you sure you want to delete ${selectedIds.length} plans?`)) {
            router.post('/admin/plans/bulk-delete', { ids: selectedIds }, {
                onSuccess: () => selectedIds = []
            });
        }
    }

    function openBulkTemplateModal() {
        bulkForm.ids = selectedIds;
        bulkForm.form_template_id = '';
        bulkOperation = 'template';
    }

    function openBulkExtraFieldsModal() {
        bulkForm.ids = selectedIds;
        bulkForm.fields = [{ label: '', name: '', type: 'text', is_required: false, options: [], order: 0 }];
        bulkOperation = 'extra_fields';
    }

    function closeBulkModal() {
        bulkOperation = null;
        editingCommonField = null;
        commonFields = [];
        bulkForm.reset();
    }

    async function openBulkEditExtraFieldsModal() {
        isLoadingCommonFields = true;
        try {
            const response = await fetch('/admin/plans/get-common-extra-fields', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-XSRF-TOKEN': decodeURIComponent(document.cookie.split('; ').find(row => row.startsWith('XSRF-TOKEN='))?.split('=')[1] || ''),
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ ids: selectedIds })
            });
            const data = await response.json();
            commonFields = data.fields;
            bulkOperation = 'edit_extra_fields';
        } catch (error) {
            console.error(error);
            alert('Failed to fetch common fields. Please try again.');
        } finally {
            isLoadingCommonFields = false;
        }
    }

    function handleEditCommonField(field: any) {
        editingCommonField = { ...field, original_name: field.name };
        // Pre-parse options if they are a string or array
        if (typeof editingCommonField.options === 'string') {
            try { 
                const parsed = JSON.parse(editingCommonField.options);
                editingCommonField.options_text = Array.isArray(parsed) ? parsed.join(', ') : editingCommonField.options;
            } catch {
                editingCommonField.options_text = editingCommonField.options;
            }
        } else if (Array.isArray(editingCommonField.options)) {
            editingCommonField.options_text = editingCommonField.options.join(', ');
        } else {
            editingCommonField.options_text = '';
        }
    }

    function handleBulkUpdateCommonField() {
        const options = editingCommonField.options_text.split(',').map((s: string) => s.trim()).filter((s: string) => s !== '');
        
        router.post('/admin/plans/bulk-update-extra-field', {
            ids: selectedIds,
            original_name: editingCommonField.original_name,
            label: editingCommonField.label,
            type: editingCommonField.type,
            is_required: editingCommonField.is_required,
            options: options
        }, {
            onSuccess: () => {
                editingCommonField = null;
                openBulkEditExtraFieldsModal(); // Refresh the list
            }
        });
    }

    function handleBulkRemoveCommonField(fieldName: string) {
        if (confirm(`Are you sure you want to remove the field "${fieldName}" from all ${selectedIds.length} selected plans?`)) {
            router.post('/admin/plans/bulk-remove-extra-field', {
                ids: selectedIds,
                field_name: fieldName
            }, {
                onSuccess: () => {
                    openBulkEditExtraFieldsModal(); // Refresh the list
                }
            });
        }
    }

    function submitBulkTemplate() {
        bulkForm.post('/admin/plans/bulk-update-template', {
            onSuccess: () => {
                closeBulkModal();
                selectedIds = [];
            }
        });
    }

    function submitBulkExtraFields() {
        bulkForm.post('/admin/plans/bulk-add-extra-fields', {
            onSuccess: () => {
                closeBulkModal();
                selectedIds = [];
            }
        });
    }

    function handleBulkClearExtraFields() {
        if (confirm(`Are you sure you want to delete ALL extra fields from the ${selectedIds.length} selected plans? This action cannot be undone.`)) {
            router.post('/admin/plans/bulk-delete-extra-fields', { ids: selectedIds }, {
                onSuccess: () => {
                    selectedIds = [];
                }
            });
        }
    }

    function addField() {
        bulkForm.fields = [...bulkForm.fields, { label: '', name: '', type: 'text', is_required: false, options: [], order: bulkForm.fields.length }];
    }

    function removeField(index: number) {
        bulkForm.fields = bulkForm.fields.filter((_, i) => i !== index);
    }
</script>

<AppHead title="Plans" />

<AppLayout {breadcrumbs}>
    <div class="py-8 max-w-6xl mx-auto px-4 sm:px-6">
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
            <div>
                <h1 class="text-3xl font-bold tracking-tight text-gray-900 flex items-center gap-3">
                    <LucideLayout class="h-8 w-8 text-indigo-600" /> Plans
                </h1>
                <p class="text-muted-foreground mt-2 text-sm max-w-md">
                    Manage insurance/service plans with key information and form templates.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <div class="relative min-w-[200px]">
                    <select 
                        onchange={(e) => filterBySolution(e.currentTarget.value)}
                        value={currentSolutionId || ''}
                        class="w-full bg-white border border-gray-200 rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 outline-none appearance-none transition-all cursor-pointer"
                    >
                        <option value="">Filter by Solution</option>
                        {#each solutions as solution}
                            <option value={solution.id}>{solution.name}</option>
                        {/each}
                    </select>
                    <LucideFilter class="absolute right-3 top-2.5 h-4 w-4 text-gray-400 pointer-events-none" />
                </div>

                {#if currentSolutionId}
                    <Button 
                        variant="ghost" 
                        onclick={() => router.get('/admin/plans')} 
                        class="text-sm font-semibold text-gray-500 hover:text-gray-900 border border-gray-200 rounded-xl h-[38px]"
                    >
                        <LucideX class="h-4 w-4 mr-2" /> Clear
                    </Button>
                {/if}
                <Button onclick={openCreateModal} class="flex items-center gap-2 px-6 shadow-indigo-200/50 shadow-xl hover:shadow-2xl transition-all bg-indigo-600 hover:bg-indigo-700 h-[38px] rounded-xl font-bold">
                    <LucidePlus class="h-4 w-4" /> Add Plan
                </Button>
            </div>
        </div>

        {#if selectedIds.length > 0}
            <div class="mb-6 bg-indigo-600 p-4 rounded-2xl shadow-xl shadow-indigo-200 flex flex-col md:flex-row items-center justify-between gap-4 animate-in slide-in-from-top-4 duration-300">
                <div class="flex items-center gap-3 text-white">
                    <div class="bg-white/20 p-2 rounded-lg">
                        <LucideCheckSquare class="h-5 w-5" />
                    </div>
                    <span class="font-bold">{selectedIds.length} plans selected</span>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <Button variant="outline" size="sm" onclick={openBulkTemplateModal} class="bg-white/10 border-white/20 text-white hover:bg-white/20 rounded-xl font-bold border">
                        Change Template
                    </Button>
                    <Button variant="outline" size="sm" onclick={openBulkExtraFieldsModal} class="bg-white/10 border-white/20 text-white hover:bg-white/20 rounded-xl font-bold border">
                        Add Extra Fields
                    </Button>
                    <Button variant="outline" size="sm" disabled={isLoadingCommonFields} onclick={openBulkEditExtraFieldsModal} class="bg-white/10 border-white/20 text-white hover:bg-white/20 rounded-xl font-bold border">
                        {#if isLoadingCommonFields}
                            <span class="animate-pulse">Loading...</span>
                        {:else}
                            Edit Common Fields
                        {/if}
                    </Button>
                    <Button variant="outline" size="sm" onclick={handleBulkClearExtraFields} class="bg-rose-500/10 border-rose-500/20 text-rose-200 hover:bg-rose-500/20 rounded-xl font-bold border">
                        <LucideTrash class="h-4 w-4 mr-2" /> Clear Extra Fields
                    </Button>
                    <Button variant="destructive" size="sm" onclick={handleBulkDelete} class="bg-red-500 hover:bg-red-600 text-white rounded-xl font-bold border-none">
                        <LucideTrash class="h-4 w-4 mr-2" /> Delete Selected
                    </Button>
                    <Button variant="ghost" size="sm" onclick={() => selectedIds = []} class="text-white hover:bg-white/10 rounded-xl h-8">
                        Cancel
                    </Button>
                </div>
            </div>
        {/if}

        <div class="border rounded-2xl shadow-sm overflow-hidden bg-white">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 border-b text-gray-500 uppercase font-black text-[11px] tracking-wider">
                        <tr>
                            <th class="py-5 px-6 w-10">
                                <button onclick={toggleSelectAll} class="text-gray-400 hover:text-indigo-600 transition-colors">
                                    {#if selectedIds.length === plans.length && plans.length > 0}
                                        <LucideCheckSquare class="h-5 w-5 text-indigo-600" />
                                    {:else}
                                        <LucideSquare class="h-5 w-5" />
                                    {/if}
                                </button>
                            </th>
                            <th class="py-5 px-6">Plan Name</th>
                            <th class="py-5 px-6">Solution</th>
                            <th class="py-5 px-6">Template</th>
                            <th class="py-5 px-6 text-center">Extra Fields</th>
                            <th class="py-5 px-6 text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y text-gray-700">
                        {#each plans as plan}
                            <tr class="hover:bg-gray-50/50 transition-colors {selectedIds.includes(plan.id) ? 'bg-indigo-50/30' : ''}">
                                <td class="py-5 px-6 w-10">
                                    <button onclick={() => toggleSelect(plan.id)} class="text-gray-400 hover:text-indigo-600 transition-colors">
                                        {#if selectedIds.includes(plan.id)}
                                            <LucideCheckSquare class="h-5 w-5 text-indigo-600" />
                                        {:else}
                                            <LucideSquare class="h-5 w-5" />
                                        {/if}
                                    </button>
                                </td>
                                <td class="py-5 px-6 font-bold text-gray-900">{plan.name}</td>
                                <td class="py-5 px-6">
                                    <span class="bg-blue-50 text-blue-700 px-3 py-1 rounded-full text-xs font-bold border border-blue-100">
                                        {plan.solution?.name}
                                    </span>
                                </td>
                                <td class="py-5 px-6">
                                    <span class="flex items-center gap-2 text-xs font-semibold text-gray-500">
                                        <LucideFileText class="h-4 w-4 text-gray-400" />
                                        {plan.form_template?.name}
                                    </span>
                                </td>
                                <td class="py-5 px-6 text-center">
                                    {#if plan.extra_fields_count > 0}
                                        <span class="bg-indigo-50 text-indigo-700 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-tighter border border-indigo-100/50">
                                            +{plan.extra_fields_count} Fields
                                        </span>
                                    {:else}
                                        <span class="text-gray-300 text-[10px] uppercase font-bold tracking-widest italic">None</span>
                                    {/if}
                                </td>
                                <td class="py-5 px-6 text-center space-x-1">
                                    <a href={extra_fields.url({ plan: plan.id })} class="inline-flex items-center justify-center p-2 rounded-lg hover:bg-indigo-50 text-gray-400 hover:text-indigo-600 transition-colors" title="Plan Specific Fields">
                                        <LucideSettings2 class="h-4 w-4" />
                                    </a>
                                    <Button variant="ghost" size="sm" onclick={() => openEditModal(plan)} class="hover:bg-amber-50 hover:text-amber-600 transition-colors">
                                        <LucidePencil class="h-4 w-4" />
                                    </Button>
                                    <Button variant="ghost" size="sm" onclick={() => deletePlan(plan.id)} class="hover:bg-red-50 hover:text-red-600 transition-colors">
                                        <LucideTrash2 class="h-4 w-4" />
                                    </Button>
                                </td>
                            </tr>
                        {:else}
                            <tr>
                                <td colspan="6" class="py-12 text-center text-gray-400 italic">
                                    No plans found.
                                </td>
                            </tr>
                        {/each}
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Main Create/Edit Modal -->
    {#if showModal}
        <div class="fixed inset-0 bg-gray-900/40 z-50 flex items-center justify-center p-4 backdrop-blur-sm">
            <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden animate-in fade-in zoom-in duration-200 border border-white/20">
                <div class="px-8 py-6 border-b flex justify-between items-center bg-gray-50/50">
                    <h2 class="text-2xl font-black text-gray-900 tracking-tight">{editingPlan ? 'Edit Plan' : 'Add New Plan'}</h2>
                    <button class="p-2 hover:bg-gray-200 rounded-full transition-colors focus:outline-none" onclick={closeModal}>
                        <LucideX class="h-5 w-5 text-gray-400" />
                    </button>
                </div>
                
                <form onsubmit={(e) => { e.preventDefault(); handleSubmit(); }}>
                    <div class="p-8 space-y-6 max-h-[70vh] overflow-y-auto">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-4">
                                <Label for="solution" class="text-xs font-black uppercase text-gray-400 tracking-widest">Category</Label>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 mt-1">
                                    {#each solutions as solution}
                                        <label 
                                            class="flex items-center gap-3 p-3 rounded-xl border-2 transition-all cursor-pointer group
                                            {form.solution_id == solution.id ? 'border-indigo-600 bg-indigo-50/50 shadow-sm' : 'border-gray-100 bg-white hover:border-gray-200'}"
                                        >
                                            <div class="relative flex items-center justify-center h-5 w-5 rounded-full border-2 transition-all
                                                {form.solution_id == solution.id ? 'border-indigo-600' : 'border-gray-300 group-hover:border-gray-400'}">
                                                <input 
                                                    type="radio" 
                                                    name="solution" 
                                                    value={solution.id} 
                                                    bind:group={form.solution_id} 
                                                    class="absolute inset-0 opacity-0 cursor-pointer"
                                                    required
                                                />
                                                {#if form.solution_id == solution.id}
                                                    <div class="h-2.5 w-2.5 rounded-full bg-indigo-600 animate-in zoom-in duration-200"></div>
                                                {/if}
                                            </div>
                                            <span class="text-sm font-bold {form.solution_id == solution.id ? 'text-indigo-900' : 'text-gray-600'}">{solution.name}</span>
                                        </label>
                                    {/each}
                                </div>
                            </div>
                            
                            <div class="space-y-2">
                                <Label for="template" class="text-xs font-black uppercase text-gray-400 tracking-widest">Form Template</Label>
                                <select 
                                    id="template" 
                                    bind:value={form.form_template_id} 
                                    class="w-full bg-gray-50 border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 outline-none transition-all"
                                    required
                                >
                                    <option value="" disabled>Select Template</option>
                                    {#each formTemplates as template}
                                        <option value={template.id}>{template.name}</option>
                                    {/each}
                                </select>
                            </div>
                        </div>

                        <div class="space-y-2">
                            <Label for="name" class="text-xs font-black uppercase text-gray-400 tracking-widest">Plan Name</Label>
                            <Input 
                                id="name" 
                                bind:value={form.name} 
                                placeholder="e.g. Care Supreme" 
                                required 
                                class="rounded-xl bg-gray-50 border-gray-200 px-4 py-3 h-12 transition-all outline-none"
                            />
                        </div>

                        <div class="space-y-2">
                            <Label for="key_points" class="text-xs font-black uppercase text-gray-400 tracking-widest">Key points (Benefits)</Label>
                            <textarea 
                                id="key_points" 
                                bind:value={form.key_points} 
                                placeholder="Write key benefits separated by new lines..." 
                                class="w-full rounded-xl border-gray-200 bg-gray-50 h-32 focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition-all outline-none p-4 text-sm"
                            ></textarea>
                            <p class="text-[10px] text-gray-400 font-medium">Add each point on a new line.</p>
                        </div>
                    </div>
                    
                    <div class="px-8 py-6 bg-gray-50/50 border-t flex justify-end gap-3">
                        <Button variant="ghost" onclick={closeModal} type="button" class="font-bold text-gray-500 hover:text-gray-900 border-none">Cancel</Button>
                        <Button type="submit" disabled={form.processing} class="px-10 bg-indigo-600 text-white rounded-xl font-bold shadow-lg shadow-indigo-600/20">
                            {editingPlan ? 'Save Changes' : 'Create Plan'}
                        </Button>
                    </div>
                </form>
            </div>
        </div>
    {/if}

    <!-- Bulk Template Modal -->
    {#if bulkOperation === 'template'}
        <div class="fixed inset-0 bg-gray-900/40 z-50 flex items-center justify-center p-4 backdrop-blur-sm">
            <div class="bg-white rounded-3xl shadow-2xl w-full max-w-lg overflow-hidden animate-in fade-in zoom-in duration-200 border border-white/20">
                <div class="px-8 py-6 border-b flex justify-between items-center bg-gray-50/50">
                    <h2 class="text-2xl font-black text-gray-900 tracking-tight">Bulk Change Template</h2>
                    <button class="p-2 hover:bg-gray-200 rounded-full transition-colors focus:outline-none" onclick={closeBulkModal}>
                        <LucideX class="h-5 w-5 text-gray-400" />
                    </button>
                </div>
                
                <form onsubmit={(e) => { e.preventDefault(); submitBulkTemplate(); }}>
                    <div class="p-8 space-y-4">
                        <p class="text-sm text-gray-500">Updating template for <span class="font-black text-indigo-600">{selectedIds.length}</span> plans.</p>
                        <div class="space-y-2">
                            <Label for="bulk-template" class="text-xs font-black uppercase text-gray-400 tracking-widest">New Form Template</Label>
                            <select 
                                id="bulk-template" 
                                bind:value={bulkForm.form_template_id} 
                                class="w-full bg-gray-50 border-gray-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 outline-none transition-all"
                                required
                            >
                                <option value="" disabled>Select Template</option>
                                {#each formTemplates as template}
                                    <option value={template.id}>{template.name}</option>
                                {/each}
                            </select>
                        </div>
                    </div>
                    <div class="px-8 py-6 bg-gray-50/50 border-t flex justify-end gap-3">
                        <Button variant="ghost" onclick={closeBulkModal} type="button" class="font-bold text-gray-500 hover:text-gray-900 border-none">Cancel</Button>
                        <Button type="submit" disabled={bulkForm.processing} class="px-10 bg-indigo-600 text-white rounded-xl font-bold">
                            Apply to {selectedIds.length} Plans
                        </Button>
                    </div>
                </form>
            </div>
        </div>
    {/if}

    <!-- Bulk Extra Fields Modal -->
    {#if bulkOperation === 'extra_fields'}
        <div class="fixed inset-0 bg-gray-900/40 z-50 flex items-center justify-center p-4 backdrop-blur-sm">
            <div class="bg-white rounded-3xl shadow-2xl w-full max-w-2xl overflow-hidden animate-in fade-in zoom-in duration-200 border border-white/20">
                <div class="px-8 py-6 border-b flex justify-between items-center bg-gray-50/50">
                    <h2 class="text-2xl font-black text-gray-900 tracking-tight">Bulk Add Extra Fields</h2>
                    <button class="p-2 hover:bg-gray-200 rounded-full transition-colors focus:outline-none" onclick={closeBulkModal}>
                        <LucideX class="h-5 w-5 text-gray-400" />
                    </button>
                </div>
                
                <form onsubmit={(e) => { e.preventDefault(); submitBulkExtraFields(); }}>
                    <div class="p-8 space-y-6 max-h-[60vh] overflow-y-auto">
                        <p class="text-sm text-gray-500 mb-4">Adding these fields to <span class="font-black text-indigo-600">{selectedIds.length}</span> plans.</p>
                        
                        {#each bulkForm.fields as field, index}
                            <div class="p-5 bg-gray-50 rounded-2xl border border-gray-100 space-y-4 relative group">
                                <button 
                                    type="button"
                                    class="absolute top-4 right-4 text-gray-400 hover:text-red-500 opacity-0 group-hover:opacity-100 transition-all"
                                    onclick={() => removeField(index)}
                                >
                                    <LucideX class="h-4 w-4" />
                                </button>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div class="space-y-2">
                                        <Label class="text-[10px] font-black uppercase text-gray-400 tracking-widest">Label</Label>
                                        <Input bind:value={field.label} placeholder="Field Label" required class="bg-white border-gray-200 rounded-lg" />
                                    </div>
                                    <div class="space-y-2">
                                        <Label class="text-[10px] font-black uppercase text-gray-400 tracking-widest">Internal Name</Label>
                                        <Input bind:value={field.name} placeholder="field_name" required class="bg-white border-gray-200 rounded-lg" />
                                    </div>
                                </div>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div class="space-y-2">
                                        <Label class="text-[10px] font-black uppercase text-gray-400 tracking-widest">Type</Label>
                                        <select bind:value={field.type} class="w-full bg-white border border-gray-200 rounded-lg px-3 py-2 text-sm outline-none">
                                            <option value="text">Short Text</option>
                                            <option value="textarea">Long Text</option>
                                            <option value="number">Number</option>
                                            <option value="select">Dropdown</option>
                                            <option value="radio">Radio Group</option>
                                            <option value="checkbox">Checkbox</option>
                                            <option value="date">Date</option>
                                        </select>
                                    </div>
                                    <div class="flex items-center gap-2 pt-8">
                                        <input type="checkbox" id="req-{index}" bind:checked={field.is_required} class="rounded border-gray-300 text-indigo-600" />
                                        <Label for="req-{index}" class="text-xs font-bold text-gray-600">Required Field</Label>
                                    </div>
                                </div>

                                {#if field.type === 'select' || field.type === 'radio'}
                                    <div class="space-y-2 animate-in fade-in slide-in-from-top-2 duration-200">
                                        <Label class="text-[10px] font-black uppercase text-gray-400 tracking-widest flex items-center justify-between">
                                            Options <span class="text-gray-400 normal-case font-normal">(Comma separated)</span>
                                        </Label>
                                        <textarea 
                                            oninput={(e) => field.options = (e.currentTarget as HTMLTextAreaElement).value.split(',').map(s => s.trim()).filter(s => s !== '')}
                                            value={field.options?.join(', ')}
                                            placeholder="Option 1, Option 2, Option 3" 
                                            class="w-full bg-white border border-gray-200 rounded-xl p-3 text-sm outline-none focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-600 transition-all h-20"
                                        ></textarea>
                                    </div>
                                {/if}
                            </div>
                        {/each}

                        <button 
                            type="button" 
                            onclick={addField}
                            class="w-full py-4 border-2 border-dashed border-gray-200 rounded-2xl text-gray-400 hover:text-indigo-600 hover:border-indigo-600 hover:bg-indigo-50/30 transition-all font-bold flex items-center justify-center gap-2"
                        >
                            <LucidePlusCircle class="h-5 w-5" /> Add Another Field
                        </button>
                    </div>

                    <div class="px-8 py-6 bg-gray-50/50 border-t flex justify-end gap-3">
                        <Button variant="ghost" onclick={closeBulkModal} type="button" class="font-bold text-gray-500 hover:text-gray-900 border-none">Cancel</Button>
                        <Button type="submit" disabled={bulkForm.processing} class="px-10 bg-indigo-600 text-white rounded-xl font-bold">
                            Add to {selectedIds.length} Plans
                        </Button>
                    </div>
                </form>
            </div>
        </div>
    {/if}
    <!-- Bulk Edit Extra Fields Modal -->
    {#if bulkOperation === 'edit_extra_fields'}
        <div class="fixed inset-0 bg-gray-900/40 z-50 flex items-center justify-center p-4 backdrop-blur-sm">
            <div class="bg-white rounded-3xl shadow-2xl w-full max-w-2xl overflow-hidden animate-in fade-in zoom-in duration-200 border border-white/20">
                <div class="px-8 py-6 border-b flex justify-between items-center bg-gray-50/50">
                    <h2 class="text-2xl font-black text-gray-900 tracking-tight">Bulk Edit Common Fields</h2>
                    <button class="p-2 hover:bg-gray-200 rounded-full transition-colors focus:outline-none" onclick={closeBulkModal}>
                        <LucideX class="h-5 w-5 text-gray-400" />
                    </button>
                </div>
                
                <div class="p-8 space-y-6 max-h-[70vh] overflow-y-auto">
                    <p class="text-sm text-gray-500">Editing shared fields for <span class="font-black text-indigo-600">{selectedIds.length}</span> plans.</p>
                    
                    {#if editingCommonField}
                        <div class="p-6 bg-indigo-50/50 rounded-2xl border border-indigo-100 space-y-6 animate-in slide-in-from-right-4 duration-300">
                            <div class="flex items-center justify-between mb-2">
                                <h3 class="font-black text-indigo-900">Editing: {editingCommonField.original_name}</h3>
                                <button onclick={() => editingCommonField = null} class="text-xs font-bold text-indigo-600 hover:underline">Back to list</button>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="space-y-2">
                                    <Label class="text-[10px] font-black uppercase text-gray-400 tracking-widest">Label</Label>
                                    <Input bind:value={editingCommonField.label} class="bg-white" />
                                </div>
                                <div class="space-y-2">
                                    <Label class="text-[10px] font-black uppercase text-gray-400 tracking-widest">Type</Label>
                                    <select bind:value={editingCommonField.type} class="w-full bg-white border border-gray-200 rounded-lg px-3 py-2 text-sm outline-none">
                                        <option value="text">Short Text</option>
                                        <option value="textarea">Long Text</option>
                                        <option value="number">Number</option>
                                        <option value="select">Dropdown</option>
                                        <option value="radio">Radio Group</option>
                                        <option value="checkbox">Checkbox</option>
                                        <option value="date">Date</option>
                                    </select>
                                </div>
                            </div>

                            {#if editingCommonField.type === 'select' || editingCommonField.type === 'radio'}
                                <div class="space-y-2">
                                    <Label class="text-[10px] font-black uppercase text-gray-400 tracking-widest">Options (Comma separated)</Label>
                                    <textarea bind:value={editingCommonField.options_text} class="w-full bg-white border border-gray-200 rounded-xl p-3 text-sm h-20 outline-none"></textarea>
                                </div>
                            {/if}

                            <div class="flex items-center gap-2">
                                <input type="checkbox" id="edit-req" bind:checked={editingCommonField.is_required} class="rounded border-gray-300 text-indigo-600" />
                                <Label for="edit-req" class="text-xs font-bold text-gray-600">Required Field</Label>
                            </div>

                            <div class="pt-4 flex gap-3">
                                <Button onclick={handleBulkUpdateCommonField} class="flex-1 bg-indigo-600 text-white rounded-xl font-bold py-3 h-auto">Update for All plans</Button>
                                <Button variant="ghost" onclick={() => editingCommonField = null} class="text-gray-500 font-bold px-6">Cancel</Button>
                            </div>
                        </div>
                    {:else}
                        <div class="grid grid-cols-1 gap-3">
                            {#each commonFields as field}
                                <div class="p-4 bg-gray-50 border border-gray-100 rounded-2xl flex items-center justify-between group hover:border-indigo-200 hover:bg-white transition-all">
                                    <div class="flex-1">
                                        <p class="font-bold text-gray-900">{field.label}</p>
                                        <p class="text-xs text-gray-400 font-medium tracking-wider uppercase">{field.name} • {field.type}</p>
                                    </div>
                                    <div class="flex items-center gap-2 opacity-0 group-hover:opacity-100 transition-all">
                                        <Button variant="ghost" size="sm" onclick={() => handleEditCommonField(field)} class="text-indigo-600 font-black text-[11px] uppercase tracking-widest h-8 px-4 rounded-lg bg-indigo-50">
                                            Edit shared
                                        </Button>
                                        <Button variant="ghost" size="sm" onclick={() => handleBulkRemoveCommonField(field.name)} class="text-red-500 hover:bg-red-50 font-black h-8 w-8 p-0 rounded-lg">
                                            <LucideTrash class="h-4 w-4" />
                                        </Button>
                                    </div>
                                </div>
                            {:else}
                                <div class="py-12 text-center text-gray-400 italic">
                                    No common fields found across all selected plans.
                                </div>
                            {/each}
                        </div>
                    {/if}
                </div>
            </div>
        </div>
    {/if}
</AppLayout>
