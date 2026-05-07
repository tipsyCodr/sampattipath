<script lang="ts">
    import { Link, router } from '@inertiajs/svelte';
    import { Check, CheckCircle2, ChevronLeft, Send, X } from 'lucide-svelte';
    import { slide } from 'svelte/transition';
    import { Button } from '@/components/ui/button';
    import {
        Card,
        CardContent,
        CardDescription,
        CardHeader,
        CardTitle,
    } from '@/components/ui/card';
    import { Input } from '@/components/ui/input';
    import { Label } from '@/components/ui/label';
    let open = $state(false);
    let formData = $state({
        name: '',
        phone: '',
        email: '',
        subject: '',
        message: '',
    });

    let submitted = $state(false);

    function closePopup() {
        open = false;
    }
    function handleSubmit(e: Event) {
        e.preventDefault();

        if (!formData.name || !formData.phone || !formData.email || !formData.message) {
            alert('Please fill in all required fields.');
            return;
        }

        if (!/^\+?\d{10,15}$/.test(formData.phone)) {
            alert('Please enter a valid phone number.');
            return;
        }

        router.post('/contact', formData, {
            onSuccess: () => {
                showMessage();
                open = true;
                formData = {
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

{#if submitted}
    <div class="fixed px-4 py-3 m-4 bottom-4 md:bottom-auto md:top-24 right-4 md:right-8 rounded-2xl z-100 bg-green-50 border border-green-200 shadow-2xl animate-in fade-in slide-in-from-right-10 duration-500 max-w-sm">
        <div class="flex justify-between items-start mb-1">
            <div class="flex items-center gap-2">
                <div class="size-6 rounded-full bg-green-500 flex items-center justify-center text-white">
                    <Check size={14} strokeWidth={4} />
                </div>
                <p class="text-green-800 font-bold text-sm">Success!</p>
            </div>
            <button class="text-green-400 hover:text-green-600 transition-colors" onclick={() => (submitted = false)}>
                <X class="size-4" />
            </button>
        </div>
        <p class="text-green-700 text-xs ml-8 leading-relaxed">
            Your enquiry has been successfully sent. Our expert advisors will contact you shortly.
        </p>
    </div>
{/if}

<Card class="border-none rounded-[2.5rem] bg-white h-full">
    <CardHeader class="p-10 md:p-8 pb-4">
        <CardTitle class="text-3xl font-bold">Inquiry Form</CardTitle>
        <CardDescription class="text-lg text-neutral-500">
            Fill out the details below and our advisor will contact you shortly.
        </CardDescription>
    </CardHeader>

    <CardContent class="p-10 md:p-8 pt-8">

        {#if !submitted}

            <form onsubmit={handleSubmit} class="grid grid-cols-1 md:grid-cols-2 gap-8" transition:slide>
                <div class="space-y-3">
                    <Label for="name" class="font-bold text-neutral-700">Full Name</Label>
                    <Input
                        id="name"
                        bind:value={formData.name}
                        required
                        placeholder="Enter your name"
                        class="rounded-2xl h-14 bg-neutral-50 border-neutral-100 focus:bg-white transition-all text-lg"
                    />
                </div>

                <div class="space-y-3">
                    <Label for="phone" class="font-bold text-neutral-700">Phone Number</Label>
                    <Input
                        id="phone"
                        type="tel"
                        bind:value={formData.phone}
                        required
                        placeholder="+91 00000 00000"
                        class="rounded-2xl h-14 bg-neutral-50 border-neutral-100 focus:bg-white transition-all text-lg"
                    />
                </div>

                <div class="space-y-3">
                    <Label for="email" class="font-bold text-neutral-700">Email Address</Label>
                    <Input
                        id="email"
                        type="email"
                        bind:value={formData.email}
                        required
                        placeholder="name@email.com"
                        class="rounded-2xl h-14 bg-neutral-50 border-neutral-100 focus:bg-white transition-all text-lg"
                    />
                </div>

                <div class="space-y-3 md:col-span-2">
                    <Label for="message" class="font-bold text-neutral-700">Your Message</Label>
                    <textarea
                        id="message"
                        bind:value={formData.message}
                        required
                        class="flex min-h-[160px] w-full rounded-3xl border border-neutral-100 bg-neutral-50 px-5 py-4 text-lg shadow-sm placeholder:text-neutral-400 focus-visible:outline-none focus:bg-white focus:ring-2 focus:ring-blue-care/20 transition-all"
                        placeholder="How can we help you plan your future?..."
                    ></textarea>
                </div>

                <div class="md:col-span-2 pt-4">
                    <Button
                        type="submit"
                        class="w-full md:w-auto px-12 h-16 rounded-2xl text-white font-bold text-lg transition-all active:scale-95"
                        style="background: linear-gradient(135deg, #1B4332, #A67C00); box-shadow: 0 20px 25px -5px rgba(18, 128, 201, 0.2);"
                    >
                        <Send class="mr-3 size-5" />
                        Submit Inquiry
                    </Button>
                </div>
            </form>
        {:else}
            <div class="py-12 text-center" in:slide>
                <div
                    class="size-20 rounded-full flex items-center justify-center mx-auto mb-6"
                    style="background: linear-gradient(135deg, rgba(18, 128, 201, 0.1), rgba(214, 32, 73, 0.05)); color: #1280c9;"
                >
                    <Check size={40} strokeWidth={3} />
                </div>
                <h3 class="text-3xl font-black text-neutral-900 mb-4">Message Sent!</h3>
                <p class="text-lg text-neutral-500 max-w-md mx-auto mb-8">
                    Thank you for reaching out. One of our expert advisors will review your inquiry and get back to you shortly.
                </p>
                <Button onclick={() => (submitted = false)} variant="outline" class="h-12 px-8 rounded-xl font-bold border-2">
                    Send Another Message
                </Button>
            </div>
        {/if}
         <!-- added popup for submition -->
         {#if open}

            <div class="bg-white/50 backdrop-blur-2xl fixed  w-screen h-screen top-0 left-0 z-99 " transition:slide>
                <div class="popup mx-auto mt-40 bg-white rounded-2xl p-8 shadow-lg max-w-md text-center ">
                <div
                            class="size-24 rounded-full bg-green-50 flex items-center justify-center text-green-500 mx-auto border-4 border-green-100"
                        >
                            <CheckCircle2 class="w-12 h-12" />
                        </div>
                    <h3 class="text-3xl font-black text-neutral-900 mb-4">Thank You!</h3>
                    <p class="text-lg text-neutral-500 max-w-md mx-auto mb-8">
                        Thank you for reaching out. One of our expert advisors will review your inquiry and get back to you shortly.
                    </p>
                    <div class="pt-4">
                            <button
                                type="button"
                                onclick={() => (open = false)}
                                class="inline-flex items-center rounded-full px-12 py-5 bg-neutral-900 hover:bg-black text-white font-black h-auto text-base shadow-2xl transition-all hover:scale-105"
                            >
                               Close
                            </button>
                        </div>
                </div>
            </div>
         {/if}
    </CardContent>
</Card>
