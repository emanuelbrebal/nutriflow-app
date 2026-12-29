<script setup lang="ts">
import NumberFlow from '@number-flow/vue';
import { Droplet, Leaf, Target } from 'lucide-vue-next';
import { motion } from 'motion-v';
import { onMounted, ref } from 'vue';

const kcal = ref(0);
const progresso = ref(0);
onMounted(() =>
    setTimeout(() => {
        kcal.value = 1240;
        progresso.value = 0.62;
    }, 450),
);

const barras = [
    { l: 'Proteínas', v: 59, c: 'var(--nf-proteina)' },
    { l: 'Carboidratos', v: 59, c: 'var(--nf-carbo)' },
    { l: 'Gorduras', v: 57, c: 'var(--nf-gordura)' },
];
const C = 2 * Math.PI * 50;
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
                <p class="font-display text-lg font-bold">Hoje</p>
                <span class="rounded-full bg-menta-claro px-2.5 py-1 text-xs font-bold text-floresta">12 dias seguidos</span>
            </div>
            <div class="mt-4 grid grid-cols-[auto_1fr] items-center gap-5">
                <svg viewBox="0 0 120 120" class="size-28 -rotate-90 sm:size-36">
                    <circle cx="60" cy="60" r="50" fill="none" stroke-width="12" style="stroke: var(--nf-menta-claro)" />
                    <circle
                        cx="60"
                        cy="60"
                        r="50"
                        fill="none"
                        stroke-width="12"
                        stroke-linecap="round"
                        :stroke-dasharray="C"
                        :stroke-dashoffset="C * (1 - progresso)"
                        style="stroke: var(--nf-menta); transition: stroke-dashoffset 1.4s cubic-bezier(0.22, 1, 0.36, 1)"
                    />
                </svg>
                <div>
                    <NumberFlow :value="kcal" locales="pt-BR" class="num text-4xl leading-none font-bold sm:text-5xl" />
                    <p class="mt-1 text-sm text-tinta-2">de 2.000 kcal</p>
                </div>
            </div>
            <div class="mt-5 space-y-3">
                <div v-for="(b, i) in barras" :key="b.l">
                    <div class="flex justify-between text-xs font-semibold">
                        <span>{{ b.l }}</span
                        ><span class="text-tinta-2">{{ b.v }}%</span>
                    </div>
                    <div class="mt-1 h-2 overflow-hidden rounded-full bg-muted">
                        <motion.div
                            class="h-full origin-left rounded-full"
                            :style="{ background: b.c, width: `${b.v}%` }"
                            :initial="{ scaleX: 0 }"
                            :animate="{ scaleX: 1 }"
                            :transition="{ duration: 1.1, delay: 0.6 + i * 0.12, ease: [0.22, 1, 0.36, 1] }"
                        />
                    </div>
                </div>
            </div>
        </motion.div>

        <div class="absolute -top-7 right-6 lg:right-auto lg:-left-6">
            <div class="flex size-14 -rotate-6 items-center justify-center rounded-2xl bg-proteina shadow-float">
                <Target class="size-7 text-floresta" />
            </div>
        </div>
        <div class="absolute -right-3 -bottom-8 lg:right-6 lg:-bottom-12">
            <div class="flex size-14 rotate-6 items-center justify-center rounded-2xl bg-agua shadow-float">
                <Droplet class="size-7 text-white" />
            </div>
        </div>
        <div class="absolute top-1/2 -left-8 hidden rotate-12 lg:block">
            <div class="flex size-12 items-center justify-center rounded-2xl bg-menta shadow-float">
                <Leaf class="size-6 text-floresta" />
            </div>
        </div>
    </div>
</template>
