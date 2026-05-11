<script lang="ts">
    import { Link } from '@inertiajs/svelte';
    import { CrossIcon, X } from 'lucide-svelte';
    import { fade, scale } from 'svelte/transition';

    let isMenuOpen = $state(false);
    let isProductMenuOpen = $state(false);
    let isCallNowOpen = $state(true);

    function toggleMenu() {
        isMenuOpen = !isMenuOpen;
        if (isMenuOpen) {
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = '';
        }
    }

    function closeMenu() {
        isMenuOpen = false;
        document.body.style.overflow = '';
    }

    function toggleProductMenu(e: MouseEvent) {
        e.stopPropagation();
        isProductMenuOpen = !isProductMenuOpen;
    }

    function closeProductMenu() {
        isProductMenuOpen = false;
    }
    function callNow() {
        window.location.href = 'tel:+919993538641';
    }
    function closeCallNow() {
        // This function can be used to close the call now popup if needed
        isCallNowOpen = false;
    }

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
</script>

<svelte:window
    onclick={closeProductMenu}
    onkeydown={(e) => e.key === 'Escape' && closeProductMenu()}
/>

<header
    class="fixed top-0 left-0 w-full z-50 bg-white/90 backdrop-blur-md border-b border-neutral-100"
>
    <div
        class="w-full px-4 py-3 md:py-4 flex items-center justify-between relative"
    >
        <!-- Mobile Logo -->
        <Link href="/" class="md:hidden flex items-center" onclick={closeMenu}>
            <img
                src="/assets/images/sampatiPathLogo.png"
                alt="sampatti logo"
                class="h-12 w-auto"
            />
        </Link>

        <button
            class="md:hidden p-2 text-neutral-600 z-50 ml-auto"
            onclick={toggleMenu}
            aria-label="Toggle menu"
        >
            {#if isMenuOpen}
                <svg
                    width="24"
                    height="24"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2.5"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                </svg>
            {:else}
                <svg
                    width="24"
                    height="24"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2.5"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
            {/if}
        </button>

        <nav
            class="hidden w-full md:flex flex justify-between items-center gap-12 font-medium"
        >
            <Link
                href="/"
                class="brand z-41 flex items-center gap-4 "
                onclick={closeMenu}
            >
                <img
                    src="/assets/images/sampatiPathLogo.png"
                    alt="sampatti logo"
                    class="h-16 md:h-18 w-auto"
                />
            </Link>
            <Link
                href="/"
                class="text-neutral-600 hover:text-brand transition-colors"
                >Home</Link
            >
            <Link
                href="/about"
                class="text-neutral-600 hover:text-brand transition-colors"
                >About us</Link
            >
            <button
                class="text-neutral-600 hover:text-brand transition-colors flex items-center gap-1"
                onclick={toggleProductMenu}
            >
                Product
                <svg
                    class="size-4 transition-transform {isProductMenuOpen
                        ? 'rotate-180'
                        : ''}"
                    viewBox="0 0 20 20"
                    fill="currentColor"
                >
                    <path
                        fill-rule="evenodd"
                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                        clip-rule="evenodd"
                    />
                </svg>
            </button>
            <Link
                href="/news"
                class="text-neutral-600 hover:text-brand transition-colors"
                >News & Events</Link
            >
            <Link
                href="/gallery"
                class="text-neutral-600 hover:text-brand transition-colors"
                >Gallery</Link
            >
            <Link
                href="/contact"
                class="text-neutral-600 hover:text-brand transition-colors"
                >Contact us</Link
            >
            <Link
                onclick={callNow}
                class="flex items-center gap-2 bg-[#A67C00] rounded-full px-4 py-2 text-white! hover:text-brand transition-colors"
            >
                <img
                    src="https://img.freepik.com/premium-photo/professional-indian-woman-confident-poised-business-portrait_606187-8193.jpg?w=360"
                    class="w-6 h-6 rounded-full object-cover object-center transition-transform hover:scale-110"
                    alt="stock"
                />
                Talk to an Expert
            </Link>
        </nav>
        {#if isCallNowOpen}
            <div
                class="hidden md:block absolute top-26 right-0 md:right-0 bg-[#1B4332] p-0.5 rounded-2xl shadow-lg z-50"
            >
                <!-- टॉप एरो (Tooltip Arrow) -->
                <div
                    class="absolute -top-1 left-1/2 -translate-x-1/2 w-3 h-3 rotate-45 bg-[#1B4332]"
                ></div>

                <!-- कंटेंट बॉक्स - Background Light (#F8F9FA) -->
                <div
                    class="relative text-center bg-[#F8F9FA] text-[#212529] rounded-[14px] px-8 py-2 text-sm"
                >
                    <div>
                        <!-- क्लोज बटन -->
                        <button
                            title="close"
                            aria-label="close"
                            class="absolute top-1 right-0 -translate-x-1/2 bg-white rounded-full cursor-pointer text-gray-400 hover:text-[#1B4332] transition-colors"
                            onclick={closeCallNow}
                        >
                            <X class="w-4 h-4 font-bold" />
                        </button>
                    </div>

                    <!-- "Call Now to Buy" - Primary Deep Green में -->
                    <span class="font-black text-[#1B4332] block mb-0.5">
                        Call Now to Buy
                    </span>

                    <!-- फोन नंबर - Secondary Gold (#A67C00) में -->
                    <Link
                        class="text-[#A67C00] text-lg font-bold hover:underline"
                        onclick={callNow}
                    >
                        +91 79874 07633
                    </Link>
                </div>
            </div>
        {/if}
    </div>

    {#if isProductMenuOpen}
        <div
            class="fixed top-full right-4 md:right-52 mt-2 p-4 bg-white rounded-2xl shadow-2xl border border-neutral-100 z-50 w-[320px] md:w-120"
            transition:scale={{ duration: 200, start: 0.95, opacity: 0 }}
            role="presentation"
            onclick={(e) => e.stopPropagation()}
            onkeydown={(e) => e.stopPropagation()}
        >
            <div class="grid grid-cols-2 md:grid-cols-3 gap-2 text-center">
                {#each products as product (product.title)}
                    <div
                        class="hover:bg-linear-to-t hover:from-blue-700 hover:to-red-700 transition rounded-2xl"
                    >
                        <Link
                            href={product.href}
                            class="block text-center m-0.5 bg-white p-4 rounded-xl transition-all border hover:bg-linear-to-t from-blue-100 to-white border-neutral-200 shadow-sm shadow-linear-to-to hover:border-red-100"
                            onclick={closeProductMenu}
                        >
                            <img
                                src={product.icon}
                                class="size-8 mb-3 mx-auto transition-all"
                                alt={product.title}
                            />
                            <p
                                class="text-xs font-normal text-neutral-800 leading-tight"
                            >
                                {product.title} <br />
                                <span>{product.subtitle}</span>
                            </p>
                        </Link>
                    </div>
                {/each}
            </div>
        </div>
    {/if}

    {#if isMenuOpen}
        <div
             class="fixed top-0 left-0 w-[280px] max-w-[85%] bg-white z-40 h-screen md:hidden pt-6 pb-8 px-6 flex flex-col gap-5 overflow-y-auto shadow-2xl border-r border-neutral-200"
            transition:fade={{ duration: 200 }}
        >

        <div class="flex items-center justify-between pb-4 border-b border-neutral-200">
    <Link href="/" onclick={closeMenu}>
        <img
            src="/assets/images/sampatiPathLogo.png"
            alt="sampatti logo"
            class="h-12 w-auto"
        />
    </Link>

    <button
        class="p-2 text-neutral-600"
        onclick={closeMenu}
        aria-label="Close menu"
    >
        <X class="w-5 h-5" />
    </button>
</div>
            <Link
                href="/"
                class="text-base font-medium text-neutral-800"
                onclick={closeMenu}>Home</Link
            >
            <Link
                href="/about"
                class="text-base font-medium text-neutral-800"
                onclick={closeMenu}>About us</Link
            >
            <div class="space-y-4">
                <p class="text-base font-medium text-neutral-800">
                    Our Products
                </p>
                <hr class="  border-neutral-200" />

                <div class="flex flex-col gap-3 pl-2">
                    {#each products as product (product.title)}
                        <Link
                            href={product.href}
                            class="flex items-center gap-3 py-2 px-3 rounded-lg text-sm font-medium text-neutral-700 hover:bg-neutral-100 hover:text-[#A67C00] transition-all"
                            onclick={closeMenu}
                        >
                            <img
                                src={product.icon}
                                class="w-5 h-5 object-contain"
                                alt={product.title}
                            />

                            <span>
                                {product.title}
                                {product.subtitle}
                            </span>
                        </Link>
                    {/each}
                </div>
            </div>
            <hr class="  border-neutral-200" />

            <Link
                href="/news"
                class="text-base font-medium text-neutral-800"
                onclick={closeMenu}>News & Events</Link
            >
            <Link
                href="/gallery"
                class="text-base font-medium text-neutral-800"
                onclick={closeMenu}>Gallery</Link
            >
            <Link
                href="/contact"
                class="text-base font-medium text-neutral-800"
                onclick={closeMenu}>Contact Us</Link
            >
        </div>
    {/if}
</header>
