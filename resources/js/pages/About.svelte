<script lang="ts">
    import AppHead from '@/components/AppHead.svelte';
    import GuestLayout from '@/layouts/GuestLayout.svelte';
    import { Badge } from '@/components/ui/badge';
    import { Card, CardContent } from '@/components/ui/card';
    import Users from 'lucide-svelte/icons/users';
    import Award from 'lucide-svelte/icons/award';
    import Target from 'lucide-svelte/icons/target';
    import Trophy from 'lucide-svelte/icons/trophy';
    import ExternalLink from 'lucide-svelte/icons/external-link';
    import ArrowRight from 'lucide-svelte/icons/arrow-right';
    import ChevronLeft from 'lucide-svelte/icons/chevron-left';
    import ChevronRight from 'lucide-svelte/icons/chevron-right';
    import Shield from 'lucide-svelte/icons/shield';
    import Star from 'lucide-svelte/icons/star';
    import Heart from 'lucide-svelte/icons/heart';
    import { onMount } from 'svelte';

    let { rewards = [] } = $props();

    let rewardsScroll = $state<HTMLDivElement>();

    function scroll(el: HTMLElement | undefined, dir: 'left' | 'right') {
        if (!el) return;
        const amount = 400;
        el.scrollBy({
            left: dir === 'left' ? -amount : amount,
            behavior: 'smooth',
        });
    }

    onMount(() => {
        const rewardInterval = setInterval(() => {
            if (rewardsScroll) {
                if (
                    rewardsScroll.scrollLeft + rewardsScroll.clientWidth >=
                    rewardsScroll.scrollWidth - 10
                ) {
                    rewardsScroll.scrollTo({ left: 0, behavior: 'smooth' });
                } else {
                    scroll(rewardsScroll, 'right');
                }
            }
        }, 6000);

        return () => clearInterval(rewardInterval);
    });
</script>

<AppHead title="About">
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin="anonymous"
    />
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700;14..32,800;14..32,900&display=swap"
        rel="stylesheet"
    />
</AppHead>

