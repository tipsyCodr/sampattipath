<script lang="ts">
    import { Link, page } from '@inertiajs/svelte';
    import AppHead from '@/components/AppHead.svelte';
    import GuestLayout from '@/layouts/GuestLayout.svelte';
    import { Badge } from '@/components/ui/badge';
    import { Trophy, Award, ExternalLink, Calendar, ChevronRight } from 'lucide-svelte';
    import { fade, fly, scale } from 'svelte/transition';

    let { rewards = [] }: { rewards: any[] } = $props();
</script>

<AppHead title="Rewards & Recognition" />

<GuestLayout>
    <main class="bg-white min-h-screen pt-32 pb-24">
        <!-- Hero Header -->
        <section class="container mx-auto px-4 mb-20">
            <div class="max-w-4xl" in:fade={{ duration: 800 }}>
                <Badge variant="secondary" class="mb-6 bg-yellow-400/10 text-yellow-700 border-yellow-400/20 px-4 py-1 uppercase tracking-widest text-[10px] font-bold">
                    Excellence & Trust
                </Badge>
                <h1 class="text-5xl py-6 md:text-7xl font-black text-neutral-900 tracking-tighter mb-8 leading-[0.95]">
                    Recognized for <span class="text-yellow-600">Exceptional Service.</span>
                </h1>
                <p class="text-xl py-6 text-neutral-500 leading-relaxed max-w-2xl font-medium">
                    Our commitment to ethical practice and client-first insurance advisory has earned us numerous awards from TATA AIA and industry bodies.
                </p>
            </div>
        </section>

        <!-- Rewards Grid -->
        <section class="container mx-auto px-4">
            {#if rewards.length > 0}
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                    {#each rewards as reward, i}
                        <div 
                            in:fly={{ y: 30, delay: i * 150, duration: 800 }}
                            class="group relative bg-white rounded-[3rem] border border-neutral-100 shadow-sm hover:shadow-2xl transition-all duration-500 overflow-hidden flex flex-col h-full"
                        >
                            {#if reward.link}
                                <a href={reward.link} target="_blank" class="absolute inset-0 z-10" aria-label="Verify recognition detail"></a>
                            {/if}
                            {#if reward.photo}
                                <a href={reward.photo} target="_blank" class="relative z-20 block aspect-4/3 overflow-hidden">
                                    <img src={reward.photo} alt="Reward" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000" />
                                    <div class="absolute inset-0 bg-linear-to-t from-black/80 via-black/20 to-transparent opacity-60 group-hover:opacity-80 transition-opacity"></div>
                                    <div class="absolute bottom-6 left-6 flex items-center gap-2">
                                        <div class="bg-yellow-400 text-black px-4 py-1.5 rounded-full text-[10px] font-black uppercase tracking-widest flex items-center gap-2 transform translate-y-14 group-hover:translate-y-0 transition-transform duration-150">
                                            <Trophy size={12} />
                                            Achievement
                                        </div>
                                    </div>
                                </a>
                            {/if}
                            
                            <div class="p-10 flex-1 flex flex-col">
                                <div class="flex items-center justify-between mb-6">
                                    <div class="size-14 rounded-2xl bg-yellow-400/10 flex items-center justify-center text-yellow-600 group-hover:bg-yellow-400 group-hover:text-white transition-all duration-500">
                                        <Award size={28} />
                                    </div>
                                    <div class="text-[10px] font-black uppercase tracking-[0.2em] text-neutral-300">
                                        Certified Legacy
                                    </div>
                                </div>
                                
                                <h3 class="text-2xl font-black text-neutral-900 mb-6 group-hover:text-yellow-600 transition-colors leading-tight">
                                    Recognition Award
                                </h3>
                                
                                <div class="text-neutral-500 text-lg leading-relaxed font-medium mb-8 flex-1">
                                    {@html reward.text.replace(/(https?:\/\/[^\s]+)/g, '<a href="$1" target="_blank" class="text-brand hover:underline inline-flex items-center gap-1">$1</a>')}
                                </div>
                                
                            </div>
                        </div>
                    {/each}
                </div>
            {:else}
                <div class="text-center py-32 bg-neutral-50 rounded-[4rem] border-2 border-dashed border-neutral-100">
                    <Trophy size={64} class="mx-auto text-neutral-200 mb-6" />
                    <h3 class="text-2xl font-black text-neutral-400">Awards pending display.</h3>
                    <p class="text-neutral-400 mt-2">Our excellence records are being updated.</p>
                </div>
            {/if}
        </section>

        <!-- Stats Section -->
        <section class="container mx-auto px-4 pt-18 mt-32">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <div class="text-center p-8 rounded-4xl bg-neutral-50 border border-neutral-100 group hover:bg-neutral-900 transition-colors duration-500">
                    <div class="text-4xl md:text-5xl font-black text-neutral-900 group-hover:text-white mb-2 tracking-tighter transition-colors">10+</div>
                    <div class="text-[10px] font-black uppercase tracking-widest text-neutral-400 group-hover:text-yellow-400 transition-colors">Years of Trust</div>
                </div>
                <div class="text-center p-8 rounded-4xl bg-neutral-50 border border-neutral-100 group hover:bg-neutral-900 transition-colors duration-500">
                    <div class="text-4xl md:text-5xl font-black text-neutral-900 group-hover:text-white mb-2 tracking-tighter transition-colors">500+</div>
                    <div class="text-[10px] font-black uppercase tracking-widest text-neutral-400 group-hover:text-yellow-400 transition-colors">Families Secured</div>
                </div>
                <div class="text-center p-8 rounded-4xl bg-neutral-50 border border-neutral-100 group hover:bg-neutral-900 transition-colors duration-500">
                    <div class="text-4xl md:text-5xl font-black text-neutral-900 group-hover:text-white mb-2 tracking-tighter transition-colors">99%</div>
                    <div class="text-[10px] font-black uppercase tracking-widest text-neutral-400 group-hover:text-yellow-400 transition-colors">Claim Ratio</div>
                </div>
                <div class="text-center p-8 rounded-4xl bg-neutral-50 border border-neutral-100 group hover:bg-neutral-900 transition-colors duration-500">
                    <div class="text-4xl md:text-5xl font-black text-neutral-900 group-hover:text-white mb-2 tracking-tighter transition-colors">25+</div>
                    <div class="text-[10px] font-black uppercase tracking-widest text-neutral-400 group-hover:text-yellow-400 transition-colors">Industry Awards</div>
                </div>
            </div>
        </section>
    </main>
</GuestLayout>