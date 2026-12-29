<script setup lang="ts">
import { fmt } from '@/lib/demo';
import { computed } from 'vue';

const props = defineProps<{ atual: number; meta: number }>();
const R = 52;
const C = 2 * Math.PI * R;
const pct = computed(() => Math.min(props.atual / props.meta, 1));
const restante = computed(() => Math.max(props.meta - props.atual, 0));
</script>

<template>
  <figure
    class="relative mx-auto aspect-square w-full max-w-[220px]"
    role="img"
    :aria-label="`Calorias de hoje: ${fmt.int(atual)} de ${fmt.int(meta)} kcal`"
  >
    <svg viewBox="0 0 120 120" class="size-full -rotate-90">
      <circle cx="60" cy="60" :r="R" fill="none" stroke-width="10" style="stroke: var(--nf-floresta-2)" />
      <circle
        cx="60"
        cy="60"
        :r="R"
        fill="none"
        stroke-width="10"
        stroke-linecap="round"
        style="stroke: var(--nf-menta); transition: stroke-dashoffset 700ms ease"
        :stroke-dasharray="C"
        :stroke-dashoffset="C * (1 - pct)"
      />
    </svg>
    <figcaption class="absolute inset-0 flex flex-col items-center justify-center text-center">
      <span class="num text-5xl leading-none font-bold text-white">{{ fmt.int(atual) }}</span>
      <span class="mt-1 text-sm text-neblina">de {{ fmt.int(meta) }} kcal</span>
      <span class="mt-2 rounded-full bg-floresta-2 px-2.5 py-0.5 text-xs font-semibold text-menta">
        faltam {{ fmt.int(restante) }}
      </span>
    </figcaption>
  </figure>
</template>