<GuestLayout>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-amber-50/30 font-['Inter']">
        <!-- Hero Section with Premium Gradient -->
        <div class="relative overflow-hidden">
            <!-- Background decorative elements -->
            <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-gradient-to-br from-[#A67C00]/5 to-transparent rounded-full blur-3xl"></div>
            <div class="absolute bottom-0 left-0 w-[500px] h-[500px] bg-gradient-to-tr from-[#1B4332]/5 to-transparent rounded-full blur-3xl"></div>
            
            <div class="container mx-auto px-4 py-24 md:py-32">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                    <!-- Left Content -->
                    <div class="relative">
                        <div class="inline-flex items-center gap-2 bg-gradient-to-r from-[#A67C00]/10 to-[#A67C00]/5 border border-[#A67C00]/20 rounded-full px-4 py-1.5 mb-8">
                            <Shield class="size-3 text-[#A67C00]" />
                            <span class="text-[10px] font-bold uppercase tracking-wider text-[#A67C00]">Since 2015</span>
                        </div>
                        <h1 class="text-5xl md:text-7xl lg:text-8xl font-black tracking-tight mb-6 bg-gradient-to-r from-neutral-900 via-neutral-800 to-neutral-700 bg-clip-text text-transparent leading-[1.1]">
                            Trusted guidance
                            <span class="bg-gradient-to-r from-[#A67C00] to-[#D4A000] bg-clip-text text-transparent">for generations.</span>
                        </h1>
                        <div class="space-y-6 text-neutral-600 text-lg leading-relaxed max-w-xl">
                            <p class="font-medium">
                                Welcome to <span class="font-bold text-[#A67C00]">Sampatti Path</span>. We are dedicated Insurance Advisors and financial planners with 
                                <span class="font-semibold text-[#1B4332]">Tata AIA</span>, based at Bhilai, Chhattisgarh.
                            </p>
                            <p class="text-neutral-500">
                                With years of experience, we are passionate about securing your financial future through tailored life insurance solutions. 
                                Our approach focuses on understanding your unique needs and goals.
                            </p>
                            <div class="relative p-8 rounded-2xl bg-gradient-to-r from-[#A67C00]/5 to-transparent border-l-4 border-[#A67C00] italic font-medium text-neutral-700">
                                <div class="absolute -top-3 -left-3">
                                    <div class="size-6 rounded-full bg-[#A67C00] flex items-center justify-center">
                                        <Star class="size-3 text-white" />
                                    </div>
                                </div>
                                "Our goal is to build a protected, prosperous, and worry-free future for every family we serve."
                            </div>
                        </div>
                    </div>
                    
                    <!-- Right Content with Modern Card -->
                    <div class="relative group">
                        <div class="absolute inset-0 bg-gradient-to-r from-[#A67C00]/20 to-[#1B4332]/20 rounded-[2rem] blur-2xl -z-10"></div>
                        <div class="relative rounded-[2rem] overflow-hidden shadow-2xl transition-all duration-500 group-hover:scale-[1.02]">
                            <div class="aspect-[4/3] overflow-hidden">
                                <img
                                    src="/assets/images/about.jpg"
                                    alt="Sampatti Path Team"
                                    class="w-full h-full object-cover transition-all duration-700 group-hover:scale-110"
                                />
                            </div>
                            <!-- Floating stats card -->
                            <div class="absolute bottom-6 left-6 right-6 bg-white/90 backdrop-blur-md rounded-xl p-4 shadow-lg border border-white/50">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-[10px] font-bold uppercase tracking-wider text-[#A67C00]">Client Satisfaction</p>
                                        <p class="text-2xl font-black text-neutral-900">100%</p>
                                    </div>
                                    <div class="size-12 rounded-full bg-[#1B4332] flex items-center justify-center">
                                        <Heart class="size-5 text-white" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Values/Mission Section with Premium Cards -->
        <div class="container mx-auto px-4 py-20">
            <div class="text-center mb-16">
                <Badge variant="secondary" class="mb-4 bg-[#A67C00]/10 text-[#A67C00] border-[#A67C00]/20 px-4 py-1.5 text-[10px] font-bold uppercase tracking-wider rounded-full">
                    Our Core Values
                </Badge>
                <h2 class="text-3xl md:text-5xl font-black text-neutral-900 mb-4">Why choose <span class="text-[#A67C00]">Sampatti Path?</span></h2>
                <p class="text-neutral-500 text-lg max-w-2xl mx-auto">Experience the difference of personalized financial guidance</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <Card class="group border-none bg-white shadow-xl hover:shadow-2xl transition-all duration-500 rounded-3xl overflow-hidden hover:-translate-y-2">
                    <CardContent class="p-8">
                        <div class="size-16 rounded-2xl bg-gradient-to-br from-[#1B4332] to-[#2D6A4F] flex items-center justify-center text-white mb-6 shadow-lg group-hover:scale-110 transition-transform duration-300">
                            <Users size={32} />
                        </div>
                        <h3 class="text-2xl font-bold mb-3 text-neutral-900">Client-First Approach</h3>
                        <p class="text-neutral-500 leading-relaxed">
                            We prioritize human connection over transactions, ensuring every client feels heard, understood, and protected.
                        </p>
                    </CardContent>
                </Card>
                
                <Card class="group border-none bg-white shadow-xl hover:shadow-2xl transition-all duration-500 rounded-3xl overflow-hidden hover:-translate-y-2">
                    <CardContent class="p-8">
                        <div class="size-16 rounded-2xl bg-gradient-to-br from-[#A67C00] to-[#D4A000] flex items-center justify-center text-white mb-6 shadow-lg group-hover:scale-110 transition-transform duration-300">
                            <Award size={32} />
                        </div>
                        <h3 class="text-2xl font-bold mb-3 text-neutral-900">TATA Trust</h3>
                        <p class="text-neutral-500 leading-relaxed">
                            Leveraging the legacy of TATA (Since 1868) to provide world-class security for our local Bhilai community.
                        </p>
                    </CardContent>
                </Card>
                
                <Card class="group border-none bg-white shadow-xl hover:shadow-2xl transition-all duration-500 rounded-3xl overflow-hidden hover:-translate-y-2">
                    <CardContent class="p-8">
                        <div class="size-16 rounded-2xl bg-gradient-to-br from-[#1B4332] to-[#2D6A4F] flex items-center justify-center text-white mb-6 shadow-lg group-hover:scale-110 transition-transform duration-300">
                            <Target size={32} />
                        </div>
                        <h3 class="text-2xl font-bold mb-3 text-neutral-900">Lifelong Support</h3>
                        <p class="text-neutral-500 leading-relaxed">
                            We provide continuous updates and regular reviews to adapt your protection as your life milestones change.
                        </p>
                    </CardContent>
                </Card>
            </div>
        </div>

        <!-- Rewards & Recognition Section with Premium Design -->
        {#if rewards.length > 0}
            <div class="container mx-auto px-4 py-20">
                <div class="bg-gradient-to-br from-neutral-900 to-[#1B4332] rounded-3xl p-8 md:p-12 relative overflow-hidden">
                    <!-- Background pattern -->
                    <div class="absolute inset-0 opacity-5" style="background-image: radial-gradient(circle at 2px 2px, white 1.5px, transparent 1.5px); background-size: 32px 32px;"></div>
                    
                    <div class="flex flex-col md:flex-row items-center justify-between gap-6 mb-12 relative z-10">
                        <div class="text-center md:text-left">
                            <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm rounded-full px-4 py-1.5 mb-4">
                                <Trophy class="size-3 text-[#FFD700]" />
                                <span class="text-[10px] font-bold uppercase tracking-wider text-[#FFD700]">Excellence</span>
                            </div>
                            <h2 class="text-3xl md:text-5xl font-black text-white tracking-tight">
                                Rewards & <span class="text-[#FFD700]">Recognition</span>
                            </h2>
                            <p class="text-white/60 text-base mt-2">Celebrating milestones and achievements</p>
                        </div>
                        <div class="flex gap-3">
                            <button
                                onclick={() => scroll(rewardsScroll, 'left')}
                                class="size-11 rounded-full bg-white/10 backdrop-blur-sm flex items-center justify-center hover:bg-white/20 transition-all text-white/70 hover:text-white"
                            >
                                <ChevronLeft size={20} />
                            </button>
                            <button
                                onclick={() => scroll(rewardsScroll, 'right')}
                                class="size-11 rounded-full bg-white/10 backdrop-blur-sm flex items-center justify-center hover:bg-white/20 transition-all text-white/70 hover:text-white"
                            >
                                <ChevronRight size={20} />
                            </button>
                        </div>
                    </div>

                    <div
                        bind:this={rewardsScroll}
                        class="flex overflow-x-auto pb-8 gap-6 snap-x snap-mandatory scrollbar-none relative z-10"
                        style="scrollbar-width: none; -ms-overflow-style: none;"
                    >
                        {#each rewards as reward}
                            <div class="min-w-[280px] md:min-w-[350px] snap-start">
                                <div class="group bg-white rounded-2xl overflow-hidden shadow-xl hover:shadow-2xl transition-all duration-500 hover:-translate-y-2">
                                    {#if reward.photo}
                                        <div class="relative h-48 overflow-hidden bg-gradient-to-r from-[#A67C00]/10 to-[#1B4332]/10">
                                            <img
                                                src={reward.photo}
                                                alt="Reward"
                                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700"
                                            />
                                            <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-transparent to-transparent"></div>
                                            <div class="absolute bottom-3 left-3 bg-gradient-to-r from-[#FFD700] to-[#D4A000] text-black px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-wider shadow-lg">
                                                🏆 Achievement
                                            </div>
                                        </div>
                                    {/if}

                                    <div class="p-6">
                                        <div class="flex items-center justify-between mb-4">
                                            <div class="size-10 rounded-xl bg-gradient-to-br from-[#A67C00]/10 to-[#A67C00]/5 flex items-center justify-center">
                                                <Trophy class="size-5 text-[#A67C00]" />
                                            </div>
                                            <div class="size-7 rounded-full border border-neutral-200 flex items-center justify-center text-neutral-400 group-hover:text-[#A67C00] group-hover:border-[#A67C00]/30 transition-all">
                                                <ArrowRight size={12} />
                                            </div>
                                        </div>

                                        <h3 class="text-lg font-black text-neutral-900 mb-3 leading-tight">
                                            Recognition Award
                                        </h3>

                                        <p class="text-neutral-500 text-sm leading-relaxed mb-4 line-clamp-3">
                                            {@html reward.text.replace(
                                                /(https?:\/\/[^\s]+)/g,
                                                '<a href="$1" target="_blank" class="text-[#A67C00] hover:underline inline-flex items-center gap-1">$1 →</a>',
                                            )}
                                        </p>

                                        {#if reward.link}
                                            <a
                                                href={reward.link}
                                                target="_blank"
                                                class="inline-flex items-center gap-2 text-[10px] font-black uppercase tracking-wider text-neutral-400 hover:text-[#A67C00] transition-colors border-t border-neutral-100 pt-4 w-full"
                                            >
                                                Learn more
                                                <ExternalLink size={10} />
                                            </a>
                                        {/if}
                                    </div>
                                </div>
                            </div>
                        {/each}
                    </div>
                </div>
            </div>
        {/if}
        
        <!-- CTA Section -->
        <div class="container mx-auto px-4 py-20">
            <div class="bg-gradient-to-r from-[#A67C00] to-[#D4A000] rounded-3xl p-12 text-center relative overflow-hidden">
                <div class="absolute inset-0 opacity-10" style="background-image: radial-gradient(circle at 2px 2px, white 1.5px, transparent 1.5px); background-size: 32px 32px;"></div>
                <h3 class="text-2xl md:text-4xl font-black text-white mb-4 relative z-10">Ready to secure your future?</h3>
                <p class="text-white/90 text-lg mb-8 max-w-2xl mx-auto relative z-10">Let's start your journey towards financial freedom today.</p>
                <button class="bg-white text-[#A67C00] hover:bg-neutral-100 px-8 py-3 rounded-full font-bold transition-all duration-300 shadow-lg hover:shadow-xl relative z-10">
                    Get in touch →
                </button>
            </div>
        </div>
    </div>
</GuestLayout>