<script lang='ts'>
    import Layout from "@/layouts/GuestLayout.svelte";
    import { Link, page } from "@inertiajs/svelte";
    
    let { news = [] } = $derived($page.props as any);
</script>

<Layout>


    <div class="container mx-auto px-4 py-20">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold mb-4">News & Events</h2>
            <p class="text-gray-600">Latest updates and events from our company</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            {#each news as item}
                <Link href={`/news/${item.slug}`}>
                <div class="rounded-lg overflow-hidden shadow-md">
                    <img src={item.image} alt="News" class="w-full h-64 object-cover" />
                    <div class="p-4">
                        <h3 class="text-xl font-bold mb-2">{item.title}</h3>
                        <p class="text-gray-600 line-clamp-3">{item.description.replace(/<[^>]*>?/gm, '')}</p>
                    </div>
                </div>
                </Link>
            {/each}
        </div>
    </div>
</Layout>