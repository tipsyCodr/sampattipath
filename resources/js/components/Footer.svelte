<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import {
        Facebook,
        FacebookIcon,
        Instagram,
        Twitter,
        XIcon,
    } from 'lucide-svelte';
    import ArrowRight from 'lucide-svelte/icons/arrow-right';
    import { MapPin, Phone, Camera, Mail, Shield, Heart } from 'lucide-svelte';
</script>

<footer
    class="bg-neutral-950 text-neutral-300 pt-20 pb-8 border-t border-white/10 relative overflow-hidden"
>
    <div class="absolute inset-0 z-0 opacity-5 pointer-events-none">
        <div
            class="absolute -top-[500px] -right-[500px] w-[1000px] h-[1000px] bg-[#A67C00] rounded-full blur-[100px]"
        ></div>
    </div>
    <div class="container mx-auto px-4 relative z-10">
        <div
            class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-12 mb-16"
        >
            <!-- Brand Info -->
            <div class="space-y-6">
                <div class="flex items-center gap-3">
                    <img
                        src="/assets/images/sampatiPathLogo.png"
                        alt="Sampatti Path"
                        class="w-full max-w-[140px] sm:max-w-[160px] md:max-w-[180px] lg:max-w-[160px] h-auto object-contain"
                    />
                </div>
                <p
                    class="text-sm text-justify text-neutral-400 leading-relaxed font-medium hover:text-neutral-300 transition-colors duration-300"
                >
                    Your trusted Insurance partner in Bhilai, specializing in
                    comprehensive life protection and wealth generation.
                </p>
                <div class="flex items-center gap-4">
                    <a
                        href="#"
                        class="size-10 rounded-full bg-white/5 flex items-center justify-center cursor-pointer hover:bg-[#A67C00] hover:text-white hover:scale-110 transition-all duration-300 border border-white/10 group"
                        aria-label="Facebook"
                    >
                        <Facebook
                            class="group-hover:scale-110 transition-transform duration-300"
                            size={18}
                        />
                    </a>
                    <a
                        href="#"
                        class="size-10 rounded-full bg-white/5 flex items-center justify-center cursor-pointer hover:bg-[#A67C00] hover:text-white hover:scale-110 transition-all duration-300 border border-white/10 group"
                        aria-label="Twitter"
                    >
                        <Twitter
                            class="group-hover:scale-110 transition-transform duration-300"
                            size={18}
                        />
                    </a>
                    <a
                        href="#"
                        class="size-10 rounded-full bg-white/5 flex items-center justify-center cursor-pointer hover:bg-[#A67C00] hover:text-white hover:scale-110 transition-all duration-300 border border-white/10 group"
                        aria-label="Instagram"
                    >
                        <Instagram
                            class="group-hover:scale-110 transition-transform duration-300"
                            size={18}
                        />
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="flex flex-col items-start">
                <h4
                    class="font-bold text-lg mb-6 tracking-tight relative inline-block text-[#A67C00]"
                >
                    Our Products
                   
                </h4>

                <ul class="space-y-3">
                    <li>
                        <Link
                            href="/product/protection"
                            class="text-sm text-neutral-400 hover:text-[#A67C00] transition-all duration-300 flex items-center gap-2 group"
                        >
                            <ArrowRight
                                class="size-3 group-hover:translate-x-1 transition-transform duration-300"
                            />
                            <span
                                class="group-hover:translate-x-0.5 transition-transform duration-300 inline-block uppercase"
                                >Life Insurance</span
                            >
                        </Link>
                    </li>

                    <li>
                        <Link
                            href="/product/health"
                            class="text-sm text-neutral-400 hover:text-[#A67C00] transition-all duration-300 flex items-center gap-2 group"
                        >
                            <ArrowRight
                                class="size-3 group-hover:translate-x-1 transition-transform duration-300"
                            />
                            <span
                                class="group-hover:translate-x-0.5 transition-transform duration-300 inline-block uppercase"
                                >Health Insurance</span
                            >
                        </Link>
                    </li>

                    <li>
                        <Link
                            href="/product/protection"
                            class="text-sm text-neutral-400 hover:text-[#A67C00] transition-all duration-300 flex items-center gap-2 group"
                        >
                            <ArrowRight
                                class="size-3 group-hover:translate-x-1 transition-transform duration-300"
                            />
                            <span
                                class="group-hover:translate-x-0.5 transition-transform duration-300 inline-block uppercase"
                                >Term Insurance</span
                            >
                        </Link>
                    </li>

                    <li>
                        <Link
                            href="/product/health"
                            class="text-sm text-neutral-400 hover:text-[#A67C00] transition-all duration-300 flex items-center gap-2 group"
                        >
                            <ArrowRight
                                class="size-3 group-hover:translate-x-1 transition-transform duration-300"
                            />
                            <span
                                class="group-hover:translate-x-0.5 transition-transform duration-300 inline-block uppercase"
                                >General Insurance</span
                            >
                        </Link>
                    </li>

                    <li>
                        <Link
                            href="/product/wealth"
                            class="text-sm text-neutral-400 hover:text-[#A67C00] transition-all duration-300 flex items-center gap-2 group"
                        >
                            <ArrowRight
                                class="size-3 group-hover:translate-x-1 transition-transform duration-300"
                            />
                            <span
                                class="group-hover:translate-x-0.5 transition-transform duration-300 inline-block uppercase"
                                >Mutual Funds</span
                            >
                        </Link>
                    </li>

                    <li>
                        <Link
                            href="/product/retirement"
                            class="text-sm text-neutral-400 hover:text-[#A67C00] transition-all duration-300 flex items-center gap-2 group"
                        >
                            <ArrowRight
                                class="size-3 group-hover:translate-x-1 transition-transform duration-300"
                            />
                            <span
                                class="group-hover:translate-x-0.5 transition-transform duration-300 inline-block uppercase"
                                >Retirement Solutions</span
                            >
                        </Link>
                    </li>
                </ul>
            </div>

            <!-- Company -->
            <div class="flex flex-col items-start">
                <h4
                    class="font-bold text-lg mb-6 tracking-tight relative inline-block text-[#A67C00]"
                >
                    Company
                    
                </h4>

                <ul class="space-y-3">
                    <li>
                        <Link
                            href="/"
                            class="text-sm text-neutral-400 hover:text-[#A67C00] transition-all duration-300 flex items-center gap-2 group"
                        >
                            <ArrowRight
                                class="size-3 group-hover:translate-x-1 transition-transform duration-300"
                            />
                            <span
                                class="group-hover:translate-x-0.5 transition-transform duration-300 inline-block"
                                >Home</span
                            >
                        </Link>
                    </li>

                    <li>
                        <Link
                            href="/about"
                            class="text-sm text-neutral-400 hover:text-[#A67C00] transition-all duration-300 flex items-center gap-2 group"
                        >
                            <ArrowRight
                                class="size-3 group-hover:translate-x-1 transition-transform duration-300"
                            />
                            <span
                                class="group-hover:translate-x-0.5 transition-transform duration-300 inline-block"
                                >About Us</span
                            >
                        </Link>
                    </li>

                    <li>
                        <Link
                            href="/contact"
                            class="text-sm text-neutral-400 hover:text-[#A67C00] transition-all duration-300 flex items-center gap-2 group"
                        >
                            <ArrowRight
                                class="size-3 group-hover:translate-x-1 transition-transform duration-300"
                            />
                            <span
                                class="group-hover:translate-x-0.5 transition-transform duration-300 inline-block"
                                >Contact Us</span
                            >
                        </Link>
                    </li>

                    <li>
                        <Link
                            href="/all-products"
                            class="text-sm text-neutral-400 hover:text-[#A67C00] transition-all duration-300 flex items-center gap-2 group"
                        >
                            <ArrowRight
                                class="size-3 group-hover:translate-x-1 transition-transform duration-300"
                            />
                            <span
                                class="group-hover:translate-x-0.5 transition-transform duration-300 inline-block"
                                >Find Plans</span
                            >
                        </Link>
                    </li>
                </ul>
            </div>

            <!-- Contact -->
            <div>
                <h4
                    class="font-bold text-lg mb-6 tracking-tight relative inline-block text-[#A67C00]"
                >
                    Contact Information
                   
                </h4>
                <ul class="space-y-4">
                    <li class="flex items-start gap-4 group">
                        <div
                            class="size-10 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center shrink-0 group-hover:bg-[#A67C00]/20 group-hover:border-[#A67C00]/50 transition-all duration-300"
                        >
                            <MapPin
                                color="#A67C00"
                                size={20}
                                class="group-hover:scale-110 transition-transform duration-300"
                            />
                        </div>
                        <a
                            href="https://maps.app.goo.gl/5MwbvTin5kknNDhW7"
                            target="_blank"
                            class="text-sm text-left text-neutral-400 mt-1 hover:text-[#A67C00] transition-colors duration-300"
                        >
                            <strong
                                class="group-hover:text-[#A67C00] transition-colors duration-300"
                                >Sampatti Path</strong
                            > <br />
                            Sirsha Gate Bhilai 3 490021, <br />
                            Bhilai, Chhattisgarh, India
                        </a>
                    </li>
                    <li class="flex items-start gap-4 group">
                        <div
                            class="size-10 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center shrink-0 group-hover:bg-[#A67C00]/20 group-hover:border-[#A67C00]/50 transition-all duration-300"
                        >
                            <Phone
                                color="#A67C00"
                                size={20}
                                class="group-hover:scale-110 transition-transform duration-300"
                            />
                        </div>
                        <a
                            href="tel:+917987407633"
                            class="text-sm text-neutral-400 mt-2.5 hover:text-[#A67C00] transition-colors duration-300"
                            >+91 79874 07633</a
                        >
                    </li>
                    <li class="flex items-start gap-4 group">
                        <div
                            class="size-10 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center shrink-0 group-hover:bg-[#A67C00]/20 group-hover:border-[#A67C00]/50 transition-all duration-300"
                        >
                            <Phone
                                color="#A67C00"
                                size={20}
                                class="group-hover:scale-110 transition-transform duration-300"
                            />
                        </div>
                        <a
                            href="tel:+917987407633"
                            class="text-sm text-neutral-400 mt-2.5 hover:text-[#A67C00] transition-colors duration-300"
                            >+91 79874 07633</a
                        >
                    </li>
                    <li class="flex items-start gap-4 group">
                        <div
                            class="size-10 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center shrink-0 group-hover:bg-[#A67C00]/20 group-hover:border-[#A67C00]/50 transition-all duration-300"
                        >
                            <Mail
                                color="#A67C00"
                                size={20}
                                class="group-hover:scale-110 transition-transform duration-300"
                            />
                        </div>
                        <a
                            href="mailto:licindia2366@gmail.com"
                            class="text-sm text-neutral-400 mt-2.5 hover:text-[#A67C00] transition-colors duration-300"
                            >licindia2366@gmail.com</a
                        >
                    </li>
                </ul>
            </div>
        </div>

        <div
            class="border-t border-white/10 pt-8 mt-12 text-center md:text-left flex flex-col md:flex-row items-center justify-between gap-6"
        >
            <p
                class="text-xs text-neutral-500 font-medium hover:text-neutral-400 transition-colors duration-300"
            >
                &copy; {new Date().getFullYear()} Sampatti Path. All rights reserved.
                <br class="md:hidden" /> Authorized Tata AIA Advisor.
            </p>
            <div class="flex gap-6 text-xs text-neutral-500 font-medium">
                <Link
                    href="/privacy-policy"
                    class="hover:text-[#A67C00] transition-all duration-300 hover:translate-x-0.5"
                >
                    Privacy Policy
                </Link>
                <Link
                    href="/terms-of-service"
                    class="hover:text-[#A67C00] transition-all duration-300 hover:translate-x-0.5"
                >
                    Terms of Service
                </Link>
                <Link
                    href="/disclaimer"
                    class="hover:text-[#A67C00] transition-all duration-300 hover:translate-x-0.5"
                >
                    Disclaimer
                </Link>
            </div>
        </div>

        <div class="mt-8 pt-8 border-t border-white/10">
            <p
                class="text-[10px] text-neutral-600 leading-relaxed text-justify hover:text-neutral-500 transition-colors duration-300"
            >
                <strong
                    class="hover:text-[#A67C00] transition-colors duration-300"
                    >Disclaimer:</strong
                > This website belongs to an independent authorized advisor of Tata
                AIA Life Insurance Company Ltd. and not the official website of the
                company. The information provided here is for general guidance and
                understanding of insurance and investment products. The product features,
                benefits, and exclusions are governed by the respective policy terms
                and conditions. Visitors are requested to read the sales brochure
                carefully before concluding a sale. Tax benefits are subject to changes
                in tax laws.
            </p>
        </div>
    </div>
</footer>

<style>
    /* Additional smooth hover effects */
    footer a,
    footer button,
    footer .group {
        transition: all 0.3s ease-in-out;
    }

    footer a:hover svg {
        transform: translateX(2px);
    }
</style>
