<script lang="ts">
    import AppLayout from '@/layouts/AppLayout.svelte';
    import type { BreadcrumbItem } from '@/types';
    import AppHead from '@/components/AppHead.svelte';
    import {
        Card,
        CardContent,
        CardHeader,
        CardTitle,
        CardDescription,
    } from '@/components/ui/card';
    import Badge from '@/components/ui/badge/Badge.svelte';
    import { Button } from '@/components/ui/button';
    import Shield from 'lucide-svelte/icons/shield';
    import Coins from 'lucide-svelte/icons/coins';
    import HeartPulse from 'lucide-svelte/icons/heart-pulse';
    import Eye from 'lucide-svelte/icons/eye';
    import Phone from 'lucide-svelte/icons/phone';
    import Mail from 'lucide-svelte/icons/mail';
    import Calendar from 'lucide-svelte/icons/calendar';
    import { dashboard } from '@/routes';
    import { consultations as consultations_route } from '@/routes/admin';

    let { consultations } = $props();

    let selectedConsultation = $state(null);

    function formatDate(dateString: string) {
        return new Date(dateString).toLocaleDateString('en-IN', {
            day: 'numeric',
            month: 'short',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
        });
    }

    const breadcrumbs: BreadcrumbItem[] = [
        {
            title: 'Dashboard',
            href: dashboard(),
        },
        {
            title: 'Consultations',
            href: consultations_route(),
        },
    ];
</script>

<AppHead title="Consultations - Admin Panel" />

