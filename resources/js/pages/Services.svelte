<script lang="ts">
    import AppHead from '@/components/AppHead.svelte';
    import GuestLayout from '@/layouts/GuestLayout.svelte';
    import {
        Card,
        CardHeader,
        CardTitle,
        CardContent,
    } from '@/components/ui/card';
    import { Badge } from '@/components/ui/badge';
    import ShieldCheck from 'lucide-svelte/icons/shield-check';
    import HeartPulse from 'lucide-svelte/icons/heart-pulse';
    import Wallet from 'lucide-svelte/icons/wallet';
    import Landmark from 'lucide-svelte/icons/landmark';
    import Check from 'lucide-svelte/icons/check';

    const services = [
        {
            title: 'LIFE INSURANCE',
            provider: 'Tata AIA',
            icon: ShieldCheck,
            color: 'text-brand',
            bg: 'bg-brand/10',
            description:
                "Secure your family's financial future with comprehensive life coverage and wealth accumulation.",
            items: [
                'Life Insurance',
                'Whole Life Cover',
                'Retirement / Pension Plans',
                'Savings + Wealth Plans',
                'Legacy Planning',
            ],
        },
        {
            title: 'HEALTH INSURANCE',
            provider: 'Global Partners',
            icon: HeartPulse,
            color: 'text-blue-care',
            bg: 'bg-blue-care/10',
            description:
                'Comprehensive medical coverage ensuring the best healthcare for you and your loved ones.',
            items: [
                'Cashless Treatment',
                'Family Floater Plans',
                'Critical Illness Cover',
                'Wellness Benefits',
                'Senior Citizen Plans',
            ],
        },
        {
            title: 'TERM INSURANCE',
            provider: 'High Protection',
            icon: ShieldCheck,
            color: 'text-brand',
            bg: 'bg-brand/10',
            description:
                'Pure protection plans providing high life cover at extremely affordable premiums.',
            items: [
                'Low Premium Plans',
                'High Death Benefit',
                'Accidental Death Rider',
                'Critical Illness Rider',
                'Income Replacement',
            ],
        },
        {
            title: 'GENERAL INSURANCE',
            provider: 'Tata AIG',
            icon: Wallet,
            color: 'text-blue-care',
            bg: 'bg-blue-care/10',
            description: 'Protection for your physical assets including motor, travel, and home.',
            items: [
                'Motor Insurance',
                'Travel Insurance',
                'Home Insurance',
                'Business Insurance',
                'NRI Specialized Plans',
            ],
        },
        {
            title: 'MUTUAL FUNDS',
            provider: 'Wealth Creation',
            icon: Landmark,
            color: 'text-brand',
            bg: 'bg-brand/10',
            description:
                'AMFI Registered Mutual Fund Distributor focusing on long-term wealth appreciation through disciplined investments.',
            items: [
                'Systematic Investment Plans (SIP)',
                'Lumpsum Wealth Creation',
                'Tax Saving ELSS Funds',
                'Debt & Equity Portfolio',
                'Retirement Corpus Building',
            ],
        },
    ];
</script>

<AppHead title="Services">
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin="anonymous"
    />
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    />
</AppHead>

