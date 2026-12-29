<script setup lang="ts">
import { fmt } from '@/lib/demo';
import { computed } from 'vue';

const props = defineProps<{ label: string; atual: number; meta: number; unidade: string; cor: string; compacto?: boolean }>();
const pct = computed(() => (props.atual / props.meta) * 100);
const estado = computed(() => (pct.value > 105 ? 'acima' : pct.value >= 95 ? 'ok' : 'abaixo'));
</script>

<template>
  <div>
    <div class="flex items-baseline justify-between gap-2" :class="compacto ? 'text-xs' : 'text-sm'">
      <span class="flex items-center gap-2 font-semibold text-neblina">
        <span class="size-2.5 rounded-full" :style="{ background: cor }" aria-hidden="true" />{{ label }}
      </span>
      <span class="num font-bold text-white">
        {{ fmt.int(atual) }}<span class="font-semibold text-neblina">/{{ fmt.int(meta) }}<template v-if="!compacto"> {{ unidade }}</template></span>
      </span>
    </div>
    <div
      class="mt-1.5 h-2 overflow-hidden rounded-full bg-floresta-2"
      role="meter"
      :aria-label="`${label}: ${fmt.int(atual)} de ${fmt.int(meta)} ${unidade}`"
      :aria-valuenow="atual"
      aria-valuemin="0"
      :aria-valuemax="meta"
    >
      <div class="h-full w-full origin-left rounded-full transition-transform duration-500" :style="{ transform: `scaleX(${Math.min(pct, 100) / 100})`, background: cor }" />
    </div>
    <p v-if="!compacto" class="mt-1 text-xs text-neblina">
      {{ estado === 'ok' ? 'Dentro da meta' : estado === 'acima' ? `${fmt.int(atual - meta)} ${unidade} acima` : `faltam ${fmt.int(meta - atual)} ${unidade}` }}
    </p>
  </div>
</template>