<AppLayout {breadcrumbs}>
    <div class="py-12 bg-neutral-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-end mb-8">
                <div>
                    <h1
                        class="text-4xl font-black text-neutral-900 tracking-tight"
                    >
                        Insurance Inquiries
                    </h1>
                    <p class="text-neutral-500 mt-2">
                        Manage and review all consultation requests from the
                        website.
                    </p>
                </div>
                <Badge
                    variant="outline"
                    class="px-4 py-1 text-xs font-bold uppercase tracking-widest bg-white"
                >
                    Total: {consultations.total}
                </Badge>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <!-- List Section -->
                <div class="lg:col-span-8 space-y-4">
                    {#each consultations.data as item}
                        <button
                            class={`w-full text-left transition-all transform hover:scale-[1.01] active:scale-[0.99] ${selectedConsultation?.id === item.id ? 'ring-2 ring-blue-care shadow-xl' : ''}`}
                            onclick={() => (selectedConsultation = item)}
                        >
                            <Card
                                class="border-none shadow-sm hover:shadow-md transition-shadow rounded-2xl overflow-hidden bg-white"
                            >
                                <CardContent class="p-6">
                                    <div
                                        class="flex items-center justify-between"
                                    >
                                        <div class="flex items-center gap-4">
                                            <div
                                                class={`size-12 rounded-xl flex items-center justify-center ${item.plan_type === 'term' ? 'bg-blue-care/10 text-blue-care' : item.plan_type === 'health' ? 'bg-red-500/10 text-red-500' : 'bg-brand/10 text-brand'}`}
                                            >
                                                {#if item.plan_type === 'term'}
                                                    <Shield size={24} />
                                                {:else if item.plan_type === 'health'}
                                                    <HeartPulse size={24} />
                                                {:else}
                                                    <Coins size={24} />
                                                {/if}
                                            </div>
                                            <div>
                                                <h3
                                                    class="font-bold text-lg text-neutral-900"
                                                >
                                                    {item.name}
                                                </h3>
                                                <div
                                                    class="flex items-center gap-3 mt-1"
                                                >
                                                    <span
                                                        class="text-xs font-black uppercase text-neutral-400 tracking-wider inline-flex items-center gap-1"
                                                    >
                                                        <Phone size={10} />
                                                        {item.mobile}
                                                    </span>
                                                    <span
                                                        class="text-neutral-200"
                                                        >|</span
                                                    >
                                                    <span
                                                        class="text-xs font-bold text-neutral-400 flex items-center gap-1"
                                                    >
                                                        <Calendar size={10} />
                                                        {formatDate(
                                                            item.created_at,
                                                        )}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <Badge
                                            class={`${item.status === 'pending' ? 'bg-amber-500/10 text-amber-600 border-amber-200' : 'bg-blue-care/10 text-blue-care border-blue-care/20'} uppercase text-[10px] font-black tracking-widest px-3`}
                                        >
                                            {item.status}
                                        </Badge>
                                    </div>
                                </CardContent>
                            </Card>
                        </button>
                    {:else}
                        <div
                            class="text-center py-20 bg-white rounded-3xl border-2 border-dashed border-neutral-100"
                        >
                            <p class="text-neutral-400 font-medium">
                                No inquiries found yet.
                            </p>
                        </div>
                    {/each}

                    <!-- Pagination -->
                    {#if consultations.links.length > 3}
                        <div class="flex justify-center gap-2 mt-8">
                            {#each consultations.links as link}
                                <Button
                                    variant={link.active
                                        ? 'default'
                                        : 'outline'}
                                    class={`h-10 px-4 rounded-lg font-bold ${link.active ? 'bg-neutral-900 text-white' : ''}`}
                                    disabled={!link.url}
                                    onclick={() =>
                                        (window.location.href = link.url)}
                                >
                                    {@html link.label}
                                </Button>
                            {/each}
                        </div>
                    {/if}
                </div>

                <!-- Detail Section -->
                <div class="lg:col-span-4">
                    <div class="sticky top-8">
                        {#if selectedConsultation}
                            <Card
                                class="border-none shadow-2xl rounded-[2.5rem] bg-white overflow-hidden"
                            >
                                <CardHeader class="pb-2">
                                    <div
                                        class="flex justify-between items-start"
                                    >
                                        <Badge
                                            class="bg-neutral-900 text-white uppercase text-[10px] tracking-widest mb-4"
                                            >Details View</Badge
                                        >
                                        <Button
                                            variant="ghost"
                                            size="icon"
                                            class="rounded-full"
                                            onclick={() =>
                                                (selectedConsultation = null)}
                                        >
                                            <span class="sr-only">Close</span>
                                            <svg
                                                xmlns="http://www.w3.org/2000/svg"
                                                width="20"
                                                height="20"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="2"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                class="lucide lucide-x"
                                                ><path d="M18 6 6 18" /><path
                                                    d="m6 6 12 12"
                                                /></svg
                                            >
                                        </Button>
                                    </div>
                                    <CardTitle
                                        class="text-3xl font-black text-neutral-900"
                                        >{selectedConsultation.name}</CardTitle
                                    >
                                    <CardDescription
                                        class="text-blue-care font-bold flex items-center gap-2"
                                    >
                                        <Mail size={14} />
                                        {selectedConsultation.email ||
                                            'No email provided'}
                                    </CardDescription>
                                </CardHeader>
                                <CardContent class="p-8 pt-4 space-y-8">
                                    <div class="grid grid-cols-2 gap-4">
                                        <div
                                            class="p-4 bg-neutral-50 rounded-2xl"
                                        >
                                            <p
                                                class="text-[10px] font-black uppercase text-neutral-400 tracking-tighter mb-1"
                                            >
                                                Plan Type
                                            </p>
                                            <p
                                                class="font-bold text-neutral-900 capitalize"
                                            >
                                                {selectedConsultation.plan_type}
                                            </p>
                                        </div>
                                        <div
                                            class="p-4 bg-neutral-50 rounded-2xl"
                                        >
                                            <p
                                                class="text-[10px] font-black uppercase text-neutral-400 tracking-tighter mb-1"
                                            >
                                                Status
                                            </p>
                                            <p
                                                class="font-bold text-amber-600 uppercase text-xs"
                                            >
                                                {selectedConsultation.status}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="space-y-4">
                                        <h4
                                            class="text-xs font-black uppercase tracking-widest text-neutral-400 border-b pb-2"
                                        >
                                            Full Data Analysis
                                        </h4>
                                        <div
                                            class="space-y-3 max-h-[400px] overflow-y-auto pr-2 custom-scrollbar"
                                        >
                                            {#each Object.entries(selectedConsultation.data) as [key, value]}
                                                {#if typeof value === 'object' && value !== null}
                                                    <div
                                                        class="p-4 bg-blue-care/5 rounded-2xl"
                                                    >
                                                        <p
                                                            class="text-[10px] font-black uppercase text-blue-care/60 mb-2 truncate"
                                                        >
                                                            {key}
                                                        </p>
                                                        <div class="space-y-1">
                                                            {#each Object.entries(value) as [subKey, subValue]}
                                                                <div
                                                                    class="flex justify-between items-center text-sm"
                                                                >
                                                                    <span
                                                                        class="text-neutral-500 capitalize"
                                                                        >{subKey}:</span
                                                                    >
                                                                    <span
                                                                        class="font-bold text-neutral-800"
                                                                        >{subValue ||
                                                                            '—'}</span
                                                                    >
                                                                </div>
                                                            {/each}
                                                        </div>
                                                    </div>
                                                {:else}
                                                    <div
                                                        class="flex justify-between items-center px-2 py-1 text-sm border-b border-neutral-50"
                                                    >
                                                        <span
                                                            class="text-neutral-500 capitalize"
                                                            >{key}:</span
                                                        >
                                                        <span
                                                            class="font-bold text-neutral-800"
                                                            >{value ||
                                                                '—'}</span
                                                        >
                                                    </div>
                                                {/if}
                                            {/each}
                                        </div>
                                    </div>

                                    <div class="pt-4 flex flex-col gap-3">
                                        <Button
                                            class="w-full h-14 rounded-2xl bg-blue-care text-white font-black uppercase tracking-widest hover:bg-blue-700 transition-colors shadow-lg shadow-blue-care/20"
                                        >
                                            Mark as Contacted
                                        </Button>
                                        <Button
                                            variant="outline"
                                            class="w-full h-12 rounded-2xl font-bold border-2"
                                            onclick={() =>
                                                (window.location.href = `tel:${selectedConsultation.mobile}`)}
                                        >
                                            Call Immediately
                                        </Button>
                                    </div>
                                </CardContent>
                            </Card>
                        {:else}
                            <div
                                class="h-[600px] rounded-[2.5rem] bg-white border-4 border-dashed border-neutral-100 flex flex-col items-center justify-center p-10 text-center"
                            >
                                <div
                                    class="size-20 rounded-full bg-neutral-50 flex items-center justify-center text-neutral-300 mb-6 font-black text-2xl"
                                >
                                    ?
                                </div>
                                <h3
                                    class="font-black text-neutral-900 text-xl mb-2"
                                >
                                    No Inquiry Selected
                                </h3>
                                <p class="text-neutral-400 text-sm">
                                    Select an inquiry from the list on the left
                                    to view detailed member information and plan
                                    preferences.
                                </p>
                            </div>
                        {/if}
                    </div>
                </div>
            </div>
        </div>
    </div>
</AppLayout>

<style>
    .custom-scrollbar::-webkit-scrollbar {
        width: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #e5e5e5;
        border-radius: 10px;
    }
</style>
