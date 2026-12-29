<script setup lang="ts">
import { hoje, semana } from '@/lib/demo';
import { Check, Circle, Minus } from 'lucide-vue-next';

// marca o dia batido quando as calorias ficam até 10% da meta
const dias = semana.map((d, i) => ({
  ...d,
  hoje: i === semana.length - 1,
  ok: Math.abs(d.calorias - hoje.calorias.meta) / hoje.calorias.meta <= 0.1,
}));
</script>

<template>
  <ol class="grid grid-cols-7 gap-1.5" aria-label="Metas de calorias na semana">
    <li v-for="d in dias" :key="d.dia" class="flex flex-col items-center gap-1.5">
      <span class="text-xs font-semibold text-tinta-2">{{ d.dia }}</span>
      <span
        class="flex size-9 items-center justify-center rounded-full text-xs font-bold"
        :class="d.hoje ? 'bg-floresta text-white' : d.ok ? 'bg-menta text-floresta' : 'border border-linha text-tinta-2'"
        :aria-label="`${d.dia}: ${d.hoje ? 'hoje' : d.ok ? 'meta batida' : 'fora da meta'}`"
      >
        <Circle v-if="d.hoje" class="size-2.5 fill-current" aria-hidden="true" />
        <Check v-else-if="d.ok" class="size-4" stroke-width="3" aria-hidden="true" />
        <Minus v-else class="size-4" aria-hidden="true" />
      </span>
    </li>
  </ol>
</template>
