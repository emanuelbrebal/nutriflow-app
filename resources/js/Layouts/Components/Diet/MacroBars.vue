<script setup lang="ts">
import { fmt } from '@/lib/format';
import { macroShare, type Macros } from '@/utils/nutrition';

defineProps<{ totals: Macros }>();
</script>

<template>
    <ul class="flex flex-col gap-3">
        <li v-for="m in macroShare(totals)" :key="m.label">
            <div class="flex flex-wrap items-baseline justify-between gap-x-2 text-sm">
                <span class="flex items-center gap-2 font-semibold text-neblina">
                    <span class="size-2.5 shrink-0 rounded-full" :style="{ background: m.cor }" aria-hidden="true" />{{ m.label }}
                </span>
                <span class="num font-bold whitespace-nowrap text-white">
                    {{ fmt.dec(m.gramas) }} g <span class="font-semibold text-neblina">· {{ Math.round(m.parte * 100) }}%</span>
                </span>
            </div>
            <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-floresta-2" aria-hidden="true">
                <div
                    class="h-full origin-left rounded-full transition-transform duration-500"
                    :style="{ transform: `scaleX(${m.parte})`, background: m.cor }"
                />
            </div>
        </li>
    </ul>
</template>
