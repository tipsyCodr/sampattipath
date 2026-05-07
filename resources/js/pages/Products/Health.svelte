<script lang="ts">
    import { router } from '@inertiajs/svelte';
    import {
        ChevronRight,
        ChevronLeft,
        X,
        CheckCircle2,
        Info,
    } from 'lucide-svelte';
    import { onDestroy } from 'svelte';
    import { fly } from 'svelte/transition';
    import AppHead from '@/components/AppHead.svelte';
    import DatePicker from '@/components/Form/DatePicker.svelte';

    import DynamicBadge from '@/components/Form/DynamicBadge.svelte';
    import ToggleSwitch from '@/components/Form/ToggleSwitch.svelte';
    import UniversalInput from '@/components/Form/UniversalInput.svelte';
    import Button from '@/components/ui/button/Button.svelte';

    import GuestLayout from '@/layouts/GuestLayout.svelte';


    let currentStep = $state(1);

    const policyTypes = ['new', 'port'];
    const Individuals = [
        'self',
        'spouse',
        'son',
        'daughter',
        'father',
        'mother',
        'father-in-law',
        'mother-in-law',
        'grandfather',
        'grandmother',
    ];
    const gender = ['male', 'female'];
    const sumAssuredOptions = [
        '5 Lakh',
        '10 Lakh',
        '15 Lakh',
        '20 Lakh',
        '25 Lakh',
        '50 Lakh',
        '1 Cr',
        '2 Cr',
        '3 Cr',
    ];
    const tenureOptions = ['1 Year', '2 Years', '3 Years'];

    interface Member {
        type: string;
        dob: string;
    }

    // Local state for better resonance with Svelte 5 runes
    let selectedPolicyType = $state('new');
    let selectedGender = $state('male');
    let selectedMembers = $state<Member[]>([]);

    let sonCount = $state(0);
    let daughterCount = $state(0);

    //assigning data to an object or null
    let formMessage = $state({ message: '', type: '', data: {} });
    let timeout: any;

    $effect(() => {
        if (formMessage.message) {
            clearTimeout(timeout);
            timeout = setTimeout(() => {
                formMessage = { message: '', type: '', data: {} };
            }, 5000);
        }
    });

    onDestroy(() => clearTimeout(timeout));

    let form = $state({
        solution_id: 1,
        plan_id: 1,
        policy_type: 'new',
        gender: 'male',
        fname: '',
        age: '',
        mobile: '',
        whatsapp: '',
        pincode: '',
        email: '',
        sum_assured: '5 Lakh',
        tenure: '1 Year',
        members: [] as Member[],
    });
    let formErrors = $state<Record<string, string>>({});
    let isProcessing = $state(false);

    function nextStep() {
        console.log('Health nextStep called', { selectedMembers: selectedMembers.length });
        if (selectedMembers.length === 0) {
            alert('Please select at least one member to continue');
            return;
        }
        currentStep = 2;
        setTimeout(() => window.scrollTo({ top: 0, behavior: 'smooth' }), 0);
    }

    function submitForm() {
        // Client-side validation
        if (form.mobile && !/^\d{10}$/.test(form.mobile)) {
            formMessage = {
                message: 'Mobile number must be exactly 10 digits.',
                type: 'error',
                data: {},
            };
            document.getElementById('mobile')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return;
        }

        if (form.whatsapp && !/^\d{10}$/.test(form.whatsapp)) {
            formMessage = {
                message: 'WhatsApp number must be exactly 10 digits.',
                type: 'error',
                data: {},
            };
            document.getElementById('whatsapp')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return;
        }

        if (form.pincode && form.pincode.toString().length < 6) {
            formMessage = {
                message: 'Pincode must be at least 6 digits.',
                type: 'error',
                data: {},
            };
            document.getElementById('pincode')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return;
        }

        form.policy_type = selectedPolicyType;
        form.gender = selectedGender;
        form.members = selectedMembers;

        isProcessing = true;
        router.post('/quote-request', form as any, {
            preserveScroll: true,
            onSuccess: () => {
                currentStep = 3;
                form.fname = '';
                form.age = '';
                form.mobile = '';
                form.whatsapp = '';
                form.pincode = '';
                form.email = '';
                form.sum_assured = '5 Lakh';
                form.tenure = '1 Year';
                form.members = [];
                formErrors = {};
                window.scrollTo({ top: 0, behavior: 'smooth' });
            },
            onError: (errors: Record<string, string>) => {
                formErrors = errors;
                formMessage = {
                    message: 'Please fix the errors below.',
                    type: 'error',
                    data: errors,
                };
            },
            onFinish: () => {
                isProcessing = false;
            },
        });
    }
