<script lang="ts">
    interface Props {
        id: string;
        label: string;
        value?: string | number;
        required?: boolean;
        prefix?: string;
        class?: string;
    }

    let {
        id,
        label = '',
        value = $bindable(),
        required = false,
        prefix = '₹',
        class: className = '',
    }: Props = $props();

    let focused = $state(false);
    let displayValue = $state('');
    let inputValue = $state('');

    let hasValue = $derived(
        displayValue !== '' && displayValue !== undefined && displayValue !== null,
    );

    $effect(() => {
        if (value !== '' && value !== undefined && value !== null) {
            const num = Number(String(value).replace(/,/g, ''));
            displayValue = num.toLocaleString('en-IN');
            inputValue = displayValue;
        } else {
            displayValue = '';
            inputValue = '';
        }
    });

    function handleInput(event: Event) {
        const target = event.target as HTMLInputElement;
        const input = target.value;
        const cleaned = input.replace(/[^0-9.]/g, ''); // Allow only digits and decimal point
        if (cleaned !== input) {
            inputValue = cleaned;
        }
        const raw = cleaned.replace(/,/g, '');
        if (raw === '' || /^\d+(\.\d*)?$/.test(raw)) {
            const num = parseFloat(raw);
            if (!isNaN(num)) {
                value = num;
                displayValue = num.toLocaleString('en-IN');
                inputValue = displayValue;
            } else if (raw === '') {
                value = '';
                displayValue = '';
                inputValue = '';
            }
        } else {
            // Invalid input, revert to current displayValue
            inputValue = displayValue;
        }
    }

    function numberToWords(value: string | number) {
        const raw = String(value).trim();
        if (!raw) return '';

        let numeric = Number(raw.replace(/,/g, ''));
        if (Number.isNaN(numeric)) return '';
        if (numeric === 0) return 'Zero Rupees';

        const sign = numeric < 0 ? 'Minus ' : '';
        numeric = Math.abs(numeric);

        const intPart = Math.floor(numeric);
        const decimalPart = Math.round((numeric - intPart) * 100);

        const ones = [
            '',
            'One',
            'Two',
            'Three',
            'Four',
            'Five',
            'Six',
            'Seven',
            'Eight',
            'Nine',
            'Ten',
            'Eleven',
            'Twelve',
            'Thirteen',
            'Fourteen',
            'Fifteen',
            'Sixteen',
            'Seventeen',
            'Eighteen',
            'Nineteen',
        ];

        const tens = [
            '',
            '',
            'Twenty',
            'Thirty',
            'Forty',
            'Fifty',
            'Sixty',
            'Seventy',
            'Eighty',
            'Ninety',
        ];

        function convert(n: number) {
            if (n < 20) return ones[n];
            const ten = Math.floor(n / 10);
            const one = n % 10;
            return `${tens[ten]}${one ? ` ${ones[one]}` : ''}`.trim();
        }

        function getWords(n: number): string {
            if (n === 0) return '';
            let words = '';
            if (n >= 10000000) {
                words += `${getWords(Math.floor(n / 10000000))} Crore `;
                n %= 10000000;
            }
            if (n >= 100000) {
                words += `${getWords(Math.floor(n / 100000))} Lakh `;
                n %= 100000;
            }
            if (n >= 1000) {
                words += `${getWords(Math.floor(n / 1000))} Thousand `;
                n %= 1000;
            }
            if (n >= 100) {
                words += `${convert(Math.floor(n / 100))} Hundred `;
                n %= 100;
            }
            if (n > 0) {
                words += convert(n);
            }
            return words.trim();
        }

        const rupees = `${sign}${getWords(intPart)} Rupees`;
        const paise = decimalPart ? ` and ${convert(decimalPart)} Paise` : '';

        return `${rupees}${paise}`;
    }
</script>

<div class="relative {className}">
    <label
        for={id}
        class="absolute left-4 transition-all z-10 duration-300 ease-in-out pointer-events-none text-neutral-400
            {focused || hasValue ? 'top-2 text-xs font-semibold text-blue-600' : 'top-1/3 left-10 -translate-y-1/2 text-base'}"
    >
        {label}
    </label>

    <div class="relative">
        {#if prefix}
            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-neutral-500">
                {prefix}
            </span>
        {/if}

        <input
            id={id}
            type="text"
            inputmode="decimal"
            aria-label={label}
            bind:value={inputValue}
            {required}
            class="w-full bg-neutral-50 border border-neutral-400 rounded-2xl px-4 pt-1 pb-1 transition-all duration-300 focus:border-blue-600 focus:bg-white {className} {focused || hasValue ? 'pt-6 pb-2 pl-12' : 'pt-2 pb-2 pl-12'}"
            onfocus={() => (focused = true)}
            onblur={() => (focused = false)}
            oninput={handleInput}
        />
    </div>

    <p class="mt-2 text-xs text-neutral-400 min-h-6">
        {#if value !== '' && value !== undefined && value !== null}
            {numberToWords(value)}
        {/if}
    </p>
</div>
