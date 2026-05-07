<script lang="ts">
    import AppHead from '@/components/AppHead.svelte';
    import AppLayout from '@/layouts/AppLayout.svelte';
    import type { BreadcrumbItem } from '@/types';
    import { dashboard } from '@/routes';
    import { Link, page } from '@inertiajs/svelte';
    import {
        LucideContact,
        LucideEye,
        LucidePhoneCall,
        LucideX,
    } from 'lucide-svelte';
    import Button from '@/components/ui/button/Button.svelte';

    const quoteRequests: any = $page.props.quoteRequests;

    const breadcrumbs: BreadcrumbItem[] = [
        {
            title: 'Dashboard',
            href: dashboard(),
        },
        {
            title: 'Quote Request',
            href: '#',
        },
    ];

    let showModal = $state(false);
    let selectedRequest = $state<any>(null);

    function closeModal() {
        showModal = false;
        selectedRequest = null;
    }

    function openModal(request: any) {
        selectedRequest = request;
        showModal = true;
    }

    let parsedExtraData = $derived.by(() => {
        if (!selectedRequest?.extra_data) return {};
        if (typeof selectedRequest.extra_data === 'string') {
            try {
                return JSON.parse(selectedRequest.extra_data);
            } catch (e) {
                console.error('Failed to parse extra_data:', e);
                return {};
            }
        }
        return selectedRequest.extra_data;
    });

    const formatKey = (key: string) => {
        return key.replace(/_/g, ' ').replace(/\b\w/g, (l) => l.toUpperCase());
    };
</script>

<AppHead title="Quote Request" />