</script>

<AppHead title="Health">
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
    {#if formMessage.message}
        <div
            class="px-4 py-3 rounded-2xl border fixed top-24 right-10 z-100 shadow-2xl backdrop-blur-md"
            class:bg-green-50={formMessage.type === 'success'}
            class:text-green-800={formMessage.type === 'success'}
            class:border-green-200={formMessage.type === 'success'}
            class:bg-red-50={formMessage.type === 'error'}
            class:text-red-800={formMessage.type === 'error'}
            class:border-red-200={formMessage.type === 'error'}
        >
            <div class="flex items-center justify-between gap-4">
                <span class="font-bold text-sm tracking-tight"
                    >{formMessage.message}</span
                >
                <button
                    onclick={() =>
                        (formMessage = { message: '', type: '', data: {} })}
                    class="p-1 hover:bg-black/5 rounded-full"
                    ><X class="w-4 h-4" /></button
                >
            </div>
            {#if formMessage.type === 'error' && formMessage.data && Object.keys(formMessage.data).length > 0}
                <ul
                    class="mt-2 text-xs font-semibold list-disc list-inside opacity-80"
                >
                    {#each Object.values(formMessage.data) as error, index (index)}
                        <li>{error}</li>
                    {/each}
                </ul>
            {/if}
        </div>
    {/if}

    <main class="min-h-screen pt-8 pb-18 bg-neutral-50/50">
        <div class="container mx-auto px-4 max-w-8xl">
            <!-- Progress Indicator -->
            <div
                class="flex justify-between items-center mb-12 max-w-xl mx-auto relative px-4"
            >
                <div
                    class="absolute top-5.5 left-8 right-8 h-0.5 bg-neutral-100 z-0"
                ></div>
                <div
                    class="absolute top-5.5 left-8 h-0.5 bg-[#1B4332] transition-all duration-700 z-0"
                    style="width: {(currentStep - 1) *
                        45}%; max-width: calc(100% - 64px)"
                ></div>

                {#each ['Members', 'Details', 'Complete'] as step_name, index (index)}
                    <div
                        class="flex flex-col items-center gap-3 relative z-10 bg-neutral-50/50 px-2"
                    >
                        <div
                            class="size-11 rounded-full flex items-center justify-center font-black text-xs transition-all duration-500 border-2 {currentStep > index ? 'bg-[#1B4332] text-white border-[#1B4332]/20' : 'bg-white text-neutral-300 border-neutral-100'} {currentStep === index + 1 ? 'ring-4 ring-[#A67C00]/20' : ''}"
                        >
                            {#if currentStep > index + 1}
                                <CheckCircle2 class="w-5 h-5" />
                            {:else}
                                {index + 1}
                            {/if}
                        </div>
                        <span
                            class="text-[9px] font-black uppercase tracking-widest transition-colors {currentStep === index + 1 ? 'text-[#A67C00]' : 'text-neutral-400'}"
                        >
                            {step_name}
                        </span>
                    </div>
                {/each}
            </div>

            {#if currentStep === 3}
                <!-- Step 3: Success -->
                <div
                    class="bg-white rounded-[3rem] border border-neutral-100 shadow-2xl p-12 text-center space-y-8 py-20"
                >
                    <div
                        class="size-24 rounded-full bg-green-50 flex items-center justify-center text-[#1B4332] mx-auto border-4 border-[#1B4332]/10"
                    >
                        <CheckCircle2 class="w-12 h-12" />
                    </div>
                    <div class="space-y-4">
                        <h2
                            class="text-4xl font-black text-neutral-900 tracking-tight"
                        >
                            Thank You!
                        </h2>
                        <p
                            class="text-neutral-500 font-medium text-lg max-w-sm mx-auto leading-relaxed"
                        >
                           Thank you for showing your interest. We will get back to you soon with detailed quotation.
                        </p>
                    </div>
                    <div class="pt-4">
                        <a
                            href="/all-products"
                            class="inline-flex items-center rounded-full px-12 py-5 bg-[#1B4332] hover:bg-[#0F2C21] text-white font-black h-auto text-base shadow-2xl transition-all hover:scale-105"
                        >
                            <ChevronLeft class="mr-2 w-5 h-5" /> Back to Products
                        </a>
                    </div>
                </div>
            {:else if currentStep === 1}
                <!-- Step 1: Members -->
                <div class="flex flex-wrap md:flex-row flex-col-reverse gap-12">
                    <div
                        class="bg-white rounded-[3rem] border border-neutral-100 shadow p-8 md:p-6 space-y-4"
                    >
                        <div class=" space-y-2">
                        <div class="py-2 ">
                            <a
                                        href="/all-products"
                                        class="flex items-center justify-start text-[#A67C00] hover:text-[#8B6500]"
                                    >
                                        <ChevronLeft class="size-5 mr-2" /> Back
                                    </a>
                            
                        </div>
                            <h2
                                class="text-xl  text-neutral-900 tracking-tight"
                            >
                                Select Individuals
                            </h2>
                            <p class="text-neutral-500 text-sm">
                                Choose who you want to insure. Tap to select.
                            </p>
                        </div>
                        <div class="  ">
                            <ToggleSwitch
                                types={policyTypes}
                                bind:selected={selectedPolicyType}
                            />
                        </div>
                        <div class="flex flex-wrap gap-8 max-w-2xl">
                            {#each Individuals as individual, index (individual)}
                                <DynamicBadge
                                    bind:sonCount
                                    bind:daughterCount
                                    {individual}
                                    bind:selectedMembers
                                />
                            {/each}
                        </div>
                        <div class="pt-8  ">
                            <Button
                                onclick={nextStep}
                                class="rounded-full bg-[#1B4332] hover:bg-[#0F2C21] text-white h-auto text-lg shadow-2xl shadow-[#1B4332]/20 group"
                            >
                                Continue to Details <ChevronRight
                                    class="ml-2 w-5 h-5 group-hover:scale-110 transition-transform"
                                />
                            </Button>
                        </div>
                    </div>


                    <!-- Review Selected Members -->
                    {#if selectedMembers && selectedMembers.length > 0}
                        <div
                            class="pt-6 border-t border-neutral-50"
                        >
                            <h4
                                class="text-left text-[10px] font-black uppercase text-gray-400 tracking-widest mb-6"
                            >
                                Review Selected Members
                            </h4>
                            <div class="flex flex-wrap gap-4 max-w-md">
                                {#each selectedMembers as member, index (member)}
                                    <div
                                        class="px-5 py-3 rounded-2xl bg-[#1B4332]/5 border border-[#1B4332]/10 text-[#1B4332] font-bold text-sm flex items-center gap-2"
                                    >
                                        <span class="capitalize"
                                            >{member.type.replace('-', ' ')}</span
                                        >
                                        {#if (member.type === 'son' || member.type === 'daughter') && selectedMembers.filter((m) => m.type === member.type).length > 1}
                                            <span
                                                class="bg-[#1B4332] text-white w-5 h-5 rounded-full flex items-center justify-center text-[10px]"
                                            >
                                                {selectedMembers
                                                    .filter(
                                                        (m) =>
                                                            m.type === member.type,
                                                    )
                                                    .indexOf(member) + 1}
                                            </span>
                                        {/if}
                                    </div>
                                {/each}
                            </div>
                            <div class="mt-6 p-4 bg-grey-50 rounded-xl border border-grey-200 text-xs text-neutral-700 leading-relaxed">
                                <p class="font-semibold text-[#1B4332] mb-2">Next Steps:</p>
                                <ul class="list-disc list-inside space-y-1 text-neutral-600">
                                    <li>Choose New for new insurance</li>
                                    <li>Choose Port for porting your existing coverage</li>
                                    <li>Please Click and select the member to add them to your plan</li>
                                    <li>Review the Members </li>
                                    <li>Click "Continue to Details" to proceed</li>
                                </ul>
                            </div>


                        </div>

                    {/if}
                </div>
            {:else if currentStep === 2}
                <!-- Step 2: Personal Details -->
                <div
                    class="bg-white rounded-[3rem] border border-neutral-100 shadow-2xl p-8 md:p-12"
                >
                <div class="py-2">
                                    <Button
                                        onclick={() => (currentStep = 1)}
                                        variant="ghost"
                                        class="rounded-full px- py-4 font-black h-auto text-neutral-400 hover:text-[#1B4332]"
                                    >
                                        <ChevronLeft class="mr-2 w-5 h-5" /> Back
                                    </Button>
                                </div>
                    {#if Object.keys(formErrors).length > 0}
                        <div class="mb-6 p-4 bg-red-50 border border-red-100 rounded-2xl">
                            <div class="flex items-center gap-2 text-red-600 mb-2 font-bold">
                                <Info class="w-4 h-4" />
                                <span>Please correct the following errors:</span>
                            </div>
                            <ul class="list-disc list-inside text-sm text-red-500">
                                {#each Object.entries(formErrors) as [field, error]}
                                    <li>{error}</li>
                                {/each}
                            </ul>
                        </div>
                    {/if}

                    <form
                        onsubmit={(e) => {
                            e.preventDefault();
                            submitForm();
                        }}
                        class="space-y-12"
                    >
                        <div class="space-y-5">
                            <div
                                class="flex flex-col md:flex-row md:items-center justify-between gap-4"
                            >
                                <div>
                            
                                
                                    <h2
                                        class="text-xl text-neutral-900 tracking-tight mb-2"
                                    >
                                        Proposer Details
                                    </h2>
                                    <p class="text-neutral-500 font-medium text-sm">
                                        Complete your information to get an accurate
                                        quote.
                                    </p>
                                </div>

                            </div>
                            <div class="">
                                <ToggleSwitch
                                    types={gender}
                                    bind:selected={selectedGender}
                                />
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <UniversalInput type="text" id="name" label="Full Name" bind:value={form.fname} required />
                                <UniversalInput type="number" id="age" label="Your Age" bind:value={form.age} required />
                                <UniversalInput type="tel" id="mobile" label="Mobile Number" bind:value={form.mobile} required />
                                <UniversalInput type="tel" id="whatsapp" label="Whatsapp" bind:value={form.whatsapp} />
                                <UniversalInput type="number" id="pincode" label="Area Pincode" bind:value={form.pincode} required />
                                <UniversalInput type="email" id="email" label="Email Address" bind:value={form.email} required />
                                <UniversalInput type="select" id="sum_assured" label="Sum Assured" bind:value={form.sum_assured} options={sumAssuredOptions} />
                                <UniversalInput type="select" id="tenure" label="Policy Tenure" bind:value={form.tenure} options={tenureOptions} />
                            </div>

                            {#if selectedMembers.length > 0}
                                <div
                                    class="pt-10 border-t border-neutral-100 space-y-8"
                                >
                                    <div>
                                        <h3
                                            class="text-2xl  text-neutral-900 tracking-tight mb-2"
                                        >
                                            Member Dates of Birth
                                        </h3>
                                        <p
                                            class="text-neutral-500 font-thin text-sm"
                                        >
                                            Required to determine age-specific
                                            premiums.
                                        </p>
                                    </div>
                                    <div class="flex flex-wrap gap-4">
                                        {#each selectedMembers as member, index (member)}
                                            <div
                                                class="bg-neutral-50 p-6 rounded-3xl border border-neutral-100 space-y-3 flex-1 min-w-[240px]"
                                            >
                                                <p
                                                    class="text-xs font-black uppercase text-neutral-400 tracking-widest"
                                                >
                                                    {member.type.replace('-', ' ')}
                                                    {#if (member.type === 'son' || member.type === 'daughter') && selectedMembers.filter((m) => m.type === member.type).length > 1}
                                                        {selectedMembers
                                                            .filter(
                                                                (m) =>
                                                                    m.type ===
                                                                    member.type,
                                                            )
                                                            .indexOf(member) + 1}
                                                    {/if}
                                                </p>
                                                <DatePicker
                                                    id={`member-dob-${index}`}
                                                    label="Date of Birth"
                                                    bind:value={member.dob}
                                                    required
                                                    class="bg-white"
                                                />
                                            </div>
                                        {/each}
                                    </div>
                                </div>
                            {/if}

                            <div
                                class="pt-12 border-t border-neutral-50 flex gap-4"
                            >
                                <div class="">
                                    <Button
                                        onclick={() => (currentStep = 1)}
                                        variant="ghost"
                                        class="rounded-full px-2 py-4 font-black h-auto text-neutral-400 hover:text-[#1B4332]"
                                    >
                                        <ChevronLeft class="mr-2 w-5 h-5" /> Back
                                    </Button>
                                </div>
                                <Button
                                    type="submit"
                                    disabled={isProcessing}
                                    class="flex-1 rounded-full py-2 bg-[#1B4332] hover:bg-[#0F2C21] text-white font-black h-auto text-lg shadow-xl shadow-[#1B4332]/20"
                                >
                                    {isProcessing
                                        ? 'Submitting...'
                                        : 'Request For Quote'}
                                </Button>
                            </div>
                        </div>
                    </form>
                </div>
            {/if}
        </div>
    </main>
</GuestLayout>