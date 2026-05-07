<script lang="ts">
    import { Link, page } from '@inertiajs/svelte';
    import AppHead from '@/components/AppHead.svelte';
    import GuestLayout from '@/layouts/GuestLayout.svelte';
    import { Badge } from '@/components/ui/badge';
    import { Button } from '@/components/ui/button';
    import { Star, MessageSquare, Quote, Shield, Heart, TrendingUp, ArrowRight, CheckCircle2, Clock, Award } from 'lucide-svelte';
    import { fade, fly } from 'svelte/transition';

    let { reviews = [] }: { reviews: any[] } = $props();
</script>

<AppHead title="Client Reviews" />

<GuestLayout>
    <main class="relative overflow-hidden min-h-screen pt-24 lg:pt-32 pb-24 bg-gradient-to-b from-white via-neutral-50/30 to-white">
        <!-- Decorative Background Elements -->
        <div class="absolute inset-0 pointer-events-none">
            <div class="absolute top-20 left-10 w-96 h-96 bg-[#A67C00]/5 rounded-full blur-3xl"></div>
            <div class="absolute bottom-20 right-10 w-80 h-80 bg-[#1B4332]/5 rounded-full blur-3xl"></div>
            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[500px] h-[500px] bg-gradient-to-r from-[#A67C00]/3 to-[#1B4332]/3 rounded-full blur-3xl"></div>
        </div>

        <!-- Header Section -->
        <section class="container mx-auto px-4 mb-20 text-center relative z-10">
            <div in:fade={{ duration: 800 }}>
                <div class="inline-block mb-5">
                    <Badge 
                        variant="secondary" 
                        class="bg-[#A67C00]/10 text-[#A67C00] border-[#A67C00]/20 hover:bg-[#A67C00]/15 transition-all duration-300 px-4 py-1.5 text-[10px] font-bold uppercase tracking-wider rounded-full"
                    >
                        <span class="inline-block w-1.5 h-1.5 rounded-full bg-[#A67C00] mr-2 animate-pulse"></span>
                        Wall of Trust
                    </Badge>
                </div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-black text-neutral-900 tracking-tight mb-5">
                    What Our 
                    <span class="bg-gradient-to-r from-[#1B4332] to-[#A67C00] bg-clip-text text-transparent">Clients Say</span>
                </h1>
                <div class="w-20 h-1 bg-gradient-to-r from-[#A67C00] to-[#1B4332] rounded-full mx-auto mb-6"></div>
                <p class="text-neutral-600 max-w-2xl mx-auto text-base md:text-lg leading-relaxed">
                    We take pride in securing the future of hundreds of families. Here is what they have to say about their experience with Sampatti Path.
                </p>
            </div>
        </section>

        <!-- Stats Section -->
        <section class="container mx-auto px-4 mb-12">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6 max-w-3xl mx-auto">
                <div class="text-center p-4 rounded-2xl bg-white border border-neutral-100 shadow-sm" transition:fly={{ y: 20, delay: 0, duration: 500 }}>
                    <div class="w-10 h-10 rounded-xl bg-[#A67C00]/10 flex items-center justify-center mx-auto mb-2">
                        <Star size={18} class="text-[#A67C00]" />
                    </div>
                    <div class="text-2xl font-black text-neutral-900">4.9</div>
                    <div class="text-xs text-neutral-500">Rating</div>
                </div>
                <div class="text-center p-4 rounded-2xl bg-white border border-neutral-100 shadow-sm" transition:fly={{ y: 20, delay: 100, duration: 500 }}>
                    <div class="w-10 h-10 rounded-xl bg-[#A67C00]/10 flex items-center justify-center mx-auto mb-2">
                        <CheckCircle2 size={18} class="text-[#A67C00]" />
                    </div>
                    <div class="text-2xl font-black text-neutral-900">500+</div>
                    <div class="text-xs text-neutral-500">Happy Clients</div>
                </div>
                <div class="text-center p-4 rounded-2xl bg-white border border-neutral-100 shadow-sm" transition:fly={{ y: 20, delay: 200, duration: 500 }}>
                    <div class="w-10 h-10 rounded-xl bg-[#A67C00]/10 flex items-center justify-center mx-auto mb-2">
                        <Award size={18} class="text-[#A67C00]" />
                    </div>
                    <div class="text-2xl font-black text-neutral-900">100%</div>
                    <div class="text-xs text-neutral-500">Satisfaction</div>
                </div>
                <div class="text-center p-4 rounded-2xl bg-white border border-neutral-100 shadow-sm" transition:fly={{ y: 20, delay: 300, duration: 500 }}>
                    <div class="w-10 h-10 rounded-xl bg-[#A67C00]/10 flex items-center justify-center mx-auto mb-2">
                        <Clock size={18} class="text-[#A67C00]" />
                    </div>
                    <div class="text-2xl font-black text-neutral-900">10+</div>
                    <div class="text-xs text-neutral-500">Years Experience</div>
                </div>
            </div>
        </section>

        <!-- Reviews Grid -->
        <section class="container mx-auto px-4 pb-20">
            {#if reviews.length > 0}
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                    {#each reviews as review, i}
                        <div 
                            in:fly={{ y: 30, delay: i * 100, duration: 600 }}
                            class="group relative p-6 md:p-8 rounded-2xl bg-white border border-neutral-100 shadow-md hover:shadow-2xl transition-all duration-500 flex flex-col h-full hover:-translate-y-2 hover:border-[#A67C00]/30"
                        >
                            <!-- Gradient Hover Effect -->
                            <div class="absolute inset-0 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none">
                                <div class="absolute inset-0 bg-gradient-to-br from-[#A67C00]/5 via-transparent to-[#1B4332]/5 rounded-2xl"></div>
                            </div>
                            
                            <!-- Decorative Quote Icon -->
                            <div class="absolute top-4 right-6 text-brand/5 group-hover:text-brand/10 transition-all duration-500 group-hover:scale-110">
                                <Quote size={56} fill="currentColor" />
                            </div>

                            <div class="relative z-10 flex flex-col h-full">
                                <!-- Star Rating -->
                                <div class="flex gap-1 mb-5">
                                    {#each Array(5) as _, idx}
                                        <Star 
                                            size={16} 
                                            class="text-[#A67C00] fill-[#A67C00] transition-all duration-300 group-hover:scale-110" 
                                            style="transition-delay: {idx * 30}ms"
                                        />
                                    {/each}
                                </div>

                                <!-- Review Text -->
                                <p class="text-neutral-600 text-base md:text-lg leading-relaxed mb-6 font-medium flex-1 italic line-clamp-6">
                                    "{review.text}"
                                </p>

                                <!-- Reviewer Info -->
                                <div class="flex items-center gap-4 mt-auto pt-5 border-t border-neutral-100 group-hover:border-[#A67C00]/10 transition-colors duration-300">
                                    {#if review.photo}
                                        <div class="relative">
                                            <div class="size-12 rounded-full overflow-hidden ring-2 ring-[#A67C00]/15 group-hover:ring-[#A67C00]/40 transition-all duration-300">
                                                <img 
                                                    src={review.photo} 
                                                    alt={review.name} 
                                                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                                />
                                            </div>
                                            <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-green-500 rounded-full border-2 border-white"></div>
                                        </div>
                                    {:else}
                                        <div class="relative">
                                            <div class="size-12 rounded-full bg-gradient-to-br from-[#A67C00]/10 to-[#1B4332]/5 flex items-center justify-center text-[#A67C00] font-bold text-lg ring-2 ring-[#A67C00]/15 group-hover:ring-[#A67C00]/40 transition-all duration-300">
                                                {review.name.charAt(0).toUpperCase()}
                                            </div>
                                            <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-green-500 rounded-full border-2 border-white"></div>
                                        </div>
                                    {/if}
                                    <div>
                                        <h4 class="font-bold text-neutral-900 leading-tight mb-0.5 text-base group-hover:text-[#1B4332] transition-colors duration-300">
                                            {review.name}
                                        </h4>
                                        <div class="flex items-center gap-1.5">
                                            <span class="w-1.5 h-1.5 rounded-full bg-green-500 animate-pulse"></span>
                                            <span class="text-[9px] text-[#A67C00] font-black uppercase tracking-wider">Verified Client</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Animated Bottom Indicator -->
                            <div class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-[#A67C00] to-[#1B4332] transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left rounded-b-2xl"></div>
                        </div>
                    {/each}
                </div>
            {:else}
                <div class="text-center py-16 md:py-24 bg-white rounded-3xl border-2 border-dashed border-neutral-200 shadow-sm" transition:fly={{ y: 30, duration: 600 }}>
                    <div class="w-20 h-20 rounded-full bg-neutral-100 flex items-center justify-center mx-auto mb-5">
                        <MessageSquare size={40} class="text-neutral-300" />
                    </div>
                    <h3 class="text-xl font-bold text-neutral-500 mb-2">No reviews yet.</h3>
                    <p class="text-neutral-400 text-sm">Be the first to share your experience with us!</p>
                </div>
            {/if}
        </section>

        <!-- Trust Badges -->
        <section class="container mx-auto px-4 mb-16">
            <div class="flex flex-wrap justify-center items-center gap-8 md:gap-12 p-6 bg-white rounded-2xl border border-neutral-100 shadow-sm" transition:fade={{ duration: 600, delay: 400 }}>
                <div class="flex items-center gap-2">
                    <Shield size={16} class="text-[#A67C00]" />
                    <span class="text-xs font-medium text-neutral-600">IRDAI Licensed</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="w-1.5 h-1.5 rounded-full bg-[#A67C00]"></div>
                    <span class="text-xs font-medium text-neutral-600">100% Secure</span>
                </div>
                <div class="flex items-center gap-2">
                    <Heart size={16} class="text-[#A67C00]" />
                    <span class="text-xs font-medium text-neutral-600">Trusted by Families</span>
                </div>
                <div class="flex items-center gap-2">
                    <TrendingUp size={16} class="text-[#A67C00]" />
                    <span class="text-xs font-medium text-neutral-600">99.41% Claim Ratio</span>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="container mx-auto px-4">
            <div class="relative rounded-3xl overflow-hidden" transition:fly={{ y: 30, duration: 600, delay: 500 }}>
                <!-- Background Gradient -->
                <div class="absolute inset-0 bg-gradient-to-br from-[#1B4332] via-[#1B4332]/95 to-[#A67C00]/90"></div>
                
                <!-- Decorative Elements -->
                <div class="absolute inset-0 pointer-events-none">
                    <div class="absolute -top-20 -right-20 w-80 h-80 bg-white/10 rounded-full blur-3xl"></div>
                    <div class="absolute -bottom-20 -left-20 w-80 h-80 bg-white/5 rounded-full blur-3xl"></div>
                    <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-full h-full bg-[radial-gradient(ellipse_at_center,_transparent_30%,_rgba(0,0,0,0.2)_100%)]"></div>
                </div>
                
                <div class="relative z-10 p-10 md:p-16 lg:p-20 text-center">
                    <!-- Animated Badge -->
                    <div class="inline-block mb-6">
                        <div class="bg-white/10 backdrop-blur-sm rounded-full px-4 py-1.5 border border-white/20">
                            <span class="text-[10px] font-bold text-white uppercase tracking-wider">Join Our Community</span>
                        </div>
                    </div>
                    
                    <h2 class="text-3xl md:text-4xl lg:text-5xl font-black text-white mb-5 tracking-tight">
                        Ready to Secure Your Future?
                    </h2>
                    <p class="text-white/80 max-w-xl mx-auto text-base md:text-lg mb-8 leading-relaxed">
                        Join our community of 500+ protected families and experience the Sampatti Path difference with Tata AIA's trusted solutions.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row gap-4 justify-center items-center">
                        <Link 
                            href="/contact" 
                            class="group inline-flex items-center gap-2 px-8 py-4 bg-[#A67C00] hover:bg-[#A67C00]/90 text-white font-bold rounded-full transition-all duration-300 transform hover:scale-105 shadow-xl shadow-[#A67C00]/30"
                        >
                            <span>Contact Us Today</span>
                            <ArrowRight size={18} class="group-hover:translate-x-1 transition-transform duration-300" />
                        </Link>
                        <Link 
                            href="/all-products" 
                            class="group inline-flex items-center gap-2 px-8 py-4 bg-white/10 backdrop-blur-sm hover:bg-white/20 text-white font-bold rounded-full transition-all duration-300 border border-white/20"
                        >
                            <span>Explore Plans</span>
                        </Link>
                    </div>
                    
                    <!-- Trust Text -->
                    <div class="mt-8 flex flex-wrap justify-center gap-4 text-xs text-white/60">
                        <span>✓ Free Consultation</span>
                        <span>✓ No Hidden Charges</span>
                        <span>✓ Expert Guidance</span>
                    </div>
                </div>
            </div>
        </section>
    </main>
</GuestLayout>