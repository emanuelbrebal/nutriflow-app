<script setup lang="ts">
import { AnimatePresence, motion } from 'motion-v';
import { ChartNoAxesCombined, ClipboardList, Droplet, Salad, Target, UsersRound } from 'lucide-vue-next';
import { computed, ref } from 'vue';

const perfis = {
  nutri: {
    rotulo: 'Nutricionista',
    titulo: 'Avalie, monte o protocolo e acompanhe sem planilha paralela.',
    itens: [
      { icon: ClipboardList, t: 'Avaliação física com circunferências, dobras e composição corporal calculada' },
      { icon: Salad, t: 'Montador de dieta com totais de calorias e macros contra a meta' },
      { icon: UsersRound, t: 'Pacientes vinculados por código, com histórico e variação entre avaliações' },
    ],
    img: '/images/landing/historico-avaliacoes.webp',
    alt: 'Tela de histórico de avaliações com peso, percentual de gordura e variações',
  },
  paciente: {
    rotulo: 'Paciente',
    titulo: 'Veja o dia num olhar e saiba o que falta para bater a meta.',
    itens: [
      { icon: Target, t: 'Calorias, proteínas, carboidratos e gorduras contra a meta do protocolo' },
      { icon: Droplet, t: 'Água em copos, sem conta de cabeça' },
      { icon: ChartNoAxesCombined, t: 'Semana em gráfico e recado da sua nutricionista' },
    ],
    img: '/images/landing/painel-celular.webp',
    alt: 'Painel do paciente no celular com anel de calorias e água',
  },
} as const;
type Chave = keyof typeof perfis;
const ativo = ref<Chave>('nutri');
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
    <div role="tablist" aria-label="Escolha o perfil" class="inline-flex rounded-full bg-superficie p-1.5 shadow-card" @keydown="teclado">
      <button
        v-for="(v, k) in perfis"
        :id="`aba-${k}`"
        :key="k"
        role="tab"
        type="button"
        :aria-selected="ativo === k"
        aria-controls="painel-perfil"
        :tabindex="ativo === k ? 0 : -1"
        class="relative rounded-full px-5 py-2.5 text-sm font-semibold transition-colors"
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
          <h3 class="text-3xl font-bold sm:text-4xl">{{ p.titulo }}</h3>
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

      <div class="relative flex items-center lg:min-h-[420px] justify-center rounded-3xl bg-floresta p-6 sm:p-10">
        <AnimatePresence mode="wait">
          <motion.img
            :key="p.img"
            :src="p.img"
            :alt="p.alt"
            loading="lazy"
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
