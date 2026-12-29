<script setup lang="ts">
import { Progress } from '@/components/ui/progress';
import Sparkline from './Sparkline.vue';

defineProps<{
  label: string;
  valor: string;
  unidade: string;
  detalhe: string;
  pct: number;
  cor: string; // var(--nf-…)
  serie: number[];
}>();
</script>

<template>
  <article class="flex flex-col gap-3 rounded-2xl bg-superficie p-5 shadow-card">
    <header class="flex items-center justify-between gap-2">
      <h3 class="flex items-center gap-2 font-sans text-sm font-semibold text-tinta-2">
        <span class="size-2.5 rounded-full" :style="{ background: cor }" aria-hidden="true" />
        {{ label }}
      </h3>
      <span class="text-xs font-semibold text-tinta-2">{{ Math.round(pct) }}%</span>
    </header>
    <div class="flex items-end justify-between gap-3">
      <p class="num text-4xl leading-none font-bold text-tinta">
        {{ valor }}<span class="ml-1 text-base font-semibold text-tinta-2">{{ unidade }}</span>
      </p>
      <div class="w-24 shrink-0"><Sparkline :values="serie" :color="cor" /></div>
    </div>
    <Progress :model-value="Math.min(pct, 100)" :style="{ '--bar': cor }" :aria-label="`${label}: ${Math.round(pct)}% da meta`" />
    <p class="text-xs text-tinta-2">{{ detalhe }}</p>
  </article>
</template>
