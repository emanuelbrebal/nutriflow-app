<script setup lang="ts">
import NumberFlow from '@number-flow/vue';
import { Leaf, Target, TrendingUp } from 'lucide-vue-next';
import { motion } from 'motion-v';
import { onMounted, ref } from 'vue';

const kcal = ref(0);
const montado = ref(false);
onMounted(() =>
    setTimeout(() => {
        kcal.value = 1154;
        montado.value = true;
    }, 450),
);

const C = 2 * Math.PI * 50;
const macros = [
    { l: 'Proteínas', g: '115 g', v: 0.41, inicio: 0, c: 'var(--nf-proteina)' },
    { l: 'Carboidratos', g: '124 g', v: 0.43, inicio: 0.41, c: 'var(--nf-carbo)' },
    { l: 'Gorduras', g: '20 g', v: 0.16, inicio: 0.84, c: 'var(--nf-gordura)' },
];
</script>

<template>
    <div class="relative mx-auto w-full max-w-md lg:max-w-none" aria-hidden="true">
        <motion.div
            class="relative rounded-3xl bg-superficie p-5 text-tinta shadow-float lg:-mr-20"
            :initial="{ opacity: 0, y: 60, rotate: 4 }"
            :animate="{ opacity: 1, y: 0, rotate: -1 }"
            :transition="{ type: 'spring', stiffness: 70, damping: 16, delay: 0.15 }"
        >
            <div class="flex items-center justify-between">
                <p class="font-display text-lg font-bold">Plano de hoje</p>
                <span class="rounded-full bg-menta-claro px-2.5 py-1 text-xs font-bold text-floresta">4 refeições</span>
            </div>
            <div class="mt-4 flex flex-wrap items-center gap-5">
                <svg viewBox="0 0 120 120" class="size-28 -rotate-90 sm:size-36">
                    <circle cx="60" cy="60" r="50" fill="none" stroke-width="12" style="stroke: var(--nf-menta-claro)" />
                    <circle
                        v-for="m in macros"
                        :key="m.l"
                        cx="60"
                        cy="60"
                        r="50"
                        fill="none"
                        stroke-width="12"
                        :stroke-dasharray="`${montado ? m.v * C - 2 : 0} ${C}`"
                        :stroke-dashoffset="-m.inicio * C"
                        :style="{ stroke: m.c, transition: 'stroke-dasharray 1.1s cubic-bezier(0.22, 1, 0.36, 1)' }"
                    />
                </svg>
                <div>
                    <NumberFlow :value="kcal" locales="pt-BR" class="num text-4xl leading-none font-bold sm:text-5xl" />
                    <p class="mt-1 text-sm text-tinta-2">kcal no dia</p>
                </div>
            </div>
            <div class="mt-5 space-y-3">
                <div v-for="(b, i) in macros" :key="b.l">
                    <div class="flex justify-between text-xs font-semibold">
                        <span>{{ b.l }}</span
                        ><span class="text-tinta-2">{{ b.g }}</span>
                    </div>
                    <div class="mt-1 h-2 overflow-hidden rounded-full bg-muted">
                        <motion.div
                            class="h-full origin-left rounded-full"
                            :style="{ background: b.c, width: `${b.v * 100}%` }"
                            :initial="{ scaleX: 0 }"
                            :animate="{ scaleX: 1 }"
                            :transition="{ duration: 1.1, delay: 0.6 + i * 0.12, ease: [0.22, 1, 0.36, 1] }"
                        />
                    </div>
                </div>
            </div>
        </motion.div>

        <div class="absolute -top-9 left-1/2 lg:-top-7 lg:-left-6">
            <div class="flex size-14 -rotate-6 items-center justify-center rounded-2xl bg-proteina shadow-float">
                <Target class="size-7 text-floresta" />
            </div>
        </div>
        <div class="absolute right-2 -bottom-10 lg:right-6 lg:-bottom-12">
            <div class="flex size-14 rotate-6 items-center justify-center rounded-2xl bg-agua shadow-float">
                <TrendingUp class="size-7 text-white" />
            </div>
        </div>
        <div class="absolute top-1/2 -left-8 hidden rotate-12 lg:block">
            <div class="flex size-12 items-center justify-center rounded-2xl bg-menta shadow-float">
                <Leaf class="size-6 text-floresta" />
            </div>
        </div>
    </div>
</template>
