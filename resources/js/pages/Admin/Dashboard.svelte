<script lang="ts">
    import AppHead from '@/components/AppHead.svelte';
    import PlaceholderPattern from '@/components/PlaceholderPattern.svelte';
    import AppLayout from '@/layouts/AppLayout.svelte';
    import type { BreadcrumbItem } from '@/types';
    import { dashboard } from '@/routes';
    import { contact_inquiries } from '@/routes/admin';

    const breadcrumbs: BreadcrumbItem[] = [
        {
            title: 'Dashboard',
            href: dashboard(),
        },
    ];
</script>

<AppHead title="Dashboard" />

<AppLayout {breadcrumbs}>
    <div
        class="flex h-full flex-1 flex-col gap-4 overflow-x-auto rounded-xl p-4"
    >
        <div class="grid auto-rows-min gap-4 md:grid-cols-3">
            <a href="/admin/quote-requests" class="block group">
                <div
                    class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border bg-white p-6 transition-all hover:shadow-lg hover:border-blue-care/50"
                >
                    <div
                        class="size-12 rounded-xl bg-blue-care/10 text-blue-care flex items-center justify-center mb-4 group-hover:scale-110 transition-transform"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="24"
                            height="24"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="lucide lucide-clipboard-list"
                            ><rect
                                width="8"
                                height="4"
                                x="8"
                                y="2"
                                rx="1"
                                ry="1"
                            /><path
                                d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"
                            /><path d="M12 11h4" /><path d="M12 16h4" /><path
                                d="M8 11h.01"
                            /><path d="M8 16h.01" /></svg
                        >
                    </div>
                    <h3 class="font-black text-neutral-900 text-xl">
                        Quote Requests
                    </h3>
                    <p class="text-neutral-500 text-sm mt-1">
                        Manage and review quote requests.
                    </p>
                </div>
            </a>
            <a href="/admin/contact-inquiries" class="block group">
                <div
                    class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border bg-white p-6 transition-all hover:shadow-lg hover:border-brand/50"
                >
                    <div
                        class="size-12 rounded-xl bg-brand/10 text-brand flex items-center justify-center mb-4 group-hover:scale-110 transition-transform"
                    >
                        <svg
                            xmlns="http://www.w3.org/2000/svg"
                            width="24"
                            height="24"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            class="lucide lucide-mail"
                            ><rect
                                width="20"
                                height="16"
                                x="2"
                                y="4"
                                rx="2"
                            /><path
                                d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"
                            /></svg
                        >
                    </div>
                    <h3 class="font-black text-neutral-900 text-xl">
                        Contact Messages
                    </h3>
                    <p class="text-neutral-500 text-sm mt-1">
                        Review general inquiries and messages.
                    </p>
                </div>
            </a>
            <div
                class="relative aspect-video overflow-hidden rounded-xl border border-sidebar-border/70 dark:border-sidebar-border"
            >
                <PlaceholderPattern />
            </div>
        </div>
        <div
            class="relative min-h-[400px] flex-1 rounded-xl border border-sidebar-border/70 md:min-h-min dark:border-sidebar-border bg-white flex items-center justify-center"
        >
            <div class="text-center">
                <p class="text-neutral-400 font-medium">
                    Welcome to the Sampatti Path Admin Panel
                </p>
            </div>
        </div>
    </div>
</AppLayout>
