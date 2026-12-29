<script setup lang="ts">
import { guardarNaUrl } from '@/lib/url';
import { ChartNoAxesCombined, ClipboardList, Salad, Target, UsersRound, UtensilsCrossed } from 'lucide-vue-next';
import { AnimatePresence, motion } from 'motion-v';
import { computed, ref, watch } from 'vue';

const perfis = {
    nutri: {
        rotulo: 'Nutricionista',
        titulo: 'Avaliação, dieta e evolução de cada paciente',
        itens: [
            {
                icon: ClipboardList,
                t: 'Registra peso, circunferências e dobras (Pollock 3). IMC, % de gordura, massa magra e gasto basal saem calculados.',
            },
            { icon: Salad, t: 'Monta a dieta por refeição e vê calorias e macros mudarem enquanto edita.' },
            { icon: UsersRound, t: 'Compara cada avaliação com a anterior: peso, % de gordura e massa magra.' },
        ],
        img: '/images/landing/historico-avaliacoes.webp',
        alt: 'Histórico de avaliações de uma paciente, com peso, percentual de gordura e a variação entre consultas',
    },
    paciente: {
        rotulo: 'Paciente',
        titulo: 'O plano de hoje e a evolução do corpo',
        itens: [
            { icon: UtensilsCrossed, t: 'Refeições do dia, com horário, quantidades e a próxima em destaque.' },
            { icon: Target, t: 'Calorias e macros de cada refeição e do dia.' },
            { icon: ChartNoAxesCombined, t: '% de gordura, peso e massa magra em gráfico, a cada avaliação.' },
        ],
        img: '/images/landing/painel-celular.webp',
        alt: 'Painel do paciente no celular: plano de 1.154 kcal e a próxima refeição',
    },
} as const;
type Chave = keyof typeof perfis;
const inicial = typeof window !== 'undefined' && new URLSearchParams(window.location.search).get('perfil') === 'paciente' ? 'paciente' : 'nutri';
const ativo = ref<Chave>(inicial);
watch(ativo, (v) => guardarNaUrl('perfil', v === 'nutri' ? null : v));
const p = computed(() => perfis[ativo.value]);

function teclado(e: KeyboardEvent) {
    if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') {
        ativo.value = ativo.value === 'nutri' ? 'paciente' : 'nutri';
        (document.getElementById(`aba-${ativo.value}`) as HTMLElement | null)?.focus();
    }
}
</script>

<template>
    <div>
        <div
            role="tablist"
            aria-label="Escolha o perfil"
            class="inline-flex max-w-full flex-wrap rounded-[2rem] bg-superficie p-1.5 shadow-card"
            @keydown="teclado"
        >
            <button
                v-for="(v, k) in perfis"
                :id="`aba-${k}`"
                :key="k"
                role="tab"
                type="button"
                :aria-selected="ativo === k"
                aria-controls="painel-perfil"
                :tabindex="ativo === k ? 0 : -1"
                class="relative rounded-full px-5 py-2.5 text-sm font-semibold transition-colors pointer-coarse:min-h-11"
                :class="ativo === k ? 'text-white' : 'text-tinta-2 hover:text-tinta'"
                @click="ativo = k as Chave"
            >
                <motion.span
                    v-if="ativo === k"
                    layout-id="pilula-perfil"
                    class="absolute inset-0 rounded-full bg-floresta"
                    :transition="{ type: 'spring', stiffness: 400, damping: 32 }"
                />
                <span class="relative">{{ v.rotulo }}</span>
            </button>
        </div>

        <div id="painel-perfil" role="tabpanel" :aria-labelledby="`aba-${ativo}`" class="mt-10 grid items-center gap-10 lg:grid-cols-[1fr_1.15fr]">
            <AnimatePresence mode="wait">
                <motion.div
                    :key="ativo"
                    :initial="{ opacity: 0, x: -24 }"
                    :animate="{ opacity: 1, x: 0 }"
                    :exit="{ opacity: 0, x: 24 }"
                    :transition="{ duration: 0.35 }"
                >
                    <h3 class="text-2xl font-bold text-balance sm:text-3xl">{{ p.titulo }}</h3>
                    <ul class="mt-8 flex flex-col gap-5">
                        <li v-for="it in p.itens" :key="it.t" class="flex gap-4">
                            <span class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-menta-claro text-menta-texto">
                                <component :is="it.icon" class="size-5" aria-hidden="true" />
                            </span>
                            <span class="pt-2.5 leading-relaxed">{{ it.t }}</span>
                        </li>
                    </ul>
                </motion.div>
            </AnimatePresence>

            <div class="relative flex items-center justify-center rounded-3xl bg-floresta p-6 sm:p-10 lg:min-h-[420px]">
                <AnimatePresence mode="wait">
                    <motion.img
                        :key="p.img"
                        :src="p.img"
                        :alt="p.alt"
                        loading="lazy"
                        :width="ativo === 'paciente' ? 780 : 2049"
                        :height="ativo === 'paciente' ? 1688 : 1230"
                        :initial="{ opacity: 0, y: 30, scale: 0.96 }"
                        :animate="{ opacity: 1, y: 0, scale: 1 }"
                        :exit="{ opacity: 0, y: -20, scale: 0.98 }"
                        :transition="{ type: 'spring', stiffness: 120, damping: 20 }"
                        class="shadow-float"
                        :class="ativo === 'paciente' ? 'max-h-[440px] w-auto rounded-[2rem] border-[6px] border-tinta' : 'w-full rounded-xl'"
                    />
                </AnimatePresence>
            </div>
        </div>
    </div>
</template>
