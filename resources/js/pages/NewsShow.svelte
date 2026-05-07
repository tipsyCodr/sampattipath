<script lang='ts'>
    import Layout from "@/layouts/GuestLayout.svelte";
    import { page, Link } from "@inertiajs/svelte";
    import { LucideArrowLeft, LucideCalendar } from "lucide-svelte";
    
    let { newsItem } = $derived($page.props as any);

    function formatDate(dateString: string) {
        if (!dateString) return '';
        const date = new Date(dateString);
        return new Intl.DateTimeFormat('en-US', { day: 'numeric', month: 'long', year: 'numeric' }).format(date);
    }
</script>

<Layout>
    <div class="container mx-auto px-4 py-20 max-w-4xl">
        <div class="mb-12 border-b border-gray-100 pb-8 relative">
            <Link href="/news" class="inline-flex items-center gap-2 text-gray-500 hover:text-black transition-colors mb-8 font-semibold bg-gray-50 px-4 py-2 rounded-full hover:bg-gray-100">
                <LucideArrowLeft class="w-4 h-4" /> Back to News
            </Link>
            
            <h1 class="text-4xl md:text-5xl font-black mb-6 leading-tight text-gray-900">{newsItem.title}</h1>
            
            <div class="flex items-center gap-2 text-gray-400 font-medium">
                <LucideCalendar class="w-4 h-4" />
                <span>{formatDate(newsItem.created_at)}</span>
            </div>
            
            <div class="absolute top-0 right-0 -z-10 translate-x-12 translate-y-12">
                <div class="w-32 h-32 bg-blue-600/5 rounded-full blur-3xl"></div>
            </div>
        </div>

        {#if newsItem.image}
            <div class="mb-12 rounded-4xl overflow-hidden shadow-2xl border border-gray-100 relative group">
                <img src={newsItem.image} alt={newsItem.title} class="w-full h-auto max-h-[60vh] object-cover transition-transform duration-700 group-hover:scale-105" />
            </div>
        {/if}

        <div class="prose prose-lg max-w-none prose-headings:font-black prose-a:text-blue-600 prose-img:rounded-3xl prose-img:shadow-xl text-gray-700 leading-relaxed font-medium mt-12">
            {@html newsItem.description}
        </div>
    </div>
</Layout>
