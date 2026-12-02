<script setup lang="ts">
/**
 * Símbolo do NutriFlow: uma folha cuja nervura é uma curva de fluxo
 * subindo de ponta a ponta — nutrição + acompanhamento contínuo.
 */
withDefaults(defineProps<{ size?: number | string }>(), { size: 28 });
</script>

<template>
  <svg :width="size" :height="size" viewBox="0 0 32 32" fill="none" aria-hidden="true" focusable="false">
    <path d="M3 29V17A14 14 0 0 1 17 3h12v12A14 14 0 0 1 15 29Z" style="fill: var(--nf-menta)" />
    <path d="M7 25C11 22 12.5 17 16 16.5s5.5 1 8.5-8" stroke-width="3" stroke-linecap="round" style="stroke: var(--nf-floresta)" />
  </svg>
</template>
