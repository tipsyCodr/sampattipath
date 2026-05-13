<script lang="ts">
    import { Link, page, router } from '@inertiajs/svelte';
    import AppHead from '@/components/AppHead.svelte';
    import GuestLayout from '@/layouts/GuestLayout.svelte';
    import {
        Card,
        CardHeader,
        CardTitle,
        CardContent,
        CardDescription,
    } from '@/components/ui/card';
    import { Button } from '@/components/ui/button';
    import { Badge } from '@/components/ui/badge';
    import ArrowRight from 'lucide-svelte/icons/arrow-right';
    import CheckCircle2 from 'lucide-svelte/icons/check-circle-2';
    import Shield from 'lucide-svelte/icons/shield';
    import Heart from 'lucide-svelte/icons/heart';
    import HeartPulse from 'lucide-svelte/icons/heart-pulse';
    import TrendingUp from 'lucide-svelte/icons/trending-up';
    import Star from 'lucide-svelte/icons/star';
    import Trophy from 'lucide-svelte/icons/trophy';
    import ExternalLink from 'lucide-svelte/icons/external-link';
    import { fade, fly, slide } from 'svelte/transition';
    import { useForm } from '@inertiajs/svelte';
    import { Check, Send, X, ChevronLeft, ChevronRight } from 'lucide-svelte';
    import { Label } from '@/components/ui/label';
    import { Input } from '@/components/ui/input';
    import ContactForm from '@/components/ContactForm.svelte';
    import { onMount } from 'svelte';

    let {
        canRegister = true,
        customer_reviews = [],
        rewards = [],
    }: {
        canRegister: boolean;
        customer_reviews: any[];
        rewards: any[];
    } = $props();

    let reviewsScroll = $state<HTMLDivElement>();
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
        const reviewInterval = setInterval(() => {
            if (reviewsScroll) {
                if (
                    reviewsScroll.scrollLeft + reviewsScroll.clientWidth >=
                    reviewsScroll.scrollWidth - 10
                ) {
                    reviewsScroll.scrollTo({ left: 0, behavior: 'smooth' });
                } else {
                    scroll(reviewsScroll, 'right');
                }
            }
        }, 5000);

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

        return () => {
            clearInterval(reviewInterval);
            clearInterval(rewardInterval);
        };
    });

    const carouselImages = [
        'https://images.unsplash.com/photo-1593113598332-cd288d649433?q=80&w=2070', // Happy family
        'https://images.unsplash.com/photo-1573164713714-d95e436ab8d6?q=80&w=2069', // Protection/Care
        'https://images.unsplash.com/photo-1560520653-9e0e4c89eb11?q=80&w=2073', // House/Future
    ];
    let currentImg = $state(0);

    $effect(() => {
        const interval = setInterval(() => {
            currentImg = (currentImg + 1) % carouselImages.length;
        }, 3000);
        return () => clearInterval(interval);
    });

    const form = useForm({
        product_interest: '',
        purchasing_for: '',
        phone_number: '',
        email_address: '',
    });

    let submissionMessage = $state({ text: '', type: '' });
    const associates = [
        {
            name: 'Bajaj Allianz',
            logo: '/assets/images/associates/bajaj_alliance.png',
        },
        {
            name: 'Bajaj Health',
            logo: '/assets/images/associates/bajaj_health.png',
        },
        {
            name: 'Care Health',
            logo: '/assets/images/associates/care_health_ins.png',
        },
        {
            name: 'ICICI Lombard',
            logo: '/assets/images/associates/icici_lombard.png',
        },
        { name: 'LIC', logo: '/assets/images/associates/lic.png' },
        {
            name: 'Manipal Cigna',
            logo: '/assets/images/associates/manipal_cigna.png',
        },
        {
            name: 'Star Health',
            logo: '/assets/images/associates/star_health.png',
        },
        { name: 'Tata AIA', logo: '/assets/images/associates/tata_aia.png' },
        { name: 'Tata AIG', logo: '/assets/images/associates/tata_aig.png' },
    ];
    const products = [
        {
            href: '/product/health',
            icon: '/assets/images/icons/health.png',
            title: 'Health',
            subtitle: 'Solutions',
        },
        {
            href: '/product/savings',
            icon: '/assets/images/icons/savings.png',
            title: 'Savings',
            subtitle: 'Solutions',
        },
        {
            href: '/product/protection',
            icon: '/assets/images/icons/protection.png',
            title: 'Protection',
            subtitle: 'Solutions',
        },
        {
            href: '/product/retirement',
            icon: '/assets/images/icons/retirement.png',
            title: 'Retirement',
            subtitle: 'Solutions',
        },
        {
            href: '/product/shubh',
            icon: '/assets/images/icons/shubh.png',
            title: 'Shubh',
            subtitle: 'Solutions',
        },
        {
            href: '/product/wealth',
            icon: '/assets/images/icons/wealth.png',
            title: 'Wealth',
            subtitle: 'Solutions',
        },
    ];
    function handleSubmit() {
        form.post('/quote-request', {
            onSuccess: () => {
                showMessage();
                submissionMessage = {
                    text: 'Thank you! We will get back to you soon.',
                    type: 'success',
                };
                form.reset();
                setTimeout(() => (submissionMessage.text = ''), 5000);
            },
            onError: (errors) => {
                submissionMessage = {
                    text: 'Something went wrong. Please check the fields.',
                    type: 'error',
                };
            },
        });
    }

    let contactFormData = $state({
        name: '',
        phone: '',
        email: '',
        subject: '',
        message: '',
    });

    let submitted = $state(false);

    function handleContactSubmit(e: Event) {
        e.preventDefault();
        router.post('/contact', contactFormData, {
            onSuccess: () => {
                showMessage();
                contactFormData = {
                    name: '',
                    phone: '',
                    email: '',
                    subject: '',
                    message: '',
                };
            },
        });
    }
    function showMessage() {
        submitted = true;
        setTimeout(() => (submitted = false), 5000);
    }
</script>

