<script lang="ts">
    import { MessageSquare, Check, Clock, Award, Shield as ShieldIcon } from 'lucide-svelte';
    import Mail from 'lucide-svelte/icons/mail';
    import MapPin from 'lucide-svelte/icons/map-pin';
    import Phone from 'lucide-svelte/icons/phone';
    import ArrowRight from 'lucide-svelte/icons/arrow-right';
    import AppHead from '@/components/AppHead.svelte';
    import ContactForm from '@/components/ContactForm.svelte';
    import { Badge } from '@/components/ui/badge';
    import { Separator } from '@/components/ui/separator';
    import GuestLayout from '@/layouts/GuestLayout.svelte';
    import { fade, fly } from 'svelte/transition';

    const contacts = [
       
        {
            icon: Phone,
            label: 'Call & Whatsapp Support',
            value: '+917987407633',
            desc: 'Immediate response to queries',
            href: 'tel:+917987407633',
            color: 'text-[#A67C00]',
            bg: 'bg-[#A67C00]/10',
        },
        {
            icon: MessageSquare,
            label: 'Quick WhatsApp',
            value: '+917987407633',
            desc: 'Immediate response to queries',
            href: 'https://wa.me/919993538641',
            color: 'text-[#A67C00]',
            bg: 'bg-[#A67C00]/10',
        },
        {
            icon: Mail,
            label: 'Email Official',
            value: 'licindia2366@gmail.com',
            desc: 'Formal inquiries & proposals',
            href: 'mailto:licindia2366@gmail.com',
            color: 'text-[#A67C00]',
            bg: 'bg-[#A67C00]/10',
        },
        {
            icon: MapPin,
            label: 'Visit Office',
            value: 'Sampatti Path,',
            desc: 'Sirsha Gate Bhilai 3,',
            desc2: '490021 Bhilai, Chhattisgarh, India',
            href: 'https://maps.app.goo.gl/5MwbvTin5kknNDhW7',
            color: 'text-[#1B4332]',
            bg: 'bg-[#1B4332]/5',
        },
    ];
</script>

<AppHead title="Contact">
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin="anonymous"
    />
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    />
</AppHead>