<GuestLayout>
    <div class="py-20 md:py-32 bg-white min-h-screen font-sans">
        <div class="container mx-auto px-4">
            <div class="max-w-4xl mb-24">
                <Badge
                    variant="secondary"
                    class="mb-6 bg-blue-care/5 text-blue-care border-blue-care/10 px-4 py-1 uppercase tracking-widest text-[10px] font-bold"
                    >Comprehensive Protection</Badge
                >
                <h1
                    class="text-4xl md:text-7xl font-bold tracking-tight mb-8 text-neutral-900 leading-[1.1]"
                >
                    Insurance solutions <br />
                    <span class="text-blue-care">defined by trust.</span>
                </h1>
                <p
                    class="text-xl md:text-2xl text-neutral-500 leading-relaxed max-w-2xl"
                >
                    We provide tailored financial security designed to protect what
                    matters most while growing your wealth with absolute confidence.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                {#each services as service}
                    <Card
                        class="overflow-hidden border border-neutral-100 shadow-xl shadow-neutral-100/50 hover:shadow-2xl hover:shadow-blue-care/5 transition-all duration-500 group rounded-[2.5rem]"
                    >
                        <CardHeader class="p-10 pb-4">
                            <div class="flex items-center gap-6 mb-6">
                                <div
                                    class={`p-5 rounded-2xl ${service.bg} ${service.color} group-hover:scale-110 transition-transform duration-500`}
                                >
                                    <service.icon size={40} />
                                </div>
                                <div>
                                    <Badge
                                        variant="outline"
                                        class="mb-2 border-neutral-200 text-neutral-500"
                                        >{service.provider}</Badge
                                    >
                                    <CardTitle
                                        class="text-3xl font-bold text-neutral-900"
                                        >{service.title}</CardTitle
                                    >
                                </div>
                            </div>
                            <p class="text-neutral-500 text-lg leading-relaxed">
                                {service.description}
                            </p>
                        </CardHeader>
                        <CardContent class="px-10 pb-10 pt-6">
                            <div class="h-px bg-neutral-100 mb-8"></div>
                            <ul class="grid grid-cols-1 gap-4">
                                {#each service.items as item}
                                    <li
                                        class="flex items-start text-neutral-700 font-medium group/item"
                                    >
                                        <div
                                            class="mr-3 mt-1 p-0.5 rounded-full bg-blue-care/10 text-blue-care group-hover/item:bg-brand/10 group-hover/item:text-brand transition-colors"
                                        >
                                            <Check size={14} strokeWidth={3} />
                                        </div>
                                        <span class="leading-snug">{item}</span>
                                    </li>
                                {/each}
                            </ul>
                        </CardContent>
                    </Card>
                {/each}
            </div>

            <!-- CTA Section (Care Inspired) -->
            <div
                class="mt-32 p-12 md:p-24 rounded-[3rem] bg-blue-care text-white relative overflow-hidden shadow-3xl shadow-blue-care/40"
            >
                <!-- Background Image -->
                <div class="absolute inset-0 z-0 opacity-20">
                    <img
                        src="https://images.unsplash.com/photo-1551836022-d5d88e9218df?q=80&w=1200&auto=format&fit=crop"
                        alt="Services"
                        class="w-full h-full object-cover"
                    />
                </div>
                <div
                    class="absolute inset-0 bg-linear-to-r from-blue-care via-blue-care/60 to-transparent z-0"
                ></div>

                <div
                    class="relative z-10 grid grid-cols-1 lg:grid-cols-2 gap-16 items-center"
                >
                    <div>
                        <h2
                            class="text-4xl md:text-6xl font-bold mb-8 leading-tight"
                        >
                            Let's build your <br /> safety net today.
                        </h2>
                        <p
                            class="text-blue-100/80 text-xl md:text-2xl mb-12 leading-relaxed"
                        >
                            Our expert advisors find the perfect match for your
                            unique life goals and security needs.
                        </p>
                        <div class="flex flex-wrap gap-6">
                            <a
                                href="/consultation"
                                class="inline-flex items-center justify-center px-10 py-5 rounded-2xl bg-white text-blue-care font-bold text-lg hover:bg-neutral-50 transition-all hover:scale-105 shadow-xl shadow-black/10"
                            >
                                Get a Free Quote
                            </a>
                            <a
                                href="tel:+919993538641"
                                class="inline-flex items-center justify-center px-10 py-5 rounded-2xl bg-blue-care border-2 border-white/20 text-white font-bold text-lg hover:bg-white/10 transition-all active:scale-95"
                            >
                                Call Specialist
                            </a>
                        </div>
                    </div>
                    <!-- Visual highlight -->
                    <div class="hidden lg:flex justify-end">
                        <div
                            class="size-64 rounded-full bg-white/10 flex items-center justify-center border border-white/20 animate-pulse"
                        >
                            <ShieldCheck
                                size={120}
                                strokeWidth={1}
                                class="text-white/40"
                            />
                        </div>
                    </div>
                </div>
                <!-- Decorative circle -->
                <div
                    class="absolute -right-40 -top-40 size-[600px] rounded-full bg-white/5 blur-3xl pointer-events-none"
                ></div>
                <div
                    class="absolute -left-40 -bottom-40 size-[400px] rounded-full bg-yellow-care/10 blur-3xl pointer-events-none"
                ></div>
            </div>
        </div>
    </div>
</GuestLayout>
