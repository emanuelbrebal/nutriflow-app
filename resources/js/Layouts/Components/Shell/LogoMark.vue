<script setup lang="ts">
/**
 * Símbolo do NutriFlow: uma folha com um gráfico subindo no lugar da nervura —
 * nutrição + evolução acompanhada.
 */
withDefaults(defineProps<{ size?: number | string }>(), { size: 28 });
</script>

<template>
    <svg :width="size" :height="size" viewBox="0 0 32 32" fill="none" aria-hidden="true" focusable="false">
        <path d="M3 29V17A14 14 0 0 1 17 3h12v12A14 14 0 0 1 15 29Z" style="fill: var(--nf-menta)" />
        <path
            d="M8.5 23.5 13.5 17.5 17.5 20.5 23.5 11"
            stroke-width="3"
            stroke-linecap="round"
            stroke-linejoin="round"
            style="stroke: var(--nf-floresta)"
        />
    </svg>
</template>
