<script lang="ts">
    import { router, page } from '@inertiajs/svelte';
    import {
        ChevronLeft,
        X,
        CheckCircle2,
        TrendingUp,
        Search,
        ListChecks,
        Info,
        ArrowRight,
        Calendar,
        CalendarCheck,
        Shield,
        Heart,
        Users,
        Clock,
        Award,
        Sparkles,
    } from 'lucide-svelte';
    import { onDestroy, tick } from 'svelte';
    import { fly, fade, scale } from 'svelte/transition';
    import AppHead from '@/components/AppHead.svelte';
    import AmountInput from '@/components/Form/AmountInput.svelte';
    import DatePicker from '@/components/Form/DatePicker.svelte';
    import DynamicBadge from '@/components/Form/DynamicBadge.svelte';
    import ToggleSwitch from '@/components/Form/ToggleSwitch.svelte';
    import UniversalInput from '@/components/Form/UniversalInput.svelte';
    import Button from '@/components/ui/button/Button.svelte';
    import GuestLayout from '@/layouts/GuestLayout.svelte';
    import { Badge } from '@/components/ui/badge';

    const { solution, plans }: any = $page.props;

    // Form templates for state
    let currentStep = $state(1);
    let selectedPlan = $state(
        solution.slug === 'health' && plans.length > 0 ? plans[0] : null,
    );
    let showKeyPoints = $state(false);

    // Effect to handle initial plan selection if it has no members
    $effect(() => {
        if (currentStep === 1 && selectedPlan) {
            const planHasMembers = [
                ...(selectedPlan?.form_template?.fields || []),
                ...(selectedPlan?.extra_fields || []),
            ].some((f) => f.name === 'members');

            if (!planHasMembers) {
                // If the auto-selected plan has no members, we still wait for user interaction
                // or we could auto-transition, but it's safer to let them click.
            }
        }
    });

    // Special state for health-like members
    let selectedMembers = $state<any[]>([]);
    let sonCount = $state(0);
    let daughterCount = $state(0);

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

    // Notification state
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

    // Build initial form data from all plans
    const getInitialData = () => {
        const data: any = {
            solution_id: solution.id,
            plan_id: selectedPlan?.id || '',
            name: '',
            mobile: '',
            whatsapp: '',
            pincode: '',
            email: '',
        };
        plans.forEach((p: any) => {
            const allPlanFields = [
                ...(p?.form_template?.fields || []),
                ...(p?.extra_fields || []),
            ];
            allPlanFields.forEach((field: any) => {
                if (!(field.name in data)) {
                    if (field.name === 'members') data[field.name] = [];
                    else data[field.name] = '';
                }
            });
        });
        return data;
    };

    let form = $state(getInitialData());
    let formErrors = $state<Record<string, string>>({});
    let isProcessing = $state(false);

    // Handle "Select Individuals" logic (Step 1)
    const hasMembersField = $derived(
        [
            ...(selectedPlan?.form_template?.fields || []),
            ...(selectedPlan?.extra_fields || []),
        ].some((f) => f.name === 'members'),
    );

    const hardcodedFields = [
        'members',
        'name',
        'mobile',
        'whatsapp',
        'pincode',
        'email',
    ];
    const allFields = $derived([
        ...(selectedPlan?.form_template?.fields || []).filter(
            (f: any) => !hardcodedFields.includes(f.name),
        ),
        ...(selectedPlan?.extra_fields || []).filter(
            (f: any) => !hardcodedFields.includes(f.name),
        ),
    ]);

    function selectPlan(plan: any) {
        selectedPlan = plan;

        // Calculate hasMembersField locally to avoid reactive race
        const fields = [
            ...(plan?.form_template?.fields || []),
            ...(plan?.extra_fields || []),
        ];
        const hasMembers = fields.some((f) => f.name === 'members');

        if (!hasMembers) {
            currentStep = 2;
            setTimeout(
                () => window.scrollTo({ top: 0, behavior: 'smooth' }),
                0,
            );
        } else {
            setTimeout(() => {
                const el = document.getElementById('members-section');
                if (el)
                    el.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }, 0);
        }
    }

    function nextStep() {
        if (hasMembersField && selectedMembers.length === 0) {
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
            document
                .getElementById('field-mobile')
                ?.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return;
        }

        if (form.whatsapp && !/^\d{10}$/.test(form.whatsapp)) {
            formMessage = {
                message: 'WhatsApp number must be exactly 10 digits.',
                type: 'error',
                data: {},
            };
            document
                .getElementById('field-whatsapp')
                ?.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return;
        }

        if (form.pincode && form.pincode.toString().length < 6) {
            formMessage = {
                message: 'Pincode must be at least 6 digits.',
                type: 'error',
                data: {},
            };
            document
                .getElementById('field-pincode')
                ?.scrollIntoView({ behavior: 'smooth', block: 'center' });
            return;
        }

        // Sync members and plan details right before submit
        if (hasMembersField) {
            form.members = selectedMembers;
        }
        form.plan_id = selectedPlan?.id || '';
        form.solution_id = solution.id;

        isProcessing = true;
        router.post('/quote-request', form as any, {
            preserveScroll: true,
            onSuccess: () => {
                currentStep = 3;
                const initial = getInitialData();
                Object.keys(initial).forEach(
                    (k) => ((form as any)[k] = initial[k]),
                );
                formErrors = {};
                setTimeout(() => {
                    document
                        .getElementById('thank-you-section')
                        ?.scrollIntoView({ behavior: 'smooth' });
                }, 100);
            },
            onError: (errors: Record<string, string>) => {
                formErrors = errors;
                formMessage = {
                    message: 'Submission failed. Please check the errors.',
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

<AppHead title={solution.name + ' Plans'}>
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
    {#if formMessage.message}
        <div
            class="px-4 py-3 rounded-2xl border fixed top-24 right-10 z-[100] shadow-2xl backdrop-blur-md animate-in slide-in-from-right duration-300 max-w-md"
            style={formMessage.type === 'success'
                ? 'background: linear-gradient(135deg, rgba(166, 124, 0, 0.1), rgba(27, 67, 50, 0.05)); color: #A67C00; border: 1px solid rgba(166, 124, 0, 0.3);'
                : 'background-color: rgba(214, 32, 73, 0.1); color: #d62049; border: 1px solid rgba(214, 32, 73, 0.3);'}
        >
            <div class="flex items-center justify-between gap-4">
                <div class="flex items-center gap-2">
                    {#if formMessage.type === 'success'}
                        <CheckCircle2 class="w-4 h-4" />
                    {:else}
                        <X class="w-4 h-4" />
                    {/if}
                    <span class="font-bold text-sm tracking-tight"
                        >{formMessage.message}</span
                    >
                </div>
                <button
                    onclick={() =>
                        (formMessage = { message: '', type: '', data: {} })}
                    class="p-1 hover:bg-black/5 rounded-full transition-colors"
                    ><X class="w-4 h-4" /></button
                >
            </div>
            {#if formMessage.type === 'error' && Object.keys(formMessage.data).length > 0}
                <ul
                    class="mt-2 text-xs font-semibold list-disc list-inside opacity-80"
                >
                    {#each Object.values(formMessage.data) as error, index (error)}
                        <li id="error-{index}">{error}</li>
                    {/each}
                </ul>
            {/if}
        </div>
    {/if}

    <main
        class="min-h-screen pt-12 pb-12 bg-gradient-to-b from-neutral-50/50 via-white to-white relative overflow-hidden"
    >
        <!-- Decorative Background -->
        <div class="absolute inset-0 pointer-events-none">
            <div
                class="absolute top-0 right-0 w-96 h-96 bg-[#A67C00]/5 rounded-full blur-3xl"
            ></div>
            <div
                class="absolute bottom-0 left-0 w-80 h-80 bg-[#1B4332]/5 rounded-full blur-3xl"
            ></div>
        </div>

        <div class="container mx-auto px-4 max-w-8xl relative z-10">
            <!-- Progress Indicator -->
            <div
                class="flex justify-between items-center mb-16 max-w-xl mx-auto relative px-4"
            >
                <!-- Line -->
                <div
                    class="absolute top-[22px] left-8 right-8 h-[2px] bg-neutral-200 rounded-full z-0"
                ></div>
                <div
                    class="absolute top-[22px] left-8 h-[2px] bg-gradient-to-r from-[#A67C00] to-[#1B4332] transition-all duration-700 rounded-full z-0"
                    style="width: {(currentStep - 1) *
                        45}%; max-width: calc(100% - 64px)"
                ></div>

                {#each ['Solutions', 'Details', 'Complete'] as step, i (step)}
                    <div
                        class="flex flex-col items-center gap-3 relative z-10 bg-white/80 backdrop-blur-sm px-2 rounded-full"
                        transition:fly={{
                            y: 20,
                            delay: i * 100,
                            duration: 400,
                        }}
                    >
                        <div
                            class="size-11 rounded-full flex items-center justify-center font-black text-xs transition-all duration-500 border-2"
                            class:bg-gradient-to-r={currentStep > i}
                            class:from-[#A67C00]={currentStep > i}
                            class:to-[#1B4332]={currentStep > i}
                            class:text-white={currentStep > i}
                            class:border-[#A67C00]={currentStep > i}
                            class:bg-white={currentStep <= i}
                            class:text-neutral-400={currentStep <= i}
                            class:border-neutral-200={currentStep <= i}
                            class:shadow-lg={currentStep === i + 1}
                            class:scale-110={currentStep === i + 1}
                            style={currentStep === i + 1
                                ? 'box-shadow: 0 0 0 4px rgba(166, 124, 0, 0.2);'
                                : ''}
                        >
                            {#if currentStep > i + 1}
                                <CheckCircle2 class="w-5 h-5" />
                            {:else}
                                {i + 1}
                            {/if}
                        </div>
                        <span
                            class="text-[9px] font-black uppercase tracking-widest transition-colors"
                            class:text-[#A67C00]={currentStep === i + 1}
                            class:text-neutral-400={currentStep !== i + 1}
                            >{step}</span
                        >
                    </div>
                {/each}
            </div>

            {#if currentStep === 1}
                <!-- Step 1: Solutions -->
                <div
                    class="bg-white rounded-[3rem] border border-neutral-100 shadow-2xl p-8 md:p-12 space-y-12"
                    transition:fly={{ y: 30, duration: 500 }}
                >
                    <div class="text-center space-y-3">
                        <div class="py-2">
                            <a
                                href="/all-products"
                                class="inline-flex items-center gap-2 text-[#A67C00] hover:text-[#1B4332] transition-colors group"
                            >
                                <ChevronLeft
                                    class="size-5 group-hover:-translate-x-0.5 transition-transform"
                                />
                                Back to Products
                            </a>
                        </div>
                        <div class="inline-block">
                            <Badge
                                class="bg-[#A67C00]/10 text-[#A67C00] border-[#A67C00]/20 px-4 py-1.5 text-[10px] font-bold rounded-full"
                            >
                                <Sparkles class="w-3 h-3 inline mr-1" />
                                Choose Your Protection
                            </Badge>
                        </div>
                        <h2
                            class="text-3xl font-black text-neutral-900 tracking-tight"
                        >
                            Choose Your Plan
                        </h2>
                        <p class="text-neutral-500 font-medium text-sm">
                            Select the best solution from our {solution.name} range.
                        </p>
                    </div>

                    <div class="flex flex-row flex-wrap justify-center gap-4">
                        {#each plans as plan, index (plan.id)}
                            <button
                                onclick={() => selectPlan(plan)}
                                class="group relative p-5 w-[160px] h-[160px] rounded-4xl border-2 transition-all duration-500 text-left hover:shadow-xl hover:-translate-y-1 overflow-hidden flex flex-col justify-between"
                                class:border-[#A67C00]={selectedPlan?.id ===
                                    plan.id}
                                class:bg-gradient-to-br={selectedPlan?.id ===
                                    plan.id}
                                class:from-[#A67C00]={selectedPlan?.id ===
                                    plan.id}
                                class:to-[#1B4332]={selectedPlan?.id ===
                                    plan.id}
                                class:border-neutral-200={selectedPlan?.id !==
                                    plan.id}
                                class:bg-white={selectedPlan?.id !== plan.id}
                                transition:fly={{
                                    y: 20,
                                    delay: index * 50,
                                    duration: 400,
                                }}
                            >
                                <div class="space-y-4">
                                    <div
                                        class={selectedPlan?.id === plan.id
                                            ? 'text-white'
                                            : 'text-[#A67C00]'}
                                    >
                                        <CalendarCheck class="w-8 h-8" />
                                    </div>

                                    <h3
                                        class="text-[12px] tracking-tight leading-tight transition-colors line-clamp-3"
                                        class:text-white={selectedPlan?.id ===
                                            plan.id}
                                        class:text-neutral-800={selectedPlan?.id !==
                                            plan.id}
                                    >
                                        {plan.name}
                                    </h3>
                                </div>

                                {#if selectedPlan?.id === plan.id}
                                    <div class="absolute top-2 right-2">
                                        <CheckCircle2
                                            class="w-4 h-4 text-white/80"
                                        />
                                    </div>
                                {/if}

                                <!-- Bottom Right Blob with Arrow -->
                                <div
                                    class="absolute bottom-0 right-0 w-12 h-12 flex items-center justify-center rounded-tl-3xl transition-all
    {selectedPlan?.id === plan.id ? 'bg-white/20' : 'bg-neutral-100'}"
                                >
                                  <ArrowRight
    class={`w-5 h-5 flex-none ${
        selectedPlan?.id === plan.id
            ? 'text-white'
            : 'text-neutral-400'
    }`}
/>
                                </div>
                            </button>
                        {/each}
                    </div>

                    {#if selectedPlan && hasMembersField}
                        <div
                            id="members-section"
                            class="pt-12 border-t border-neutral-100 space-y-8"
                            transition:fly={{ y: 20, duration: 400 }}
                        >
                            <div class="text-center">
                                <h3
                                    class="text-2xl font-black text-neutral-900 tracking-tight mb-2"
                                >
                                    Select Individuals
                                </h3>
                                <p
                                    class="text-neutral-500 font-medium text-xs uppercase tracking-widest"
                                >
                                    Who do you want to secure? Tap to select.
                                </p>
                            </div>
                            <div class="flex flex-wrap gap-6 justify-center">
                                {#each Individuals as individual, index (individual)}
                                    <DynamicBadge
                                        bind:sonCount
                                        bind:daughterCount
                                        {individual}
                                        bind:selectedMembers
                                    />
                                {/each}
                            </div>
                        </div>
                    {/if}

                    {#if selectedPlan && hasMembersField}
                        <div class="pt-8 flex justify-center">
                            <Button
                                onclick={nextStep}
                                class="rounded-full px-16 py-8 bg-gradient-to-r from-[#A67C00] to-[#1B4332] hover:shadow-xl text-white font-black h-auto text-lg shadow-2xl shadow-[#A67C00]/20 group transition-all duration-300 hover:scale-105"
                            >
                                Continue to Details
                                <Search
                                    class="ml-2 w-5 h-5 group-hover:scale-110 transition-transform"
                                />
                            </Button>
                        </div>
                    {/if}
                </div>
            {:else if currentStep === 2}
                <!-- Step 2: Form with Image Sidecard -->
                <div
                    class="bg-white rounded-[3rem] border border-neutral-100 shadow-2xl overflow-hidden"
                    transition:fly={{ y: 30, duration: 500 }}
                >
                    <div class="grid grid-cols-1 lg:grid-cols-2">
                        <!-- Left: The Form -->
                        <div class="p-6 md:p-10">
                            {#if showKeyPoints}
                                <div
                                    class="fixed inset-0 z-[200] flex items-center justify-center p-4"
                                    transition:fade={{ duration: 200 }}
                                >
                                    <div
                                        role="button"
                                        tabindex="0"
                                        onkeydown={(e) =>
                                            e.key === 'Escape' &&
                                            (showKeyPoints = false)}
                                        onclick={() => (showKeyPoints = false)}
                                        class="absolute inset-0 bg-neutral-900/60 backdrop-blur-sm"
                                    ></div>
                                    <div
                                        class="relative bg-white rounded-[2.5rem] shadow-2xl w-full max-w-lg overflow-hidden border border-neutral-100"
                                        transition:scale={{ duration: 300 }}
                                    >
                                        <div
                                            class="p-4 relative border-b border-neutral-100"
                                        >
                                            <button
                                                onclick={() =>
                                                    (showKeyPoints = false)}
                                                class="absolute top-4 right-4 p-2 rounded-full hover:bg-neutral-100 transition-colors"
                                            >
                                                <X
                                                    class="w-5 h-5 text-neutral-500"
                                                />
                                            </button>
                                            <div
                                                class="flex items-center gap-3"
                                            >
                                                <Shield
                                                    class="w-5 h-5 text-[#A67C00]"
                                                />
                                                <h3
                                                    class="text-lg font-bold text-neutral-900"
                                                >
                                                    {selectedPlan?.name}
                                                </h3>
                                            </div>
                                        </div>
                                        <div
                                            class="py-6 px-6 max-h-[60vh] overflow-y-auto"
                                        >
                                            <h3
                                                class="text-xl font-bold tracking-tight mb-4 text-neutral-800"
                                            >
                                                Key Points
                                            </h3>
                                            <ol class="space-y-3">
                                                {#each (selectedPlan?.key_points || '')
                                                    .split('\n')
                                                    .filter( (p) => p.trim(), ) as point, i}
                                                    <li
                                                        class="flex items-start gap-3 rounded-xl transition-colors hover:bg-[#A67C00]/5 group p-2"
                                                    >
                                                        <span
                                                            class="flex-none size-6 rounded-lg bg-[#A67C00]/10 text-[#A67C00] flex items-center justify-center text-xs font-black group-hover:bg-[#A67C00] group-hover:text-white transition-colors"
                                                        >
                                                            {i + 1}
                                                        </span>
                                                        <span
                                                            class="text-neutral-700 text-sm leading-relaxed"
                                                            >{point}</span
                                                        >
                                                    </li>
                                                {/each}
                                            </ol>
                                            <p
                                                class="mt-6 text-[10px] text-neutral-400 italic"
                                            >
                                                Please refer Terms &
                                                Conditions/Disclaimers for
                                                details
                                            </p>
                                        </div>
                                        <div
                                            class="p-4 bg-neutral-50 border-t border-neutral-100"
                                        >
                                            <Button
                                                onclick={() =>
                                                    (showKeyPoints = false)}
                                                class="rounded-full px-8 py-3 bg-neutral-900 hover:bg-neutral-800 text-white font-bold h-auto text-sm w-full"
                                            >
                                                Got it, thanks!
                                            </Button>
                                        </div>
                                    </div>
                                </div>
                            {/if}

                            <form
                                onsubmit={(e) => {
                                    e.preventDefault();
                                    submitForm();
                                }}
                                class="space-y-8"
                            >
                                <div class="space-y-6">
                                    <div class="flex flex-col gap-4">
                                        <div>
                                            <div
                                                class="flex justify-between items-center flex-wrap gap-3 mb-4"
                                            >
                                                <Button
                                                    onclick={() =>
                                                        (currentStep = 1)}
                                                    variant="ghost"
                                                    class="rounded-full px-4 py-2 font-black h-auto text-neutral-400 hover:text-neutral-900"
                                                >
                                                    <ChevronLeft
                                                        class="mr-2 w-5 h-5"
                                                    /> Back
                                                </Button>

                                                {#if selectedPlan?.key_points}
                                                    <button
                                                        type="button"
                                                        onclick={() =>
                                                            (showKeyPoints = true)}
                                                        class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-[#A67C00]/10 text-[#A67C00] hover:bg-[#A67C00]/20 transition-all duration-300 font-bold text-[10px] tracking-widest uppercase group"
                                                    >
                                                        <Info
                                                            class="w-3.5 h-3.5 group-hover:scale-110 transition-transform"
                                                        />
                                                        Key Features
                                                    </button>
                                                {/if}
                                            </div>
                                            <div>
                                                <h2
                                                    class="text-2xl font-black text-neutral-900 tracking-tight"
                                                >
                                                    {selectedPlan?.name}
                                                </h2>
                                                <p
                                                    class="text-neutral-500 font-medium text-sm mt-1"
                                                >
                                                    Please provide details to
                                                    know your premium and other
                                                    benefits
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="grid grid-cols-1 gap-5">
                                        <UniversalInput
                                            id="field-name"
                                            label="Full Name"
                                            type="text"
                                            bind:value={form.name}
                                            required
                                        />
                                        <UniversalInput
                                            id="field-mobile"
                                            label="Mobile Number"
                                            type="tel"
                                            bind:value={form.mobile}
                                            required
                                        />
                                        <UniversalInput
                                            id="field-whatsapp"
                                            label="WhatsApp Number"
                                            type="tel"
                                            bind:value={form.whatsapp}
                                        />
                                        <UniversalInput
                                            id="field-pincode"
                                            label="Pincode"
                                            type="number"
                                            bind:value={form.pincode}
                                            required
                                        />
                                        <UniversalInput
                                            id="field-email"
                                            label="Email Address"
                                            type="email"
                                            bind:value={form.email}
                                        />
                                    </div>

                                    {#if allFields.length > 0}
                                        <div class="grid grid-cols-1 gap-5">
                                            {#each allFields as field, i (field.name)}
                                                {#if field.type === 'radio'}
                                                    <div
                                                        class="bg-neutral-50 rounded-xl p-4"
                                                    >
                                                        <ToggleSwitch
                                                            types={typeof field.options ===
                                                            'string'
                                                                ? JSON.parse(
                                                                      field.options ||
                                                                          '["Yes", "No"]',
                                                                  )
                                                                : Array.isArray(
                                                                        field.options,
                                                                    )
                                                                  ? field.options
                                                                  : [
                                                                        'Yes',
                                                                        'No',
                                                                    ]}
                                                            bind:selected={
                                                                form[field.name]
                                                            }
                                                        />
                                                    </div>
                                                {:else if field.type === 'textarea'}
                                                    <div
                                                        class="space-y-2 flex flex-col"
                                                    >
                                                        <label
                                                            for={`field-${field.name}`}
                                                            class="text-[10px] font-black uppercase tracking-widest text-neutral-500 ml-1"
                                                            >{field.label}</label
                                                        >
                                                        <textarea
                                                            id={`field-${field.name}`}
                                                            bind:value={
                                                                form[field.name]
                                                            }
                                                            required={!!field.is_required}
                                                            class="w-full bg-neutral-50 border-2 border-neutral-100 rounded-2xl p-5 font-medium h-28 focus:border-[#A67C00] focus:ring-1 focus:ring-[#A67C00] focus:bg-white outline-none transition-all"
                                                        ></textarea>
                                                    </div>
                                                {:else if field.type === 'date'}
                                                    <DatePicker
                                                        id={`field-${field.name}`}
                                                        label={field.label}
                                                        bind:value={
                                                            form[field.name]
                                                        }
                                                        required={!!field.is_required}
                                                        class="w-full"
                                                    />
                                                {:else if field.type === 'amount'}
                                                    <AmountInput
                                                        id={`field-${field.name}`}
                                                        label={field.label}
                                                        bind:value={
                                                            form[field.name]
                                                        }
                                                        required={!!field.is_required}
                                                        class="w-full"
                                                    />
                                                {:else}
                                                    <UniversalInput
                                                        id={`field-${field.name}`}
                                                        label={field.label}
                                                        type={field.type}
                                                        bind:value={
                                                            form[field.name]
                                                        }
                                                        required={!!field.is_required}
                                                        options={field.type ===
                                                        'select'
                                                            ? typeof field.options ===
                                                              'string'
                                                                ? JSON.parse(
                                                                      field.options ||
                                                                          '[]',
                                                                  )
                                                                : field.options ||
                                                                  []
                                                            : []}
                                                    />
                                                {/if}
                                            {/each}
                                        </div>
                                    {/if}

                                    <!-- DOB details if members field exists -->
                                    {#if hasMembersField && selectedMembers.length > 0}
                                        <div
                                            class="pt-8 border-t border-neutral-100 space-y-6"
                                        >
                                            <div>
                                                <h2
                                                    class="text-2xl font-black text-neutral-900 tracking-tight mb-2"
                                                >
                                                    Member Details
                                                </h2>
                                                <p
                                                    class="text-neutral-500 font-medium text-xs uppercase tracking-widest"
                                                >
                                                    Selected personage dates of
                                                    birth.
                                                </p>
                                            </div>
                                            <div class="grid grid-cols-1 gap-3">
                                                {#each selectedMembers as member, i (member.type)}
                                                    <div
                                                        class="bg-neutral-50 p-4 rounded-2xl border border-neutral-100 space-y-2"
                                                    >
                                                        <p
                                                            class="text-[10px] font-black uppercase text-neutral-500 tracking-widest"
                                                        >
                                                            {member.type.replace(
                                                                '-',
                                                                ' ',
                                                            )}
                                                            {selectedMembers.filter(
                                                                (m) =>
                                                                    m.type ===
                                                                    member.type,
                                                            ).length > 1
                                                                ? selectedMembers.filter(
                                                                      (
                                                                          m,
                                                                          idx,
                                                                      ) =>
                                                                          m.type ===
                                                                              member.type &&
                                                                          idx <=
                                                                              i,
                                                                  ).length
                                                                : ''}
                                                        </p>
                                                        <DatePicker
                                                            id={`dob-${i}`}
                                                            label="Date of Birth"
                                                            bind:value={
                                                                member.dob
                                                            }
                                                            required
                                                        />
                                                    </div>
                                                {/each}
                                            </div>
                                        </div>
                                    {/if}

                                    <div
                                        class="pt-8 border-t border-neutral-100 flex flex-col md:flex-row gap-4"
                                    >
                                        <Button
                                            onclick={() => (currentStep = 1)}
                                            variant="ghost"
                                            class="rounded-full px-6 py-3 font-black h-auto text-neutral-500 hover:text-neutral-900 order-2 md:order-1 border border-neutral-200"
                                        >
                                            <ChevronLeft class="mr-2 w-5 h-5" /> Back
                                        </Button>
                                        <Button
                                            type="submit"
                                            disabled={isProcessing}
                                            class="flex-1 rounded-full py-3 bg-gradient-to-r from-[#A67C00] to-[#1B4332] hover:shadow-xl text-white font-bold h-auto text-base shadow-xl shadow-[#A67C00]/20 order-1 md:order-2 transition-all duration-300 hover:scale-[1.02]"
                                        >
                                            {isProcessing
                                                ? 'Submitting...'
                                                : 'Request For Quote'}
                                        </Button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <!-- Right: The Image -->
                        <div class="hidden lg:block relative min-h-full">
                            <img
                                src="/assets/images/form-image.jpg"
                                alt="Plan Selection"
                                class="absolute inset-0 w-full h-full object-cover"
                            />
                            <div
                                class="absolute inset-0 bg-gradient-to-t from-black/30 via-transparent to-transparent"
                            ></div>
                            <div class="absolute bottom-12 left-12 right-12">
                                <div
                                    class="bg-white/10 backdrop-blur-md p-8 rounded-4xl border border-white/20 text-white shadow-2xl"
                                >
                                    <TrendingUp
                                        class="w-8 h-8 mb-4 text-[#A67C00]"
                                    />
                                    <h4
                                        class="text-2xl font-black mb-2 leading-tight tracking-tight"
                                    >
                                        Protect What <br /> Matters Most
                                    </h4>
                                    <p
                                        class="text-white/80 font-medium text-sm leading-relaxed"
                                    >
                                        Join thousands who trust Sampatti Path
                                        for their comprehensive insurance needs.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            {:else if currentStep === 3}
                <!-- Step 3: Success -->
                <div
                    id="thank-you-section"
                    class="bg-white rounded-[3rem] border border-neutral-100 shadow-2xl p-12 text-center space-y-8 py-20"
                    transition:fly={{ y: 30, duration: 500 }}
                >
                    <div
                        class="size-24 rounded-full flex items-center justify-center mx-auto border-4"
                        style="background: linear-gradient(135deg, rgba(166, 124, 0, 0.1), rgba(27, 67, 50, 0.05)); border-color: #A67C00;"
                    >
                        <CheckCircle2 class="w-12 h-12 text-[#A67C00]" />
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
                            Thank you for showing your interest. We will get
                            back to you soon with detailed quotation.
                        </p>
                    </div>
                    <div class="pt-4">
                        <a
                            href="/all-products"
                            class="inline-flex items-center rounded-full px-12 py-5 bg-gradient-to-r from-[#A67C00] to-[#1B4332] hover:shadow-xl text-white font-black h-auto text-base shadow-2xl transition-all hover:scale-105"
                        >
                            <ChevronLeft class="w-5 h-5 mr-2" /> Back to Products
                        </a>
                    </div>
                </div>
            {/if}
        </div>
    </main>
</GuestLayout>

<style>
    :global(body) {
        font-family: 'Poppins', sans-serif;
    }
</style>
