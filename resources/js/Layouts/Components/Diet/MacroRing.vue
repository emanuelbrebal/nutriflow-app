<script setup lang="ts">
import { fmt } from '@/lib/format';
import { macroShare, type Macros } from '@/utils/nutrition';
import { computed } from 'vue';

const props = defineProps<{ totals: Macros }>();
const R = 52;
const C = 2 * Math.PI * R;

const partes = computed(() => {
    let inicio = 0;
    return macroShare(props.totals).map((m) => {
        const arco = { ...m, inicio };
        inicio += m.parte;
        return arco;
    });
});
</script>

<template>
    <figure
        class="relative mx-auto aspect-square w-full max-w-[220px]"
        role="img"
        :aria-label="`${fmt.int(totals.calories)} kcal no plano: ${partes.map((p) => `${p.label} ${Math.round(p.parte * 100)}%`).join(', ')}`"
    >
        <svg viewBox="0 0 120 120" class="size-full -rotate-90">
            <circle cx="60" cy="60" :r="R" fill="none" stroke-width="10" style="stroke: var(--nf-floresta-2)" />
            <circle
                v-for="p in partes"
                :key="p.label"
                cx="60"
                cy="60"
                :r="R"
                fill="none"
                stroke-width="10"
                :style="{ stroke: p.cor }"
                :stroke-dasharray="`${Math.max(p.parte * C - 2, 0)} ${C}`"
                :stroke-dashoffset="-p.inicio * C"
            />
        </svg>
        <figcaption class="absolute inset-0 flex flex-col items-center justify-center text-center" aria-hidden="true">
            <span class="num text-[min(3rem,14vw)] leading-none font-bold text-white">{{ fmt.int(totals.calories) }}</span>
            <span class="mt-1 text-sm text-neblina">kcal no dia</span>
        </figcaption>
    </figure>
</template>
