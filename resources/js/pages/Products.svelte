<script lang='ts'>
    import GuestLayout from "@/layouts/GuestLayout.svelte";
    import { Link } from "@inertiajs/svelte";
    import { Badge } from '@/components/ui/badge';
    import { Button } from '@/components/ui/button';
    import { fade, fly } from 'svelte/transition';
    import { Shield, TrendingUp, Clock, Award, ArrowRight, Sparkles, CheckCircle2, Heart, Users, Star } from 'lucide-svelte';

    const products = [
        {
            href: '/product/protection',
            icon: '/assets/images/icons/protection.png',
            title: 'LIFE',
            subtitle: 'Insurance',
            description: 'Secure your family\'s financial future',
            color: 'from-emerald-600 to-teal-700',
        },
        {
            href: '/product/health',
            icon: '/assets/images/icons/health.png',
            title: 'HEALTH',
            subtitle: 'Insurance',
            description: 'Comprehensive health coverage for you and your family',
            color: 'from-emerald-500 to-green-600',
        },
        {
            href: '/product/protection',
            icon: '/assets/images/icons/protection.png',
            title: 'TERM',
            subtitle: 'Insurance',
            description: 'High life cover at affordable premiums',
            color: 'from-emerald-600 to-teal-700',
        },
        {
            href: '/product/health',
            icon: '/assets/images/icons/health.png',
            title: 'GENERAL',
            subtitle: 'Insurance',
            description: 'Protect your vehicles, home, and travel',
            color: 'from-emerald-500 to-green-600',
        },
        {
            href: '/product/wealth',
            icon: '/assets/images/icons/wealth.png',
            title: 'MUTUAL',
            subtitle: 'Fund',
            description: 'Grow your wealth with smart investments',
            color: 'from-yellow-500 to-amber-600',
        },
        {
            href: '/product/retirement',
            icon: '/assets/images/icons/retirement.png',
            title: 'RETIREMENT',
            subtitle: 'Solutions',
            description: 'Plan for a comfortable retirement',
            color: 'from-amber-600 to-orange-600',
        },
    ];
</script>

