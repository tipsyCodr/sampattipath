<script lang="ts">
    let {
        class: className = '',
        ...rest
    }: {
        class?: string;
        [key: string]: unknown;
    } = $props();
</script>

<!-- import this public/assets/images/logo.svg -->
<img src="/assets/images/sampatiPathLogo.png" alt="Logo" class={className} {...rest} />
