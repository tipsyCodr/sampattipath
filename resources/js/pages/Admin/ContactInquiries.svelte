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
    import { Badge } from '@/components/ui/badge';
    import { Button } from '@/components/ui/button';
    import MessageSquare from 'lucide-svelte/icons/message-square';
    import Mail from 'lucide-svelte/icons/mail';
    import Phone from 'lucide-svelte/icons/phone';
    import Calendar from 'lucide-svelte/icons/calendar';
    import CheckCircle from 'lucide-svelte/icons/check-circle';
    import { dashboard } from '@/routes';
    import { contact_inquiries } from '@/routes/admin';

    let { inquiries } = $props();

    let selectedInquiry: any = $state(null);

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
            title: 'Contact Inquiries',
            href: contact_inquiries(),
        },
    ];
</script>

<AppHead title="Messages - Admin Panel" />

<AppLayout {breadcrumbs}>
    <div class="py-12 bg-neutral-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-end mb-8">
                <div>
                    <h1
                        class="text-4xl font-black text-neutral-900 tracking-tight"
                    >
                        Contact Messages
                    </h1>
                    <p class="text-neutral-500 mt-2">
                        Manage and review all general inquiries from the contact
                        page.
                    </p>
                </div>
                <Badge
                    variant="outline"
                    class="px-4 py-1 text-xs font-bold uppercase tracking-widest bg-white"
                >
                    Total: {inquiries.total}
                </Badge>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
                <!-- List Section -->
                <div class="lg:col-span-8 space-y-4">
                    {#each inquiries.data as item}
                        <button
                            class={`w-full text-left transition-all transform hover:scale-[1.01] active:scale-[0.99] ${selectedInquiry?.id === item.id ? 'ring-2 ring-brand shadow-xl' : ''}`}
                            onclick={() => (selectedInquiry = item)}
                        >
                            <Card
                                class={`border-none shadow-sm hover:shadow-md transition-shadow rounded-2xl overflow-hidden ${item.status === 'unread' ? 'bg-white border-l-4 border-l-brand' : 'bg-neutral-50'}`}
                            >
                                <CardContent class="p-6">
                                    <div
                                        class="flex items-start justify-between"
                                    >
                                        <div class="flex items-start gap-4">
                                            <div
                                                class={`size-12 rounded-xl flex items-center justify-center shrink-0 ${item.status === 'unread' ? 'bg-brand/10 text-brand' : 'bg-neutral-200 text-neutral-500'}`}
                                            >
                                                <MessageSquare size={24} />
                                            </div>
                                            <div>
                                                <h3
                                                    class={`text-lg text-neutral-900 ${item.status === 'unread' ? 'font-black' : 'font-semibold'}`}
                                                >
                                                    {item.name}
                                                </h3>
                                                <!-- <p
                                                    class="text-sm text-neutral-600 font-medium mt-1 truncate max-w-sm"
                                                >
                                                    {item.subject ||
                                                        'No Subject'}
                                                </p> -->
                                                <div
                                                    class="flex items-center gap-3 mt-2"
                                                >
                                                    <span
                                                        class="text-xs font-bold text-neutral-400 flex items-center gap-1"
                                                    >
                                                        <Calendar size={12} />
                                                        {formatDate(
                                                            item.created_at,
                                                        )}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <Badge
                                            class={`${item.status === 'unread' ? 'bg-brand/10 text-brand border-brand/20' : 'bg-neutral-200 text-neutral-600 border-neutral-300'} uppercase text-[10px] font-black tracking-widest px-3`}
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
                                No messages found yet.
                            </p>
                        </div>
                    {/each}

                    <!-- Pagination -->
                    {#if inquiries.links.length > 3}
                        <div class="flex justify-center gap-2 mt-8">
                            {#each inquiries.links as link}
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
                        {#if selectedInquiry}
                            <Card
                                class="border-none shadow-2xl rounded-[2.5rem] bg-white overflow-hidden"
                            >
                                <CardHeader class="pb-2">
                                    <div
                                        class="flex justify-between items-start"
                                    >
                                        <Badge
                                            class="bg-neutral-900 text-white uppercase text-[10px] tracking-widest mb-4"
                                            >Message View</Badge
                                        >
                                        <Button
                                            variant="ghost"
                                            size="icon"
                                            class="rounded-full"
                                            onclick={() =>
                                                (selectedInquiry = null)}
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
                                        class="text-2xl font-black text-neutral-900 leading-tight"
                                        >{selectedInquiry.subject ||
                                            'No Subject provided'}</CardTitle
                                    >
                                    <div
                                        class="mt-4 p-4 bg-neutral-50 rounded-2xl flex items-center justify-between"
                                    >
                                        <div>
                                            <p
                                                class="font-bold text-neutral-900 mb-1"
                                            >
                                                {selectedInquiry.name}
                                            </p>
                                            <div class="flex flex-col gap-1">
                                                <a
                                                    href={`tel:${selectedInquiry.phone}`}
                                                    class="text-brand text-sm font-semibold flex items-center gap-1.5 hover:underline"
                                                >
                                                    <Phone size={12} />
                                                    {selectedInquiry.phone}
                                                </a>
                                                {#if selectedInquiry.email}
                                                    <a
                                                        href={`mailto:${selectedInquiry.email}`}
                                                        class="text-neutral-500 text-sm font-medium flex items-center gap-1.5 hover:text-brand transition-colors"
                                                    >
                                                        <Mail size={12} />
                                                        {selectedInquiry.email}
                                                    </a>
                                                {/if}
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <p
                                                class="text-[10px] font-black uppercase text-neutral-400 tracking-wider"
                                            >
                                                Received
                                            </p>
                                            <p
                                                class="text-xs font-bold text-neutral-600"
                                            >
                                                {formatDate(
                                                    selectedInquiry.created_at,
                                                )}
                                            </p>
                                        </div>
                                    </div>
                                </CardHeader>
                                <CardContent class="p-8 pt-4 space-y-6">
                                    <div class="space-y-3">
                                        <h4
                                            class="text-[10px] font-black uppercase tracking-widest text-neutral-400 border-b pb-2"
                                        >
                                            Full Message
                                        </h4>
                                        <div class="bg-brand/5 p-5 rounded-2xl">
                                            <p
                                                class="text-neutral-700 leading-relaxed whitespace-pre-wrap"
                                            >
                                                {selectedInquiry.message}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="pt-4 flex flex-col gap-3">
                                        <Button
                                            class="w-full h-14 rounded-2xl bg-brand text-white font-black uppercase tracking-widest hover:bg-brand/90 transition-colors shadow-lg shadow-brand/20"
                                        >
                                            <CheckCircle
                                                class="mr-2"
                                                size={18}
                                            /> Mark as Read
                                        </Button>
                                        {#if selectedInquiry.email}
                                            <Button
                                                variant="outline"
                                                class="w-full h-12 rounded-2xl font-bold border-2"
                                                onclick={() =>
                                                    (window.location.href = `mailto:${selectedInquiry.email}`)}
                                            >
                                                Reply via Email
                                            </Button>
                                        {:else}
                                            <Button
                                                variant="outline"
                                                class="w-full h-12 rounded-2xl font-bold border-2"
                                                onclick={() =>
                                                    (window.location.href = `tel:${selectedInquiry.phone}`)}
                                            >
                                                Call Contact
                                            </Button>
                                        {/if}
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
                                    No Message Selected
                                </h3>
                                <p class="text-neutral-400 text-sm">
                                    Select a message from the list on the left
                                    to read the full inquiry.
                                </p>
                            </div>
                        {/if}
                    </div>
                </div>
            </div>
        </div>
    </div>
</AppLayout>