<GuestLayout>
    <!-- Solutions Highlight Section -->
    <section class="relative overflow-hidden bg-gradient-to-br from-green-50 via-white to-amber-50 py-20 md:py-28">
        <!-- Decorative Background Elements -->
        <div class="absolute inset-0 pointer-events-none">
            <div class="absolute -top-40 -right-40 w-80 h-80 bg-[#A67C00]/10 rounded-full blur-3xl"></div>
            <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-[#1B4332]/10 rounded-full blur-3xl"></div>
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full h-full bg-gradient-to-r from-green-50/30 via-transparent to-amber-50/30 blur-3xl"></div>
        </div>

        <div class="container mx-auto px-4 relative z-10">
            <!-- Section Header with Animation -->
            <div class="text-center max-w-3xl mx-auto mb-16" transition:fade={{ duration: 600 }}>
                <div class="inline-block mb-4">
                    <Badge class="bg-gradient-to-r from-[#A67C00]/10 to-[#1B4332]/10 text-[#A67C00] border-[#A67C00]/20 px-4 py-1.5 text-[11px] font-bold rounded-full">
                        <Sparkles class="w-3 h-3 inline mr-1" />
                        Quick & Easy Process
                    </Badge>
                </div>
                <h2 class="text-2xl md:text-3xl lg:text-4xl font-bold bg-gradient-to-r from-[#1B4332] to-[#A67C00] bg-clip-text text-transparent mb-4">
                    Calculate Your Insurance Premium
                </h2>
                <p class="text-neutral-600 text-base max-w-2xl mx-auto">
                    Get instant estimates for life and health insurance in just a few clicks. 
                    Compare plans and choose what's best for you.
                </p>
                <div class="w-20 h-1 bg-gradient-to-r from-[#A67C00] to-[#1B4332] rounded-full mx-auto mt-6"></div>
            </div>

            <!-- Products Grid -->
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 md:gap-6 mb-16">
                {#each products as product, index (product.title)}
                    <div 
                        class="group"
                        transition:fly={{ y: 30, delay: index * 60, duration: 500 }}
                    >
                        <Link href={product.href} class="block">
                            <div class="relative p-5 rounded-2xl bg-white border border-neutral-200 shadow-md hover:shadow-2xl transition-all duration-400 hover:-translate-y-2 cursor-pointer text-center hover:border-[#A67C00]/30">
                                <!-- Gradient Hover Overlay -->
                                <div class="absolute inset-0 rounded-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-400 pointer-events-none">
                                    <div class="absolute inset-0 bg-gradient-to-br from-[#A67C00]/5 to-[#1B4332]/5 rounded-2xl"></div>
                                </div>
                                
                                <div class="relative z-10">
                                    <!-- Icon Container -->
                                    <div class="w-14 h-14 rounded-xl bg-gradient-to-br from-[#A67C00]/10 to-[#1B4332]/10 flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition-transform duration-300 group-hover:shadow-lg group-hover:shadow-[#A67C00]/20">
                                        <img
                                            src={product.icon}
                                            class="w-7 h-7 object-contain"
                                            alt={product.title}
                                        />
                                    </div>
                                    
                                    <!-- Title -->
                                    <p class="text-sm font-bold text-neutral-800 group-hover:text-[#1B4332] transition-colors duration-300">
                                        {product.title}
                                    </p>
                                    <p class="text-[10px] text-neutral-500 group-hover:text-[#A67C00] transition-colors duration-300">
                                        {product.subtitle}
                                    </p>
                                </div>
                                
                                <!-- Animated Indicator -->
                                <div class="absolute -bottom-1 left-1/2 transform -translate-x-1/2 w-0 h-0.5 bg-gradient-to-r from-[#A67C00] to-[#1B4332] rounded-full group-hover:w-10 transition-all duration-300"></div>
                            </div>
                        </Link>
                    </div>
                {/each}
            </div>

            <!-- Feature Highlights Row -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 max-w-4xl mx-auto mb-16">
                <div class="flex items-center gap-3 p-4 bg-white rounded-xl border border-neutral-100 shadow-sm hover:shadow-md hover:border-[#A67C00]/20 transition-all duration-300" transition:fly={{ y: 20, delay: 300, duration: 400 }}>
                    <div class="w-10 h-10 rounded-lg bg-[#A67C00]/10 flex items-center justify-center">
                        <Clock class="w-5 h-5 text-[#A67C00]" />
                    </div>
                    <div>
                        <p class="font-bold text-neutral-800 text-sm">Quick Calculation</p>
                        <p class="text-xs text-neutral-500">Get results in under 2 minutes</p>
                    </div>
                </div>
                <div class="flex items-center gap-3 p-4 bg-white rounded-xl border border-neutral-100 shadow-sm hover:shadow-md hover:border-[#A67C00]/20 transition-all duration-300" transition:fly={{ y: 20, delay: 350, duration: 400 }}>
                    <div class="w-10 h-10 rounded-lg bg-[#1B4332]/10 flex items-center justify-center">
                        <Shield class="w-5 h-5 text-[#1B4332]" />
                    </div>
                    <div>
                        <p class="font-bold text-neutral-800 text-sm">100% Secure</p>
                        <p class="text-xs text-neutral-500">Your data is protected</p>
                    </div>
                </div>
                <div class="flex items-center gap-3 p-4 bg-white rounded-xl border border-neutral-100 shadow-sm hover:shadow-md hover:border-[#A67C00]/20 transition-all duration-300" transition:fly={{ y: 20, delay: 400, duration: 400 }}>
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-[#A67C00]/10 to-[#1B4332]/10 flex items-center justify-center">
                        <Award class="w-5 h-5 text-[#A67C00]" />
                    </div>
                    <div>
                        <p class="font-bold text-neutral-800 text-sm">Expert Advice</p>
                        <p class="text-xs text-neutral-500">Guidance from professionals</p>
                    </div>
                </div>
            </div>

            <!-- Why Choose Us Banner -->
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#1B4332] to-[#A67C00] p-8 md:p-10 text-center" transition:fly={{ y: 30, delay: 450, duration: 500 }}>
                <div class="absolute inset-0 opacity-10">
                    <div class="absolute -top-20 -right-20 w-60 h-60 bg-white rounded-full blur-3xl"></div>
                    <div class="absolute -bottom-20 -left-20 w-60 h-60 bg-white rounded-full blur-3xl"></div>
                </div>
                
                <div class="relative z-10">
                    <h3 class="text-2xl md:text-3xl font-bold text-white mb-3">Why Choose Sampatti Path?</h3>
                    <p class="text-white/80 text-base max-w-2xl mx-auto mb-6">
                        We partner with India's most trusted insurance providers to bring you the best coverage at competitive rates.
                    </p>
                    <div class="flex flex-wrap justify-center gap-4">
                        <div class="flex items-center gap-2 bg-white/10 backdrop-blur-sm rounded-full px-4 py-2 hover:bg-white/20 transition-all duration-300">
                            <CheckCircle2 class="w-4 h-4 text-[#A67C00]" />
                            <span class="text-xs text-white">Tata AIA Certified</span>
                        </div>
                        <div class="flex items-center gap-2 bg-white/10 backdrop-blur-sm rounded-full px-4 py-2 hover:bg-white/20 transition-all duration-300">
                            <CheckCircle2 class="w-4 h-4 text-[#A67C00]" />
                            <span class="text-xs text-white">99.41% Claim Ratio</span>
                        </div>
                        <div class="flex items-center gap-2 bg-white/10 backdrop-blur-sm rounded-full px-4 py-2 hover:bg-white/20 transition-all duration-300">
                            <CheckCircle2 class="w-4 h-4 text-[#A67C00]" />
                            <span class="text-xs text-white">150+ Years Legacy</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Trust Indicators -->
            <div class="flex flex-wrap justify-center items-center gap-8 md:gap-12 mt-12 pt-6 border-t border-neutral-200">
                <div class="flex items-center gap-2">
                    <div class="w-2 h-2 rounded-full bg-[#A67C00]"></div>
                    <span class="text-xs text-neutral-500 font-medium">Free Quote</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="w-2 h-2 rounded-full bg-[#1B4332]"></div>
                    <span class="text-xs text-neutral-500 font-medium">No Commitment</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="w-2 h-2 rounded-full bg-[#A67C00]"></div>
                    <span class="text-xs text-neutral-500 font-medium">Compare Plans</span>
                </div>
                <div class="flex items-center gap-2">
                    <div class="w-2 h-2 rounded-full bg-[#1B4332]"></div>
                    <span class="text-xs text-neutral-500 font-medium">Expert Support</span>
                </div>
            </div>
        </div>
    </section>
</GuestLayout>