<GuestLayout>
    <div class="py-16 md:py-24 lg:py-32 bg-gradient-to-b from-white via-white to-neutral-50/50 min-h-screen font-sans text-neutral-900 relative overflow-hidden">
        <!-- Decorative Background Elements -->
        <div class="absolute inset-0 pointer-events-none">
            <div class="absolute top-20 left-10 w-72 h-72 bg-[#A67C00]/5 rounded-full blur-3xl"></div>
            <div class="absolute bottom-20 right-10 w-96 h-96 bg-[#1B4332]/5 rounded-full blur-3xl"></div>
            <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-gradient-to-r from-[#A67C00]/3 to-[#1B4332]/3 rounded-full blur-3xl"></div>
        </div>

        <div class="container mx-auto px-4 relative z-10">
            <!-- Hero Section -->
            <div class="flex flex-col lg:flex-row gap-12 lg:gap-20 items-center justify-between mb-20 lg:mb-28">
                <div class="max-w-2xl text-center lg:text-left" transition:fly={{ y: 30, duration: 600 }}>
                    <div class="inline-block mb-6">
                        <Badge
                            variant="secondary"
                            class="bg-[#A67C00]/10 text-[#A67C00] border-[#A67C00]/20 hover:bg-[#A67C00]/15 transition-all duration-300 px-5 py-1.5 text-[11px] font-bold uppercase tracking-wider rounded-full"
                        >
                            <span class="inline-block w-1.5 h-1.5 rounded-full bg-[#A67C00] mr-2 animate-pulse"></span>
                            Connect with us
                        </Badge>
                    </div>
                    <h1 class="text-4xl md:text-6xl lg:text-7xl font-black tracking-tight mb-6 leading-[1.1]">
                        Let's discuss <br />
                        <span class="bg-gradient-to-r from-[#1B4332] to-[#A67C00] bg-clip-text text-transparent">your financial safety.</span>
                    </h1>
                    <p class="text-lg md:text-xl text-neutral-600 max-w-xl leading-relaxed mx-auto lg:mx-0">
                        Have questions about TATA AIA policies or need a personalized quote? Our expert advisors are ready to help you.
                    </p>
                    
                    <!-- Quick Stats -->
                    <div class="flex flex-wrap justify-center lg:justify-start gap-6 mt-8 pt-4">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-lg bg-[#A67C00]/10 flex items-center justify-center">
                                <Clock size={14} class="text-[#A67C00]" />
                            </div>
                            <span class="text-xs text-neutral-500">Response within 24hrs</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-lg bg-[#A67C00]/10 flex items-center justify-center">
                                <Award size={14} class="text-[#A67C00]" />
                            </div>
                            <span class="text-xs text-neutral-500">Certified Experts</span>
                        </div>
                    </div>
                </div>
                
                <div class="relative w-full lg:max-w-[500px]" transition:fly={{ y: 30, duration: 600, delay: 150 }}>
                    <div class="absolute inset-0 bg-gradient-to-br from-[#A67C00]/20 to-[#1B4332]/20 rounded-[2.5rem] blur-2xl -z-10"></div>
                    <div class="aspect-[4/3] rounded-3xl overflow-hidden shadow-2xl shadow-[#A67C00]/10 relative group">
                        <img
                            src="/assets/images/contact.jpg"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700"
                            alt="Contact Sampatti Path"
                        />
                        <div class="absolute inset-0 bg-gradient-to-t from-[#1B4332]/20 via-transparent to-transparent"></div>
                        <!-- Floating badge -->
                        <div class="absolute bottom-4 left-4 bg-white/90 backdrop-blur-sm rounded-lg px-3 py-1.5 shadow-lg">
                            <div class="flex items-center gap-2">
                                <ShieldIcon size={12} class="text-[#A67C00]" />
                                <span class="text-[10px] font-bold text-neutral-700">Trusted Since 2015</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content Grid -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-16 items-start">
                <!-- Contact Info Cards -->
                <div class="lg:col-span-5 space-y-4">
                    <div class="text-left mb-6" transition:fade={{ duration: 500 }}>
                        <h2 class="text-2xl font-bold text-neutral-900 mb-2">Get in Touch</h2>
                        <p class="text-neutral-500 text-sm">Choose your preferred way to connect with us</p>
                    </div>
                    
                    <div class="space-y-4">
                        {#each contacts as contact, index (contact.label)}
                            <div 
                                class="group relative overflow-hidden rounded-2xl bg-white border border-neutral-100 shadow-sm hover:shadow-xl transition-all duration-400 hover:-translate-y-1 hover:border-[#A67C00]/20"
                                transition:fly={{ y: 20, duration: 400, delay: index * 80 }}
                            >
                                <!-- Gradient hover effect -->
                                <div class="absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-400 pointer-events-none">
                                    <div class="absolute inset-0 bg-gradient-to-br from-[#A67C00]/5 via-transparent to-[#1B4332]/5"></div>
                                </div>
                                
                                <a href={contact.href} target={contact.label === 'Visit Office' ? '_blank' : undefined} rel={contact.label === 'Visit Office' ? 'noopener noreferrer' : undefined} class="block p-5">
                                    <div class="flex items-center gap-4">
                                        <div class={`w-12 h-12 rounded-xl ${contact.bg} flex items-center justify-center shrink-0 group-hover:scale-110 transition-transform duration-300`}>
                                            <svelte:component this={contact.icon} size={22} class={contact.color} />
                                        </div>
                                        <div class="flex-1">
                                            <p class="text-[10px] font-bold text-neutral-400 uppercase tracking-wider mb-0.5">{contact.label}</p>
                                            {#if contact.label === 'Visit Office'}
                                                <p class="text-base font-semibold text-neutral-900 group-hover:text-[#A67C00] transition-colors duration-300">
                                                    {contact.value}
                                                </p>
                                                <p class="text-sm text-neutral-500 mt-0.5">{contact.desc}</p>
                                                <p class="text-sm text-neutral-500">{contact.desc2}</p>
                                            {:else}
                                                <p class="text-base font-semibold text-neutral-900 group-hover:text-[#A67C00] transition-colors duration-300">
                                                    {contact.value}
                                                </p>
                                                <p class="text-xs text-neutral-500 mt-0.5">{contact.desc}</p>
                                            {/if}
                                        </div>
                                        <div class="opacity-0 group-hover:opacity-100 transition-all duration-300 transform translate-x-2 group-hover:translate-x-0">
                                            <ArrowRight size={16} class="text-[#A67C00]" />
                                        </div>
                                    </div>
                                </a>
                                
                                <!-- Animated bottom border -->
                                <div class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-[#A67C00] to-[#1B4332] transform scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left"></div>
                            </div>
                        {/each}
                    </div>
                    
                    <!-- Office Hours Card -->
                    <div class="mt-6 p-5 rounded-2xl bg-gradient-to-br from-[#1B4332]/5 to-[#A67C00]/5 border border-[#A67C00]/10" transition:fly={{ y: 20, duration: 400, delay: 400 }}>
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-xl bg-[#A67C00]/10 flex items-center justify-center shrink-0">
                                <Clock size={18} class="text-[#A67C00]" />
                            </div>
                            <div>
                                <h4 class="font-bold text-neutral-900 mb-1">Office Hours</h4>
                                <p class="text-sm text-neutral-600">Monday - Saturday: 10:00 AM - 7:00 PM</p>
                                <p class="text-sm text-neutral-500">Sunday: Closed (Online support available)</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Form -->
                <div class="lg:col-span-7" transition:fly={{ y: 30, duration: 600, delay: 200 }}>
                    <div class="relative">
                        <!-- Decorative circle -->
                        <div class="absolute -top-10 -right-10 w-40 h-40 bg-[#A67C00]/5 rounded-full blur-2xl -z-10"></div>
                        <div class="bg-white rounded-3xl shadow-2xl shadow-neutral-200/50 border border-neutral-100 overflow-hidden hover:shadow-[0_25px_50px_-12px_rgba(166,124,0,0.15)] transition-shadow duration-500">
                            <div class="p-6 md:p-8 lg:p-10">
                                <div class="text-center mb-6">
                                    <h3 class="text-2xl font-bold text-neutral-900 mb-2">Send us a Message</h3>
                                    <p class="text-neutral-500 text-sm">Fill out the form and our team will get back to you within 24 hours</p>
                                </div>
                                <ContactForm />
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tagline Section -->
            <div class="mt-24">
                <Separator class="mb-12 bg-gradient-to-r from-transparent via-neutral-200 to-transparent" />
                <div class="flex flex-col items-center text-center" transition:fly={{ y: 30, duration: 600, delay: 400 }}>
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-[#A67C00]/20 to-[#1B4332]/10 flex items-center justify-center mb-6 animate-pulse">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#A67C00] to-[#1B4332] flex items-center justify-center">
                            <Check size={24} strokeWidth={3} class="text-white" />
                        </div>
                    </div>
                    <h2 class="text-2xl md:text-4xl lg:text-5xl font-black text-neutral-900 text-center max-w-4xl tracking-tight leading-tight">
                        "Securing your financial future through <span class="bg-gradient-to-r from-[#1B4332] to-[#A67C00] bg-clip-text text-transparent">personalized service</span> and absolute trust."
                    </h2>
                    <div class="flex items-center gap-2 mt-6">
                        <div class="w-12 h-px bg-gradient-to-r from-transparent to-[#A67C00]"></div>
                        <span class="text-xs text-neutral-400 font-medium">Sampatti Path - Tata AIA Certified Advisor</span>
                        <div class="w-12 h-px bg-gradient-to-l from-transparent to-[#A67C00]"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</GuestLayout>

<style>
    /* Custom scrollbar for better UX */
    ::-webkit-scrollbar {
        width: 8px;
        height: 8px;
    }
    
    ::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }
    
    ::-webkit-scrollbar-thumb {
        background: #A67C00;
        border-radius: 10px;
    }
    
    ::-webkit-scrollbar-thumb:hover {
        background: #1B4332;
    }
</style>