<AppLayout {breadcrumbs}>
    <div class="py-8 max-w-6xl mx-auto px-4 sm:px-6">
        <div class="flex flex-col gap-4 py-4">
            <div class="flex flex-col gap-1">
                <h1 class="text-3xl font-bold tracking-tight">Quote Request</h1>
                <p class="text-muted-foreground">
                    Manage your quote requests and track their status.
                </p>
            </div>
        </div>

        <div class="overflow-x-auto border rounded-xl shadow-sm">
            <table class="w-full text-sm text-left">
                <thead
                    class="bg-gray-50 border-b text-gray-700 uppercase font-semibold"
                >
                    <tr>
                        <th class="py-4 px-6">Solution</th>
                        <th class="py-4 px-6">Plan</th>
                        <th class="py-4 px-6">Name</th>
                        <th class="py-4 px-6">Email</th>
                        <th class="py-4 px-6">Mobile</th>
                        <th class="py-4 px-6">Whatsapp</th>
                        <th class="py-4 px-6 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    {#each quoteRequests as quoteRequest}
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="py-4 px-6 text-gray-600"
                                >{quoteRequest.solution.name}</td
                            >
                            <td class="py-4 px-6 text-gray-600"
                                >{quoteRequest.plan.name}</td
                            >
                            <td class="py-4 px-6 font-medium text-gray-900"
                                >{quoteRequest.name}</td
                            >

                            <td class="py-4 px-6 text-gray-600"
                                >{quoteRequest.email}</td
                            >
                            <td class="py-4 px-6 text-gray-600"
                                >{quoteRequest.mobile}</td
                            >
                            <td class="py-4 px-6 text-gray-600"
                                >{quoteRequest.whatsapp}</td
                            >
                            <td class="py-4 px-6 text-center">
                                <div
                                    class="flex gap-4 justify-center items-center"
                                >
                                    <div class="">
                                        <a
                                            href={`https://wa.me/91${quoteRequest.whatsapp}`}
                                            target="_blank"
                                        >
                                            <img
                                                class="min-w-8"
                                                src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg"
                                                alt="whatsapp"
                                            />
                                        </a>
                                    </div>
                                    <div class="">
                                        <a
                                            href={`tel:+91${quoteRequest.mobile}`}
                                            class="p-2 hover:bg-gray-100 rounded-lg transition-all inline-flex items-center justify-center"
                                        >
                                            <LucidePhoneCall
                                                class="h-5 w-5 text-gray-500 hover:text-primary transition-colors"
                                            />
                                        </a>
                                    </div>

                                    <Button
                                        variant="ghost"
                                        size="sm"
                                        onclick={() => openModal(quoteRequest)}
                                    >
                                        <LucideEye
                                            class="h-5 w-5 text-gray-500 hover:text-primary transition-colors"
                                        />
                                    </Button>
                                </div>
                            </td>
                        </tr>
                    {/each}
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal for details -->
    {#if showModal && selectedRequest}
        <div
            class="fixed inset-0 bg-black/60 z-50 flex items-center justify-center p-4 backdrop-blur-sm transition-all focus-within:outline-none"
        >
            <div
                class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden animate-in fade-in zoom-in duration-200 border border-gray-100"
            >
                <div
                    class="px-6 py-5 border-b flex justify-between items-center bg-gray-50/50"
                >
                    <h2 class="text-xl font-bold text-gray-900 tracking-tight">
                        Request Details
                    </h2>
                    <button
                        class="p-2 hover:bg-gray-200 rounded-full transition-colors text-gray-500 focus:outline-none"
                        onclick={closeModal}
                    >
                        <LucideX class="h-5 w-5" />
                    </button>
                </div>

                <div
                    class="p-4 space-y-8 max-h-[75vh] overflow-y-auto custom-scrollbar"
                >
                    <div class="grid grid-cols-2 gap-x-8 gap-y-6">
                        {@render DetailItem({
                            label: 'Full Name',
                            value: selectedRequest.name,
                        })}
                        {@render DetailItem({
                            label: 'Mobile',
                            value: selectedRequest.mobile,
                        })}
                        {@render DetailItem({
                            label: 'Email',
                            value: selectedRequest.email,
                        })}
                        {@render DetailItem({
                            label: 'Whatsapp',
                            value: selectedRequest.whatsapp,
                        })}
                        {@render DetailItem({
                            label: 'Pincode',
                            value: selectedRequest.pincode,
                        })}
                    </div>

                    {#if Object.keys(parsedExtraData).length > 0}
                        <div
                            class="pt-6 border-t border-gray-200 rounded-xl border p-4"
                        >
                            <p
                                class="text-[11px] font-black text-gray-400 uppercase tracking-[0.2em] mb-6"
                            >
                                Additional Information
                            </p>
                            <div class="space-y-4">
                                {#each Object.entries(parsedExtraData) as [key, value]}
                                    <div class="flex flex-col gap-2">
                                        <span
                                            class="text-gray-500 font-bold text-[11px] uppercase tracking-wider"
                                            >{formatKey(key)}</span
                                        >
                                        <div class="bg-white">
                                            {#if Array.isArray(value)}
                                                <div class="space-y-4">
                                                    {#each value as item, i}
                                                        <div
                                                            class="bg-white rounded-lg border border-neutral-400 p-3 flex flex-wrap gap-x-4 gap-y-2"
                                                        >
                                                            <span
                                                                class="bg-neutral-900 text-white text-[10px] font-bold h-5 w-5 flex items-center justify-center rounded-full mr-1"
                                                                >{i + 1}</span
                                                            >
                                                            {#if typeof item === 'object'}
                                                                {#each Object.entries(item) as [subKey, subValue]}
                                                                    <div
                                                                        class="flex flex-col"
                                                                    >
                                                                        <span
                                                                            class="text-[9px] text-gray-400 font-bold uppercase tracking-tight"
                                                                            >{formatKey(
                                                                                subKey,
                                                                            )}</span
                                                                        >
                                                                        <span
                                                                            class="text-xs font-semibold text-gray-700"
                                                                            >{subValue}</span
                                                                        >
                                                                    </div>
                                                                {/each}
                                                            {:else}
                                                                <span
                                                                    class="text-sm font-semibold text-gray-700"
                                                                    >{item}</span
                                                                >
                                                            {/if}
                                                        </div>
                                                    {/each}
                                                </div>
                                            {:else if typeof value === 'object' && value !== null}
                                                <div class="space-y-3">
                                                    {#each Object.entries(value) as [subKey, subValue]}
                                                        <div
                                                            class="flex flex-col pb-2 border-b border-neutral-100 last:border-0 last:pb-0"
                                                        >
                                                            <span
                                                                class="text-[9px] text-gray-400 font-bold uppercase tracking-tight"
                                                                >{formatKey(
                                                                    subKey,
                                                                )}</span
                                                            >
                                                            <span
                                                                class="text-sm font-semibold text-gray-700"
                                                            >
                                                                {typeof subValue ===
                                                                'object'
                                                                    ? JSON.stringify(
                                                                          subValue,
                                                                      )
                                                                    : subValue}
                                                            </span>
                                                        </div>
                                                    {/each}
                                                </div>
                                            {:else}
                                                <span
                                                    class="text-sm font-bold text-neutral-800"
                                                    >{value || 'N/A'}</span
                                                >
                                            {/if}
                                        </div>
                                    </div>
                                {/each}
                            </div>
                        </div>
                    {/if}
                </div>

                <div class="px-6 py-5 bg-gray-50 border-t flex justify-end">
                    <Button
                        variant="outline"
                        class="rounded-xl px-8 font-bold text-xs uppercase tracking-widest shadow-sm"
                        onclick={closeModal}>Close Details</Button
                    >
                </div>
            </div>
        </div>
    {/if}
</AppLayout>

{#snippet DetailItem({ label, value })}
    <div
        class="space-y-1.5 p-3 rounded-xl hover:bg-neutral-50 transition-colors border-transparent border hover:border-neutral-100 group"
    >
        <p
            class="text-[10px] text-gray-400 font-black uppercase tracking-[0.1em] group-hover:text-neutral-500 transition-colors"
        >
            {label}
        </p>
        <p class="text-gray-900 font-bold text-sm tracking-tight">
            {value || 'N/A'}
        </p>
    </div>
{/snippet}

<style>
    .custom-scrollbar::-webkit-scrollbar {
        width: 4px;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
        background: transparent;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #e5e7eb;
        border-radius: 10px;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
        background: #d1d5db;
    }
</style>