<AppHead title="Home">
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
    {#if submitted}
        <div
            class="fixed px-4 py-3 m-4 bottom-4 md:bottom-auto md:top-24 right-4 md:right-8 rounded-2xl z-100 bg-green-50 border border-green-200 shadow-2xl animate-in fade-in slide-in-from-right-10 duration-500 max-w-sm"
        >
            <div class="flex justify-between items-start mb-1">
                <div class="flex items-center gap-2">
                    <div
                        class="size-6 rounded-full bg-green-500 flex items-center justify-center text-white"
                    >
                        <Check size={14} strokeWidth={4} />
                    </div>
                    <p class="text-green-800 font-bold text-sm">Success!</p>
                </div>
                <button
                    class="text-green-400 hover:text-green-600 transition-colors"
                    onclick={() => (submitted = false)}
                >
                    <X class="size-4" />
                </button>
            </div>
            <p class="text-green-700 text-xs ml-8 leading-relaxed">
                Your enquiry has been successfully sent. Our expert advisors
                will contact you shortly.
            </p>
        </div>
    {/if}
    <main class="overflow-hidden">
        <!-- Hero Section: Full-Width Carousel -->

        <section
            class="relative min-h-[80vh] md:min-h-[85vh] flex items-center overflow-hidden bg-white"
        >
            <div class="container mx-auto px-4 relative z-10 py-16 md:py-20">
                <div
                    class="flex flex-col lg:flex-row items-center gap-12 lg:gap-16"
                >
                    <!-- Left Column: Text Content -->
                    <div class="flex-1 max-w-2xl">
                        <!-- Animated Badge -->
                        <div
                            class="animate-in fade-in slide-in-from-left-4 duration-700"
                        >
                            <div
                                class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#1B4332]/10 border border-[#1B4332]/20 text-[#1B4332] text-xs font-semibold uppercase tracking-wider mb-6 md:mb-8"
                            >
                                <span
                                    class="inline-block w-1.5 h-1.5 rounded-full bg-[#A67C00] animate-pulse"
                                ></span>
                                Official Insurance Advisor – Tata AIA
                            </div>
                        </div>

                        <!-- Animated Heading -->
                        <h1
                            class="text-4xl md:text-4xl lg:text-5xl font-extrabold tracking-tight text-neutral-900 mb-6 animate-in fade-in slide-in-from-left-6 duration-1000 leading-[1.15]"
                        >
                            Secure Your Family’s
                            <span class="block mt-1">Future with Trusted</span>
                            <span class="relative inline-block mt-1">
                                <span class="text-[#A67C00]"
                                    >Insurance Solutions</span
                                >
                                <svg
                                    class="absolute -bottom-2 left-0 w-full h-2"
                                    viewBox="0 0 200 8"
                                    preserveAspectRatio="none"
                                >
                                    <path
                                        d="M0,5 Q50,0 100,5 T200,5"
                                        stroke="#A67C00"
                                        stroke-width="2"
                                        fill="none"
                                        stroke-linecap="round"
                                    />
                                </svg>
                            </span>
                        </h1>

                        <!-- Animated Description -->
                        <p
                            class="text-base md:text-lg text-neutral-600 mb-8 animate-in fade-in slide-in-from-left-8 duration-1000 delay-200 leading-relaxed"
                        >
                            Comprehensive protection and wealth management
                            tailored for your family's unique journey. Certified
                            Tata AIA expertise with 150+ years of trust.
                        </p>

                        <!-- Animated CTA Buttons -->
                        <div
                            class="flex flex-wrap gap-4 animate-in fade-in slide-in-from-left-10 duration-1000 delay-300 mb-8"
                        >
                            <a
                                href="/all-products"
                                class="inline-flex items-center justify-center rounded-xl px-6 md:px-8 py-3 bg-[#A67C00] hover:bg-[#A67C00]/90 text-white font-semibold text-base shadow-lg transition-all duration-300 hover:scale-105 hover:shadow-xl group"
                            >
                                Explore Plans
                                <ArrowRight
                                    class="ml-2 size-5 group-hover:translate-x-1 transition-transform duration-300"
                                />
                            </a>
                            <a
                                href="#enquiry-form"
                                class="inline-flex items-center justify-center rounded-xl px-6 md:px-8 py-3 border-2 border-neutral-200 bg-white hover:bg-neutral-50 text-neutral-800 font-semibold text-base transition-all duration-300 hover:scale-105 group"
                            >
                                Get Free Quote
                                <Shield
                                    class="ml-2 size-5 group-hover:rotate-12 transition-transform duration-300"
                                />
                            </a>
                        </div>

                        <!-- Trust Indicators -->
                        <div
                            class="flex items-center gap-6 pt-4 border-t border-neutral-100 animate-in fade-in slide-in-from-left-12 duration-1000 delay-400"
                        >
                            <div class="flex items-center gap-2">
                                <Shield class="text-[#A67C00] size-5" />
                                <span
                                    class="text-xs font-medium text-neutral-500"
                                    >IRDAI Licensed</span
                                >
                            </div>
                            <div class="flex items-center gap-2">
                                <CheckCircle2 class="text-[#A67C00] size-5" />
                                <span
                                    class="text-xs font-medium text-neutral-500"
                                    >100% Secure</span
                                >
                            </div>
                            <div class="flex items-center gap-2">
                                <HeartPulse class="text-[#A67C00] size-5" />
                                <span
                                    class="text-xs font-medium text-neutral-500"
                                    >24/7 Support</span
                                >
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Auto-changing Image Carousel -->
                    <div class="flex-1 relative">
                        <div
                            class="relative rounded-2xl overflow-hidden shadow-2xl"
                        >
                            <!-- Carousel Images -->
                            <div class="relative aspect-[4/3] md:aspect-square">
                                {#each carouselImages as img, index (index)}
                                    {#if currentImg === index}
                                        <div
                                            class="absolute inset-0 w-full h-full"
                                            in:fade={{ duration: 800 }}
                                            out:fade={{ duration: 400 }}
                                        >
                                            <img
                                                src={img}
                                                alt="Hero Carousel"
                                                class="w-full h-full object-cover"
                                            />
                                            <!-- Subtle overlay for better text contrast if needed -->
                                            <div
                                                class="absolute inset-0 bg-gradient-to-t from-black/10 to-transparent"
                                            ></div>
                                        </div>
                                    {/if}
                                {/each}
                            </div>

                            <!-- Carousel Navigation Dots -->
                            <div
                                class="absolute bottom-4 left-0 right-0 flex justify-center gap-2 z-10"
                            >
                                {#each carouselImages as _, index (index)}
                                    <button
                                        class="transition-all duration-300 rounded-full bg-white/50 hover:bg-white/80"
                                        class:size-2={currentImg !== index}
                                        class:size-3={currentImg === index}
                                        class:bg-white={currentImg === index}
                                        onclick={() => (currentImg = index)}
                                        aria-label={`Go to slide ${index + 1}`}
                                    >
                                        <div
                                            class="w-full h-full rounded-full"
                                        ></div>
                                    </button>
                                {/each}
                            </div>
                        </div>

                        <!-- Floating Stats Card -->
                        <div
                            class="absolute -bottom-6 -left-6 md:-left-10 bg-white/90 backdrop-blur-sm rounded-2xl shadow-xl p-4 border border-neutral-100 flex items-center gap-4 animate-in fade-in slide-in-from-bottom-5 duration-1000 z-20"
                        >
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 rounded-xl bg-[#A67C00]/10 flex items-center justify-center"
                                >
                                    <Shield class="text-[#A67C00] size-5" />
                                </div>
                                <div>
                                    <div
                                        class="font-black text-lg text-neutral-900"
                                    >
                                        TATA
                                    </div>
                                    <div
                                        class="text-[8px] font-bold uppercase tracking-wider text-neutral-500"
                                    >
                                        Brand Trust
                                    </div>
                                </div>
                            </div>
                            <div class="w-px h-8 bg-neutral-200"></div>
                            <div class="flex items-center gap-3">
                                <div
                                    class="w-10 h-10 rounded-xl bg-[#A67C00]/10 flex items-center justify-center"
                                >
                                    <TrendingUp class="text-[#A67C00] size-5" />
                                </div>
                                <div>
                                    <div
                                        class="font-black text-lg text-neutral-900"
                                    >
                                        150+
                                    </div>
                                    <div
                                        class="text-[8px] font-bold uppercase tracking-wider text-neutral-500"
                                    >
                                        Years Legacy
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Scroll Down Indicator (Optional, kept from original) -->
        </section>

        <!-- Solutions Highlight -->

        <section
            class="py-16 bg-gradient-to-br from-[#1B4332] via-[#2D6A4F] to-[#A67C00] relative overflow-hidden"
        >
            <!-- Decorative elements -->
            <div class="absolute inset-0 pointer-events-none">
                <div
                    class="absolute -top-24 -right-24 w-96 h-96 bg-white/10 rounded-full blur-3xl"
                ></div>
                <div
                    class="absolute -bottom-24 -left-24 w-96 h-96 bg-black/20 rounded-full blur-3xl"
                ></div>
            </div>

            <div class="container mx-auto px-4 relative z-10">
                <div class="max-w-6xl mx-auto">
                    <!-- Section Header with Animation -->
                    <div
                        class="text-center mb-12"
                        transition:fade={{ duration: 600 }}
                    >
                        <div class="inline-block">
                            <Badge
                                variant="secondary"
                                class="mb-5 bg-white/20 text-white border-white/30 hover:bg-white/25 transition-all duration-300 px-4 py-1 text-[10px] font-bold uppercase tracking-wider rounded-full"
                            >
                                Quick & Easy
                            </Badge>
                        </div>
                        <h2
                            class="text-xl md:text-2xl lg:text-3xl font-bold text-white"
                        >
                            Calculate your life and health insurance premium in
                            just few steps
                        </h2>
                        <p class="text-white/80 text-sm mt-3 max-w-md mx-auto">
                            Choose your category to get instant premium
                            estimates
                        </p>
                    </div>

                    <!-- Grid Layout: 3 cards per row -->
                    <div
                        class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 md:gap-8 justify-items-center w-full"
                    >
                        {#each products as product, index (product.icon)}
                            <div
                                class="group w-full max-w-[220px] perspective"
                                transition:fly={{
                                    y: 20,
                                    duration: 400,
                                    delay: index * 50,
                                }}
                            >
                                <Link href={product.href} class="block">
                                    <div class="relative">
                                        <!-- Glass Card -->
                                        <div
                                            class="relative rounded-2xl px-6 py-6 text-center cursor-pointer transition-all duration-500 w-full
                    bg-white/10 backdrop-blur-xl border border-white/20
                    shadow-[0_8px_32px_rgba(0,0,0,0.25)]
                    hover:shadow-[0_20px_50px_rgba(0,0,0,0.35)]
                    group-hover:-translate-y-2 group-hover:scale-[1.03]"
                                        >
                                            <!-- Glow Border -->
                                            <div
                                                class="absolute inset-0 rounded-2xl opacity-0 group-hover:opacity-100 transition duration-500 pointer-events-none"
                                            >
                                                <div
                                                    class="absolute inset-0 rounded-2xl border border-[#A67C00]/40 blur-[1px]"
                                                ></div>
                                            </div>

                                            <!-- Inner soft neumorphic layer -->
                                            <div
                                                class="absolute inset-0 rounded-2xl pointer-events-none"
                                                style="box-shadow: inset 1px 1px 4px rgba(255,255,255,0.15), inset -1px -1px 4px rgba(0,0,0,0.2);"
                                            ></div>

                                            <!-- Icon -->
                                            <div class="relative z-10">
                                                <div
                                                    class="w-16 h-16 rounded-2xl mx-auto mb-4 flex items-center justify-center
                            bg-gradient-to-br from-[#A67C00]/30 to-[#1B4332]/20
                            backdrop-blur-md border border-white/20
                            shadow-[inset_0_1px_2px_rgba(255,255,255,0.3)]
                            group-hover:scale-110 transition duration-300"
                                                >
                                                    <img
                                                        src={product.icon}
                                                        class="w-8 h-8 object-contain"
                                                        alt={product.title}
                                                    />
                                                </div>

                                                <!-- Title -->
                                                <p
                                                    class="text-sm md:text-base font-semibold text-white leading-tight
                            group-hover:text-[#FFD166] transition duration-300"
                                                >
                                                    {product.title}
                                                </p>

                                                <!-- Subtitle -->
                                                <p
                                                    class="text-xs md:text-sm text-white/70 mt-1
                            group-hover:text-white/90 transition duration-300"
                                                >
                                                    {product.subtitle}
                                                </p>
                                            </div>

                                            <!-- Bottom glow line -->
                                            <div
                                                class="absolute bottom-0 left-1/2 -translate-x-1/2 w-0 h-[2px]
                        bg-gradient-to-r from-[#A67C00] to-[#1B4332]
                        group-hover:w-12 transition-all duration-400 rounded-full"
                                            ></div>
                                        </div>
                                    </div>
                                </Link>
                            </div>
                        {/each}
                    </div>

                    <!-- Trust indicator -->
                    <div
                        class="flex justify-center items-center gap-6 mt-12 pt-4"
                    >
                        <div class="flex items-center gap-2">
                            <div
                                class="w-1.5 h-1.5 rounded-full bg-[#A67C00]"
                            ></div>
                            <span class="text-[11px] text-white/90"
                                >Free Quote</span
                            >
                        </div>
                        <div class="flex items-center gap-2">
                            <div
                                class="w-1.5 h-1.5 rounded-full bg-[#A67C00]"
                            ></div>
                            <span class="text-[11px] text-white/90"
                                >No Commitment</span
                            >
                        </div>
                        <div class="flex items-center gap-2">
                            <div
                                class="w-1.5 h-1.5 rounded-full bg-[#A67C00]"
                            ></div>
                            <span class="text-[11px] text-white/90"
                                >Expert Advice</span
                            >
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <style>
            .card-wrapper {
                position: relative;
            }

            /* Optional: Add subtle animation on page load */
            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translateY(20px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .group {
                animation: fadeInUp 0.5s ease-out forwards;
                opacity: 0;
            }

            @keyframes scroll {
                0% {
                    transform: translateX(0);
                }
                100% {
                    transform: translateX(calc(-200px * 9));
                }
            }

            .scroll-container {
                display: flex;
                width: calc(200px * 18);
                animation: scroll 30s linear infinite;
            }

            .scroll-container:hover {
                animation-play-state: paused;
            }

            /* Stagger animation delays are handled by Svelte transitions */
        </style>
        <!-- Trust Features -->
        <section
            class="py-20 bg-gradient-to-b from-white to-neutral-50/30 relative overflow-hidden"
        >
            <!-- Decorative background elements -->
            <div class="absolute inset-0 pointer-events-none">
                <div
                    class="absolute top-20 left-10 w-72 h-72 bg-[#1B4332]/5 rounded-full blur-3xl"
                ></div>
                <div
                    class="absolute bottom-20 right-10 w-96 h-96 bg-[#A67C00]/5 rounded-full blur-3xl"
                ></div>
            </div>

            <div class="container mx-auto px-4 relative z-10">
                <!-- Section Header with Animation -->
                <div
                    class="text-center mb-16"
                    transition:fade={{ duration: 600 }}
                >
                    <div class="inline-block">
                        <Badge
                            variant="secondary"
                            class="mb-6 bg-[#A67C00]/10 text-[#A67C00] border-[#A67C00]/20 hover:bg-[#A67C00]/15 transition-all duration-300 px-5 py-1.5 text-[11px] font-bold uppercase tracking-wider rounded-full"
                        >
                            Why Choose Us
                        </Badge>
                    </div>
                    <h2
                        class="text-3xl md:text-4xl font-black mb-4 tracking-tight bg-gradient-to-r from-[#1B4332] to-[#A67C00] bg-clip-text text-transparent"
                    >
                        Trusted by Families Across India
                    </h2>
                    <p
                        class="text-neutral-600 max-w-2xl mx-auto text-base leading-relaxed"
                    >
                        With Tata AIA's legacy of trust and our commitment to
                        excellence, we provide comprehensive financial solutions
                        for every life stage.
                    </p>
                </div>

                <div
                    class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8"
                >
                    {#each [{ icon: Shield, title: 'Certified Tata AIA Advisor', desc: "Authorized and trusted expertise representing India's leading life insurance brand with 150+ years of legacy." }, { icon: TrendingUp, title: 'Personalized Financial Planning', desc: 'Customized protection and savings strategies tailored to your unique life stage and financial goals.' }, { icon: CheckCircle2, title: 'Quick Claim Assistance', desc: 'Dedicated support navigating the claim process ensuring minimal hassle with 99.41% settlement ratio.' }, { icon: HeartPulse, title: 'Local Support & Services', desc: 'Immediate, face-to-face consultation and advisory services whenever you need assistance.' }] as item, index}
                        <div
                            class="group relative"
                            transition:fly={{
                                y: 30,
                                duration: 500,
                                delay: index * 100,
                            }}
                        >
                            <!-- Layered Background Effect -->
                            <div
                                class="absolute inset-0 translate-x-2 translate-y-2 rounded-2xl bg-[#1B4332]/10 blur-sm"
                            ></div>
                            <div
                                class="absolute inset-0 translate-x-1 translate-y-1 rounded-2xl bg-[#A67C00]/10 blur-sm"
                            ></div>

                            <!-- Main Card -->
                            <div
                                class="relative h-full p-6 rounded-2xl text-center
                bg-white/60 backdrop-blur-xl
                border border-white/30
                shadow-[0_8px_32px_rgba(0,0,0,0.15)]
                hover:shadow-[0_12px_40px_rgba(0,0,0,0.25)]
                transition-all duration-500
                hover:-translate-y-2 cursor-pointer"
                            >
                                <!-- Inner Neumorphism -->
                                <div
                                    class="absolute inset-0 rounded-2xl pointer-events-none"
                                    style="box-shadow: inset 4px 4px 10px rgba(0,0,0,0.08),
                                  inset -4px -4px 10px rgba(255,255,255,0.6);"
                                ></div>

                                <div class="relative z-10">
                                    <!-- Icon -->
                                    <div class="mb-5">
                                        <div
                                            class="w-16 h-16 mx-auto rounded-2xl
                            bg-white/40 backdrop-blur-md
                            flex items-center justify-center
                            shadow-[4px_4px_10px_rgba(0,0,0,0.15),_-4px_-4px_10px_rgba(255,255,255,0.6)]
                            group-hover:scale-110 transition-all duration-300"
                                        >
                                            <svelte:component
                                                this={item.icon}
                                                class="text-[#A67C00]"
                                                size={30}
                                                strokeWidth={1.5}
                                            />
                                        </div>
                                    </div>

                                    <!-- Title -->
                                    <h3
                                        class="text-lg font-bold text-neutral-900 mb-3
                        group-hover:text-[#1B4332] transition-colors duration-300"
                                    >
                                        {item.title}
                                    </h3>

                                    <!-- Description -->
                                    <p
                                        class="text-sm text-neutral-600 leading-relaxed"
                                    >
                                        {item.desc}
                                    </p>

                                    <!-- Bottom Gradient Line -->
                                    <div
                                        class="w-10 h-0.5 mx-auto mt-5 rounded-full
                        bg-gradient-to-r from-[#A67C00] to-[#1B4332]
                        opacity-0 group-hover:opacity-100
                        transition-all duration-300 group-hover:w-16"
                                    ></div>
                                </div>
                            </div>
                        </div>
                    {/each}
                </div>

                <!-- Trust Badge Row -->
                <div class="mt-16 pt-8 border-t border-neutral-100">
                    <div
                        class="flex flex-wrap justify-center items-center gap-8 md:gap-12"
                    >
                        <div class="flex items-center gap-2">
                            <div
                                class="w-2 h-2 rounded-full bg-[#A67C00]"
                            ></div>
                            <span class="text-xs font-medium text-neutral-500"
                                >IRDAI Licensed</span
                            >
                        </div>
                        <div class="flex items-center gap-2">
                            <div
                                class="w-2 h-2 rounded-full bg-[#A67C00]"
                            ></div>
                            <span class="text-xs font-medium text-neutral-500"
                                >100% Secure</span
                            >
                        </div>
                        <div class="flex items-center gap-2">
                            <div
                                class="w-2 h-2 rounded-full bg-[#A67C00]"
                            ></div>
                            <span class="text-xs font-medium text-neutral-500"
                                >24/7 Support</span
                            >
                        </div>
                        <div class="flex items-center gap-2">
                            <div
                                class="w-2 h-2 rounded-full bg-[#A67C00]"
                            ></div>
                            <span class="text-xs font-medium text-neutral-500"
                                >PAN India Presence</span
                            >
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Our Associates Section -->
        <section
            class="py-12 bg-white border-y border-neutral-100 overflow-hidden"
        >
            <div class="container mx-auto px-4 py-10 mb-8">
                <div class="text-center">
                    <Badge
                        variant="outline"
                        class="mb-4 border-[#A67C00]/20 text-[#A67C00] uppercase tracking-[0.2em] text-[10px] font-bold px-4 py-1"
                        >Our Trusted Partners</Badge
                    >
                    <h2
                        class="text-2xl md:text-3xl font-black text-neutral-900"
                    >
                        Our Associates
                    </h2>
                </div>
            </div>

            <div class="relative flex overflow-hidden group/associates">
                <div class="scroll-container">
                    {#each [...associates, ...associates] as associate}
                        <div
                            class="w-[200px] flex-shrink-0 px-8 flex items-center justify-center"
                        >
                            <img
                                src={associate.logo}
                                alt={associate.name}
                                class="max-h-18 w-auto object-contain"
                            />
                        </div>
                    {/each}
                </div>

                <!-- Gradient Overlays for smooth edges -->
                <div
                    class="absolute inset-y-0 left-0 w-24 bg-gradient-to-r from-white to-transparent z-10"
                ></div>
                <div
                    class="absolute inset-y-0 right-0 w-24 bg-gradient-to-l from-white to-transparent z-10"
                ></div>
            </div>
        </section>

        <!-- Services -->
        <section
            class="py-24 bg-gradient-to-br from-[#1B4332] via-[#2D6A4F] to-[#A67C00] relative overflow-hidden"
        >
            <!-- Decorative elements -->
            <div class="absolute inset-0 pointer-events-none">
                <div
                    class="absolute top-20 right-10 w-80 h-80 bg-white/10 rounded-full blur-3xl"
                ></div>
                <div
                    class="absolute bottom-20 left-10 w-96 h-96 bg-black/20 rounded-full blur-3xl"
                ></div>
            </div>

            <div class="container mx-auto px-4 relative z-10">
                <div
                    class="text-center mb-20"
                    transition:fade={{ duration: 600 }}
                >
                    <div class="inline-block">
                        <Badge
                            variant="secondary"
                            class="mb-6 bg-white/20 text-white border-white/30 hover:bg-white/25 transition-all duration-300 px-5 py-1.5 text-[11px] font-bold uppercase tracking-wider rounded-full"
                        >
                            Our Services
                        </Badge>
                    </div>
                    <h2
                        class="text-4xl md:text-5xl font-black mb-6 tracking-tight text-white"
                    >
                        Expert Insurance Services
                    </h2>
                    <p
                        class="text-white/80 max-w-2xl mx-auto text-lg leading-relaxed font-medium"
                    >
                        Comprehensive protection and wealth management solutions
                        designed by TATA to give you absolute peace of mind.
                    </p>
                </div>

                <div
                    class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10 lg:gap-12"
                >
                    <!-- CARD 1 -->
                    <div
                        class="group"
                        transition:fly={{ y: 40, duration: 600 }}
                    >
                        <Card
                            class="relative p-[1px] rounded-3xl
            bg-gradient-to-br from-white/40 to-white/10
            backdrop-blur-xl border border-white/20
            shadow-[0_10px_40px_rgba(0,0,0,0.2)]
            hover:shadow-[0_20px_60px_rgba(0,0,0,0.3)]
            transition-all duration-500 hover:-translate-y-3"
                        >
                            <!-- Glass Inner -->
                            <div
                                class="rounded-3xl bg-white/70 backdrop-blur-xl p-6 h-full relative"
                            >
                                <!-- Neumorphism inner effect -->
                                <div
                                    class="absolute inset-0 rounded-3xl pointer-events-none"
                                    style="box-shadow:
                    inset 6px 6px 14px rgba(0,0,0,0.08),
                    inset -6px -6px 14px rgba(255,255,255,0.7);"
                                ></div>

                                <CardHeader class="relative z-10">
                                    <div class="mb-6 flex justify-center">
                                        <div
                                            class="w-16 h-16 rounded-2xl flex items-center justify-center
                            bg-white/40 backdrop-blur-md
                            shadow-[4px_4px_12px_rgba(0,0,0,0.2),_-4px_-4px_12px_rgba(255,255,255,0.7)]
                            group-hover:scale-110 transition"
                                        >
                                            <Shield
                                                class="text-[#A67C00]"
                                                size={32}
                                            />
                                        </div>
                                    </div>

                                    <CardTitle
                                        class="text-xl font-bold text-center text-neutral-900 group-hover:text-[#A67C00] transition"
                                    >
                                        Life Protection
                                    </CardTitle>

                                    <CardDescription
                                        class="text-center text-neutral-600 mt-2"
                                    >
                                        Term and wealth combination plans for
                                        complete financial security.
                                    </CardDescription>
                                </CardHeader>

                                <CardContent class="relative z-10 mt-4">
                                    <ul
                                        class="space-y-3 text-sm text-neutral-700"
                                    >
                                        <li class="flex gap-2 items-center">
                                            <span
                                                class="w-2 h-2 rounded-full bg-[#A67C00]"
                                            ></span>
                                            High Coverage Term Plans
                                        </li>
                                        <li class="flex gap-2 items-center">
                                            <span
                                                class="w-2 h-2 rounded-full bg-[#A67C00]"
                                            ></span>
                                            Critical Illness Solutions
                                        </li>
                                        <li class="flex gap-2 items-center">
                                            <span
                                                class="w-2 h-2 rounded-full bg-[#A67C00]"
                                            ></span>
                                            Retirement Planning
                                        </li>
                                    </ul>

                                    <div
                                        class="mt-6 pt-4 border-t border-white/30 text-center"
                                    >
                                        <a
                                            href="/product/protection"
                                            class="inline-flex items-center gap-2 text-sm font-semibold text-[#A67C00] hover:gap-3 transition"
                                        >
                                            Learn More <ArrowRight size={16} />
                                        </a>
                                    </div>
                                </CardContent>
                            </div>
                        </Card>
                    </div>

                    <!-- CARD 2 -->
                    <div
                        class="group"
                        transition:fly={{ y: 40, duration: 600, delay: 150 }}
                    >
                        <Card
                            class="relative p-[1px] rounded-3xl bg-gradient-to-br from-white/40 to-white/10 backdrop-blur-xl border border-white/20 shadow-[0_10px_40px_rgba(0,0,0,0.2)] hover:shadow-[0_20px_60px_rgba(0,0,0,0.3)] transition-all duration-500 hover:-translate-y-3"
                        >
                            <div
                                class="rounded-3xl bg-white/70 backdrop-blur-xl p-6 h-full relative"
                            >
                                <div
                                    class="absolute inset-0 rounded-3xl pointer-events-none"
                                    style="box-shadow:
                    inset 6px 6px 14px rgba(0,0,0,0.08),
                    inset -6px -6px 14px rgba(255,255,255,0.7);"
                                ></div>

                                <CardHeader class="relative z-10">
                                    <div class="mb-6 flex justify-center">
                                        <div
                                            class="w-16 h-16 rounded-2xl flex items-center justify-center bg-white/40 backdrop-blur-md shadow-md group-hover:scale-110 transition"
                                        >
                                            <Heart
                                                class="text-[#A67C00]"
                                                size={32}
                                            />
                                        </div>
                                    </div>

                                    <CardTitle
                                        class="text-xl font-bold text-center group-hover:text-[#A67C00]"
                                    >
                                        General Health
                                    </CardTitle>

                                    <CardDescription
                                        class="text-center text-neutral-600 mt-2"
                                    >
                                        Comprehensive health coverage for your
                                        family.
                                    </CardDescription>
                                </CardHeader>

                                <CardContent class="relative z-10 mt-4">
                                    <ul
                                        class="space-y-3 text-sm text-neutral-700"
                                    >
                                        <li class="flex gap-2 items-center">
                                            <span class="dot"></span> Vehicle Insurance
                                        </li>
                                        <li class="flex gap-2 items-center">
                                            <span class="dot"></span> Travel Plans
                                        </li>
                                        <li class="flex gap-2 items-center">
                                            <span class="dot"></span> Wellness Benefits
                                        </li>
                                    </ul>

                                    <div
                                        class="mt-6 pt-4 border-t border-white/30 text-center"
                                    >
                                        <a
                                            href="/product/health"
                                            class="inline-flex items-center gap-2 text-[#A67C00] font-semibold"
                                        >
                                            Learn More <ArrowRight size={16} />
                                        </a>
                                    </div>
                                </CardContent>
                            </div>
                        </Card>
                    </div>

                    <!-- CARD 3 -->
                    <div
                        class="group"
                        transition:fly={{ y: 40, duration: 600, delay: 300 }}
                    >
                        <Card
                            class="relative p-[1px] rounded-3xl bg-gradient-to-br from-white/40 to-white/10 backdrop-blur-xl border border-white/20 shadow-[0_10px_40px_rgba(0,0,0,0.2)] hover:shadow-[0_20px_60px_rgba(0,0,0,0.3)] transition-all duration-500 hover:-translate-y-3"
                        >
                            <div
                                class="rounded-3xl bg-white/70 backdrop-blur-xl p-6 h-full relative"
                            >
                                <div
                                    class="absolute inset-0 rounded-3xl pointer-events-none"
                                    style="box-shadow:
                    inset 6px 6px 14px rgba(0,0,0,0.08),
                    inset -6px -6px 14px rgba(255,255,255,0.7);"
                                ></div>

                                <CardHeader class="relative z-10">
                                    <div class="mb-6 flex justify-center">
                                        <div
                                            class="w-16 h-16 rounded-2xl flex items-center justify-center bg-white/40 backdrop-blur-md shadow-md group-hover:scale-110 transition"
                                        >
                                            <TrendingUp
                                                class="text-[#A67C00]"
                                                size={32}
                                            />
                                        </div>
                                    </div>

                                    <CardTitle
                                        class="text-xl font-bold text-center group-hover:text-[#A67C00]"
                                    >
                                        Wealth Growth
                                    </CardTitle>

                                    <CardDescription
                                        class="text-center text-neutral-600 mt-2"
                                    >
                                        Secure long-term investment and wealth
                                        strategies.
                                    </CardDescription>
                                </CardHeader>

                                <CardContent class="relative z-10 mt-4">
                                    <ul
                                        class="space-y-3 text-sm text-neutral-700"
                                    >
                                        <li class="flex gap-2 items-center">
                                            <span class="dot"></span> Mutual Funds
                                        </li>
                                        <li class="flex gap-2 items-center">
                                            <span class="dot"></span> Advisory
                                        </li>
                                        <li class="flex gap-2 items-center">
                                            <span class="dot"></span> Returns Planning
                                        </li>
                                    </ul>

                                    <div
                                        class="mt-6 pt-4 border-t border-white/30 text-center"
                                    >
                                        <a
                                            href="/product/wealth"
                                            class="inline-flex items-center gap-2 text-[#A67C00] font-semibold"
                                        >
                                            Learn More <ArrowRight size={16} />
                                        </a>
                                    </div>
                                </CardContent>
                            </div>
                        </Card>
                    </div>
                </div>
            </div>
        </section>

        <!-- Customer Reviews Section -->
        <!-- Customer Reviews Section -->
        {#if customer_reviews.length > 0}
            <section
                class="py-24 bg-gradient-to-b from-white to-neutral-50/50 relative overflow-hidden"
            >
                <!-- Decorative elements -->
                <div class="absolute inset-0 pointer-events-none">
                    <div
                        class="absolute top-40 right-20 w-80 h-80 bg-[#A67C00]/5 rounded-full blur-3xl"
                    ></div>
                    <div
                        class="absolute bottom-20 left-10 w-72 h-72 bg-[#1B4332]/5 rounded-full blur-3xl"
                    ></div>
                </div>

                <div class="container mx-auto px-4 relative z-10">
                    <!-- Section Header with Animation -->
                    <div
                        class="flex flex-col md:flex-row items-center justify-between mb-12 md:mb-16"
                        transition:fade={{ duration: 600 }}
                    >
                        <div class="text-center md:text-left mb-6 md:mb-0">
                            <div class="inline-block">
                                <Badge
                                    variant="secondary"
                                    class="mb-4 bg-[#A67C00]/10 text-[#A67C00] border-[#A67C00]/20 hover:bg-[#A67C00]/15 transition-all duration-300 px-4 py-1.5 text-[10px] font-bold uppercase tracking-wider rounded-full"
                                >
                                    <span
                                        class="inline-block w-1.5 h-1.5 rounded-full bg-[#A67C00] mr-2"
                                    ></span>
                                    Testimonials
                                </Badge>
                            </div>
                            <h2
                                class="text-3xl md:text-5xl font-black text-neutral-900 tracking-tight"
                            >
                                What Our <span
                                    class="bg-gradient-to-r from-[#1B4332] to-[#A67C00] bg-clip-text text-transparent"
                                    >Clients Say</span
                                >
                            </h2>
                            <p class="text-neutral-500 mt-3 max-w-md">
                                Real stories from families we've helped protect
                            </p>
                        </div>
                        <div class="flex gap-3">
                            <button
                                onclick={() => scroll(reviewsScroll, 'left')}
                                class="size-11 rounded-full border-2 border-neutral-200 flex items-center justify-center hover:bg-[#A67C00] hover:border-[#A67C00] transition-all duration-300 text-neutral-400 hover:text-white group"
                            >
                                <ChevronLeft
                                    size={20}
                                    class="group-hover:-translate-x-0.5 transition-transform duration-300"
                                />
                            </button>
                            <button
                                onclick={() => scroll(reviewsScroll, 'right')}
                                class="size-11 rounded-full border-2 border-neutral-200 flex items-center justify-center hover:bg-[#A67C00] hover:border-[#A67C00] transition-all duration-300 text-neutral-400 hover:text-white group"
                            >
                                <ChevronRight
                                    size={20}
                                    class="group-hover:translate-x-0.5 transition-transform duration-300"
                                />
                            </button>
                        </div>
                    </div>

                    <!-- Reviews Carousel -->
                    <div
                        bind:this={reviewsScroll}
                        class="flex overflow-x-auto pb-8 gap-6 snap-x snap-mandatory scrollbar-none px-4 -mx-4"
                        style="scrollbar-width: none; -ms-overflow-style: none;"
                    >
                        {#each customer_reviews as review, idx (review.id ?? idx)}
                            <div
                                class="min-w-[300px] md:min-w-[380px] lg:min-w-[420px] snap-center"
                                transition:fly={{
                                    y: 30,
                                    duration: 500,
                                    delay: idx * 100,
                                }}
                            >
                                <div
                                    class="relative p-6 md:p-8 rounded-2xl md:rounded-3xl bg-white border border-neutral-100 shadow-lg hover:shadow-2xl transition-all duration-500 group overflow-hidden h-full flex flex-col hover:-translate-y-2 hover:border-[#A67C00]/30"
                                >
                                    <!-- Gradient background on hover -->
                                    <div
                                        class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none"
                                    >
                                        <div
                                            class="absolute inset-0 bg-gradient-to-br from-[#A67C00]/5 via-transparent to-[#1B4332]/5 rounded-2xl"
                                        ></div>
                                    </div>

                                    <!-- Decorative quote icon -->
                                    <div
                                        class="absolute -top-3 -right-3 opacity-5 group-hover:opacity-10 transition-opacity duration-500"
                                    >
                                        <svg
                                            width="60"
                                            height="60"
                                            viewBox="0 0 24 24"
                                            fill="currentColor"
                                            class="text-[#A67C00]"
                                        >
                                            <path
                                                d="M10,11H6.5c-0.8,0-1.5-0.7-1.5-1.5V7c0-0.8,0.7-1.5,1.5-1.5H10c0.8,0,1.5,0.7,1.5,1.5v2.5 C11.5,10.3,10.8,11,10,11z M10,11v5c0,0.8-0.7,1.5-1.5,1.5H7c-0.8,0-1.5-0.7-1.5-1.5v-2.5"
                                            />
                                            <path
                                                d="M18,11h-3.5c-0.8,0-1.5-0.7-1.5-1.5V7c0-0.8,0.7-1.5,1.5-1.5H18c0.8,0,1.5,0.7,1.5,1.5v2.5 C19.5,10.3,18.8,11,18,11z M18,11v5c0,0.8-0.7,1.5-1.5,1.5H15c-0.8,0-1.5-0.7-1.5-1.5v-2.5"
                                            />
                                        </svg>
                                    </div>

                                    <div
                                        class="relative z-10 flex flex-col h-full"
                                    >
                                        <!-- Star Rating -->
                                        <div class="flex gap-1 mb-5">
                                            {#each Array(5) as _, i}
                                                <Star
                                                    size={16}
                                                    class="text-[#A67C00] fill-[#A67C00] transition-all duration-300 group-hover:scale-110"
                                                    style="transition-delay: {i *
                                                        50}ms"
                                                />
                                            {/each}
                                        </div>

                                        <!-- Review Text -->
                                        <p
                                            class="text-neutral-600 text-base md:text-lg leading-relaxed mb-6 font-medium flex-1 line-clamp-4"
                                        >
                                            "{review.text}"
                                        </p>

                                        <!-- Customer Info -->
                                        <div
                                            class="flex items-center gap-4 mt-auto pt-4 border-t border-neutral-100 group-hover:border-[#A67C00]/20 transition-colors duration-300"
                                        >
                                            {#if review.photo}
                                                <div class="relative">
                                                    <div
                                                        class="size-12 rounded-full overflow-hidden ring-2 ring-[#A67C00]/20 group-hover:ring-[#A67C00]/40 transition-all duration-300"
                                                    >
                                                        <img
                                                            src={review.photo}
                                                            alt={review.name}
                                                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500"
                                                        />
                                                    </div>
                                                </div>
                                            {:else}
                                                <div class="relative">
                                                    <div
                                                        class="size-12 rounded-full bg-gradient-to-br from-[#A67C00]/10 to-[#1B4332]/5 flex items-center justify-center text-[#A67C00] font-bold text-lg ring-2 ring-[#A67C00]/20 group-hover:ring-[#A67C00]/40 transition-all duration-300"
                                                    >
                                                        {review.name
                                                            .charAt(0)
                                                            .toUpperCase()}
                                                    </div>
                                                </div>
                                            {/if}
                                            <div>
                                                <h4
                                                    class="font-bold text-neutral-900 leading-tight mb-0.5 group-hover:text-[#1B4332] transition-colors duration-300"
                                                >
                                                    {review.name}
                                                </h4>
                                                <div
                                                    class="flex items-center gap-1.5"
                                                >
                                                    <span
                                                        class="text-[9px] md:text-[10px] text-[#A67C00] font-black uppercase tracking-wider"
                                                        >Verified</span
                                                    >
                                                    <span
                                                        class="w-1 h-1 rounded-full bg-[#A67C00]/40"
                                                    ></span>
                                                    <span
                                                        class="text-[9px] md:text-[10px] text-neutral-400 font-medium uppercase tracking-wider"
                                                        >Success Story</span
                                                    >
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Animated indicator line -->
                                    <div
                                        class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-[#A67C00] via-[#1B4332] to-transparent transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left"
                                    ></div>
                                </div>
                            </div>
                        {/each}
                    </div>

                    <!-- View More Button -->
                    <div
                        class="flex items-center justify-center mt-12"
                        transition:fade={{ duration: 600, delay: 300 }}
                    >
                        <Link
                            href="/reviews"
                            class="group inline-flex items-center gap-2 px-8 py-3.5 bg-gradient-to-r from-[#1B4332] to-[#1B4332] hover:from-[#A67C00] hover:to-[#A67C00] text-white rounded-full font-bold transition-all duration-300 transform hover:-translate-y-1 shadow-lg hover:shadow-xl"
                        >
                            <span>View All Testimonials</span>
                            <ArrowRight
                                size={18}
                                class="group-hover:translate-x-1 transition-transform duration-300"
                            />
                        </Link>
                    </div>

                    <!-- Trust indicators -->
                    <div
                        class="flex flex-wrap justify-center items-center gap-6 md:gap-8 mt-12 pt-6 border-t border-neutral-100"
                    >
                        <div class="flex items-center gap-2">
                            <div
                                class="w-2 h-2 rounded-full bg-[#A67C00]"
                            ></div>
                            <span class="text-xs text-neutral-500"
                                >100% Real Reviews</span
                            >
                        </div>
                        <div class="flex items-center gap-2">
                            <div
                                class="w-2 h-2 rounded-full bg-[#A67C00]"
                            ></div>
                            <span class="text-xs text-neutral-500"
                                >Verified Customers</span
                            >
                        </div>
                        <div class="flex items-center gap-2">
                            <div
                                class="w-2 h-2 rounded-full bg-[#A67C00]"
                            ></div>
                            <span class="text-xs text-neutral-500"
                                >Authentic Experiences</span
                            >
                        </div>
                    </div>
                </div>
            </section>
        {/if}

        <!-- About Us Preview -->
        <section
            class="py-24 bg-gradient-to-br from-[#1B4332] via-[#2D6A4F] to-[#A67C00] relative overflow-hidden"
        >
            <!-- Decorative elements -->
            <div class="absolute inset-0 pointer-events-none">
                <div
                    class="absolute top-20 right-10 w-80 h-80 bg-white/10 rounded-full blur-3xl"
                ></div>
                <div
                    class="absolute bottom-20 left-10 w-96 h-96 bg-black/20 rounded-full blur-3xl"
                ></div>
            </div>

            <div class="container mx-auto px-4 relative z-10">
                <!-- Main Row: Image + Text Content -->
                <div
                    class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center"
                >
                    <!-- Left Column: Image -->
                    <div class="relative">
                        <div
                            class="aspect-4/3 md:aspect-square rounded-[2.5rem] overflow-hidden shadow-2xl relative z-10 group"
                        >
                            <img
                                src="https://img.freepik.com/free-photo/business-agreement-handshake-hand-gesture_53876-130006.jpg?semt=ais_hybrid&w=740&q=80"
                                alt="Professional Consultation"
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-1000"
                            />
                            <div
                                class="absolute inset-0 bg-gradient-to-tr from-black/30 to-transparent mix-blend-multiply"
                            ></div>
                        </div>
                        <!-- Floating Stats Card -->
                        <div
                            class="absolute -bottom-6 -left-6 md:-left-10 bg-white/95 backdrop-blur-sm rounded-2xl shadow-2xl p-5 z-20 border border-white/30"
                        >
                            <div class="flex items-center gap-4">
                                <div
                                    class="size-14 rounded-full flex items-center justify-center"
                                    style="background: linear-gradient(135deg, #1B4332, #A67C00); color: white;"
                                >
                                    <TrendingUp size={28} />
                                </div>
                                <div>
                                    <p
                                        class="text-3xl font-black text-neutral-900 leading-none mb-0.5"
                                    >
                                        10+
                                    </p>
                                    <p
                                        class="text-[9px] font-bold uppercase tracking-widest text-neutral-500"
                                    >
                                        Years Experience
                                    </p>
                                    <p
                                        class="text-[10px] font-bold text-[#A67C00] uppercase tracking-wider mt-1"
                                    >
                                        TATA AIA
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Text Content -->
                    <div class="lg:pl-8 text-left">
                        <Badge
                            class="mb-6 font-bold uppercase tracking-widest text-[10px] bg-white/20 text-white border-white/30 hover:bg-white/25 transition-all duration-300 px-4 py-1.5 rounded-full inline-flex items-center gap-2"
                        >
                            <span class="w-1.5 h-1.5 rounded-full bg-[#A67C00]"
                            ></span>
                            About Sampatti Path
                        </Badge>
                        <h2
                            class="text-3xl md:text-4xl lg:text-5xl font-black mb-6 tracking-tight leading-[1.2] text-white"
                        >
                            Guiding your financial journey with <span
                                class="text-[#A67C00]">Tata's legacy</span
                            > of trust.
                        </h2>
                        <div
                            class="space-y-5 text-white/80 text-base md:text-lg leading-relaxed mb-8"
                        >
                            <p>
                                Sampatti Path is your dedicated insurance
                                advisor and financial planner. As certified
                                advisors for Tata AIA, we bring India's most
                                trusted life insurance solutions directly to
                                your doorstep.
                            </p>
                        </div>
                        <Button
                            size="lg"
                            class="rounded-xl px-8 h-12 bg-white hover:bg-white/90 text-[#1B4332] font-bold text-sm shadow-xl hover:shadow-2xl transition-all duration-300 group"
                            asChild
                        >
                            <a
                                class="scroll-smooth flex items-center gap-2"
                                href="#enquiry-form"
                            >
                                Schedule a Meeting
                                <ArrowRight
                                    class="size-4 group-hover:translate-x-1 transition-transform duration-300"
                                />
                            </a>
                        </Button>
                    </div>
                </div>

                <!-- Three Feature Cards Row -->
                <div
                    class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-20 pt-8 border-t border-white/20"
                >
                    <!-- Card 1 - Life Insurance Solutions -->
                    <div
                        class="group p-6 rounded-2xl bg-white/10 backdrop-blur-sm border border-white/20 hover:bg-white/20 transition-all duration-300 hover:-translate-y-1"
                    >
                        <div class="mb-4">
                            <div
                                class="w-12 h-12 rounded-xl bg-[#A67C00]/30 flex items-center justify-center group-hover:scale-110 transition-transform duration-300"
                            >
                                <Shield class="text-white size-6" />
                            </div>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3">
                            Life Insurance Solutions
                        </h3>
                        <p class="text-white/70 text-sm leading-relaxed">
                            Sampatti Path is your dedicated insurance advisor
                            and financial advisor for Tata AIA. We bring India's
                            most trusted life insurance solutions directly to
                            your doorstep.
                        </p>
                    </div>

                    <!-- Card 2 - Wealth Management -->
                    <div
                        class="group p-6 rounded-2xl bg-white/10 backdrop-blur-sm border border-white/20 hover:bg-white/20 transition-all duration-300 hover:-translate-y-1"
                    >
                        <div class="mb-4">
                            <div
                                class="w-12 h-12 rounded-xl bg-[#A67C00]/30 flex items-center justify-center group-hover:scale-110 transition-transform duration-300"
                            >
                                <TrendingUp class="text-white size-6" />
                            </div>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3">
                            Wealth Management
                        </h3>
                        <p class="text-white/70 text-sm leading-relaxed">
                            Sampatti Path is your experienced insurance advisor
                            and wealth management expert. We bring India's most
                            trusted life insurance solutions directly to your
                            doorstep.
                        </p>
                    </div>

                    <!-- Card 3 - Retirement Planning -->
                    <div
                        class="group p-6 rounded-2xl bg-white/10 backdrop-blur-sm border border-white/20 hover:bg-white/20 transition-all duration-300 hover:-translate-y-1"
                    >
                        <div class="mb-4">
                            <div
                                class="w-12 h-12 rounded-xl bg-[#A67C00]/30 flex items-center justify-center group-hover:scale-110 transition-transform duration-300"
                            >
                                <HeartPulse class="text-white size-6" />
                            </div>
                        </div>
                        <h3 class="text-xl font-bold text-white mb-3">
                            Retirement Planning
                        </h3>
                        <p class="text-white/70 text-sm leading-relaxed">
                            Sampatti Path is your certified insurance advisor
                            and financial planner for Tata AIA. We bring India's
                            most trusted life insurance solutions directly to
                            your doorstep.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Rewards & Recognition Section -->
        {#if rewards.length > 0}
            <section class="py-24 bg-neutral-50">
                <div class="container mx-auto px-4">
                    <div class="flex items-center justify-between mb-12">
                        <div class="text-left">
                            <Badge
                                variant="secondary"
                                class="mb-6 bg-yellow-400/10 text-yellow-700 border-yellow-400/20 px-4 py-1 uppercase tracking-widest text-[10px] font-bold"
                                >Excellence</Badge
                            >
                            <h2
                                class="text-4xl md:text-5xl font-black text-neutral-900 tracking-tight"
                            >
                                Reward & <span class="text-yellow-600"
                                    >Recognition</span
                                >
                            </h2>
                        </div>
                        <div class="hidden md:flex gap-2">
                            <button
                                onclick={() => scroll(rewardsScroll, 'left')}
                                class="size-12 rounded-full border border-white/20 flex items-center justify-center hover:bg-white transition-colors text-neutral-400 hover:text-yellow-600"
                            >
                                <ChevronLeft size={24} />
                            </button>
                            <button
                                onclick={() => scroll(rewardsScroll, 'right')}
                                class="size-12 rounded-full border border-white/20 flex items-center justify-center hover:bg-white transition-colors text-neutral-400 hover:text-yellow-600"
                            >
                                <ChevronRight size={24} />
                            </button>
                        </div>
                    </div>

                    <div
                        bind:this={rewardsScroll}
                        class="flex overflow-x-auto pb-12 gap-8 snap-x snap-mandatory scrollbar-none px-4 -mx-4"
                    >
                        {#each rewards as reward}
                            <div
                                class="min-w-[300px] md:min-w-[400px] snap-center"
                            >
                                <div
                                    class="group relative bg-white rounded-[2.5rem] border border-neutral-100 shadow-sm hover:shadow-2xl transition-all duration-500 overflow-hidden flex flex-col h-full"
                                >
                                    {#if reward.link}
                                        <a
                                            href={reward.link}
                                            target="_blank"
                                            class="absolute inset-0 z-10"
                                            aria-label="View reward detail"
                                        ></a>
                                    {/if}
                                    {#if reward.photo}
                                        <a
                                            href={reward.photo}
                                            target="_blank"
                                            class="relative z-20 block aspect-video overflow-hidden"
                                        >
                                            <img
                                                src={reward.photo}
                                                alt="Reward"
                                                class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-1000"
                                            />
                                            <div
                                                class="absolute inset-0 bg-linear-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity"
                                            ></div>
                                            <div
                                                class="absolute bottom-4 left-4 bg-yellow-400 text-black px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-tighter transform translate-y-10 group-hover:translate-y-0 transition-transform"
                                            >
                                                Achievement
                                            </div>
                                        </a>
                                    {/if}

                                    <div class="p-8 flex-1 flex flex-col">
                                        <div
                                            class="flex items-center justify-between mb-4"
                                        >
                                            <div
                                                class="size-10 rounded-2xl bg-yellow-400/10 flex items-center justify-center text-yellow-600"
                                            >
                                                <Trophy size={20} />
                                            </div>
                                            <div
                                                class="size-8 rounded-full border border-neutral-100 flex items-center justify-center text-neutral-300 group-hover:text-brand group-hover:border-brand/20 transition-all"
                                            >
                                                <ArrowRight size={14} />
                                            </div>
                                        </div>

                                        <h3
                                            class="text-xl font-black text-neutral-900 mb-4 line-clamp-2 leading-tight"
                                        >
                                            Recognition Award
                                        </h3>

                                        <p
                                            class="text-neutral-500 text-sm leading-relaxed font-medium mb-6 line-clamp-4 flex-1"
                                        >
                                            {@html reward.text.replace(
                                                /(https?:\/\/[^\s]+)/g,
                                                '<a href="$1" target="_blank" class="text-blue-600 hover:underline inline-flex items-center gap-1">$1</a>',
                                            )}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        {/each}
                    </div>
                    <div class="flex items-center justify-center mt-12">
                        <Link
                            href="/rewards"
                            class="group inline-flex items-center gap-2 px-8 py-3.5 bg-gradient-to-r from-[#1B4332] to-[#1B4332] hover:from-[#A67C00] hover:to-[#A67C00] text-white rounded-full font-bold transition-all duration-300 transform hover:-translate-y-1 shadow-lg hover:shadow-xl"
                        >
                            <span>View More</span>
                            <ArrowRight
                                size={18}
                                class="group-hover:translate-x-1 transition-transform duration-300"
                            />
                        </Link>
                    </div>
                </div>
            </section>
        {/if}

        <!-- Enquiry Form -->
        <section
            class="py-24 bg-gradient-to-br from-[#1B4332] via-[#2D6A4F] to-[#A67C00] relative overflow-hidden"
        >
            <!-- Background Pattern Overlay -->
            <div class="absolute inset-0 z-0 opacity-10">
                <div
                    class="absolute inset-0"
                    style="background-image: radial-gradient(circle at 25% 40%, rgba(166, 124, 0, 0.15) 0%, transparent 50%);"
                ></div>
                <div
                    class="absolute inset-0"
                    style="background-image: radial-gradient(circle at 75% 60%, rgba(166, 124, 0, 0.1) 0%, transparent 60%);"
                ></div>
            </div>

            <!-- Subtle gold accent lines -->
            <div
                class="absolute top-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-[#A67C00]/30 to-transparent"
            ></div>
            <div
                class="absolute bottom-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-[#A67C00]/30 to-transparent"
            ></div>

            <div class="container mx-auto px-4 relative z-10 text-white">
                <div
                    class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center"
                >
                    <!-- Left Content -->
                    <div class="max-w-xl text-left">
                        <div
                            class="inline-flex items-center rounded-full border border-[#A67C00]/40 bg-[#A67C00]/20 backdrop-blur-sm px-4 py-1.5 text-[10px] font-bold uppercase tracking-widest text-[#FFD700] mb-6 shadow-lg"
                        >
                            Expert Advisory
                        </div>
                        <h2
                            class="text-4xl md:text-5xl font-black mb-6 leading-[1.15] tracking-tight text-white drop-shadow-lg"
                        >
                            Protect what matters most, starting today.
                        </h2>
                        <p
                            class="text-white/80 text-lg mb-10 leading-relaxed font-medium"
                        >
                            Speak directly with a certified Tata AIA advisor.
                            Get customized quotes and unbiased recommendations
                            tailored for your family's future.
                        </p>

                        <!-- Two cards in a single row -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <!-- Card 1: Maximized Returns -->
                            <div
                                class="bg-black/20 backdrop-blur-md rounded-2xl p-5 border border-[#A67C00]/30 hover:border-[#A67C00] hover:bg-black/30 transition-all duration-300 shadow-xl"
                            >
                                <div
                                    class="size-12 rounded-xl bg-[#A67C00]/30 flex items-center justify-center mb-4"
                                >
                                    <svg
                                        class="text-[#FFD700] size-6"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                        xmlns="http://www.w3.org/2000/svg"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"
                                        ></path>
                                    </svg>
                                </div>
                                <h4 class="text-lg font-bold mb-2 text-white">
                                    Maximized Returns
                                </h4>
                                <p
                                    class="text-sm text-white/70 leading-relaxed"
                                >
                                    Tax-free guaranteed returns under Section
                                    10(10D) & 80C.
                                </p>
                            </div>

                            <!-- Card 2: Claim Settlement Ratio -->
                            <div
                                class="bg-black/20 backdrop-blur-md rounded-2xl p-5 border border-[#A67C00]/30 hover:border-[#A67C00] hover:bg-black/30 transition-all duration-300 shadow-xl"
                            >
                                <div
                                    class="size-12 rounded-xl bg-[#A67C00]/30 flex items-center justify-center mb-4"
                                >
                                    <svg
                                        class="text-[#FFD700] size-6"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                        xmlns="http://www.w3.org/2000/svg"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"
                                        ></path>
                                    </svg>
                                </div>
                                <h4 class="text-lg font-bold mb-2 text-white">
                                    Claim Settlement Ratio <span
                                        class="whitespace-nowrap">99.41%</span
                                    >
                                </h4>
                                <p
                                    class="text-sm text-white/70 leading-relaxed"
                                >
                                    in Financial Year 2025-26. Industry-leading
                                    settlement ratio provides unmatched peace of
                                    mind.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Right Form -->
                    <div
                        id="enquiry-form"
                        class="bg-black/20 backdrop-blur-md rounded-2xl border border-[#A67C00]/30 p-6 md:p-8 shadow-2xl"
                    >
                        <h3 class="text-2xl font-bold mb-2 text-white">
                            Inquiry Form
                        </h3>
                        <p class="text-white/70 text-sm mb-6">
                            Fill out the details below and our advisor will
                            contact you shortly.
                        </p>

                        <!-- Form Fields -->
                        <form class="space-y-5">
                            <div>
                                <label
                                    class="block text-sm font-medium mb-1 text-white/90"
                                    >Full Name</label
                                >
                                <input
                                    type="text"
                                    placeholder="Enter your name"
                                    class="w-full px-4 py-3 rounded-xl bg-black/40 border border-[#A67C00]/30 text-white placeholder:text-white/40 focus:outline-none focus:border-[#A67C00] focus:ring-1 focus:ring-[#A67C00] transition-all"
                                />
                            </div>
                            <div>
                                <label
                                    class="block text-sm font-medium mb-1 text-white/90"
                                    >Phone Number</label
                                >
                                <div class="flex gap-2">
                                    <div
                                        class="flex items-center px-3 py-3 rounded-xl bg-black/40 border border-[#A67C00]/30 text-white/80 text-sm"
                                    >
                                        +91
                                    </div>
                                    <input
                                        type="tel"
                                        placeholder="00000 00000"
                                        class="flex-1 px-4 py-3 rounded-xl bg-black/40 border border-[#A67C00]/30 text-white placeholder:text-white/40 focus:outline-none focus:border-[#A67C00] focus:ring-1 focus:ring-[#A67C00] transition-all"
                                    />
                                </div>
                            </div>
                            <div>
                                <label
                                    class="block text-sm font-medium mb-1 text-white/90"
                                    >Email Address</label
                                >
                                <input
                                    type="email"
                                    placeholder="name@email.com"
                                    class="w-full px-4 py-3 rounded-xl bg-black/40 border border-[#A67C00]/30 text-white placeholder:text-white/40 focus:outline-none focus:border-[#A67C00] focus:ring-1 focus:ring-[#A67C00] transition-all"
                                />
                            </div>
                            <div>
                                <label
                                    class="block text-sm font-medium mb-1 text-white/90"
                                    >Your Message</label
                                >
                                <textarea
                                    rows="3"
                                    placeholder="How can we help you plan your future?..."
                                    class="w-full px-4 py-3 rounded-xl bg-black/40 border border-[#A67C00]/30 text-white placeholder:text-white/40 focus:outline-none focus:border-[#A67C00] focus:ring-1 focus:ring-[#A67C00] transition-all"
                                ></textarea>
                            </div>
                            <button
                                type="submit"
                                class="w-full bg-gradient-to-r from-[#A67C00] to-[#D4A000] hover:from-[#8a6600] hover:to-[#B89000] text-white font-bold py-3 rounded-xl transition-all duration-200 transform hover:scale-[1.02] shadow-lg"
                            >
                                Speak to an Advisor
                            </button>
                            <p class="text-center text-white/40 text-xs mt-4">
                                By submitting, you agree to our <a
                                    href="#"
                                    class="text-[#FFD700] hover:underline"
                                    >Terms</a
                                >
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>
</GuestLayout>
