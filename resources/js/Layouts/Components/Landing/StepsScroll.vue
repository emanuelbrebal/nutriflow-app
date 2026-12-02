<script setup lang="ts">
import { motion, useScroll, useSpring } from 'motion-v';
import { ref } from 'vue';

const passos = [
  { n: '01', t: 'Avaliação', d: 'A nutricionista registra medidas, dobras cutâneas e calcula a composição corporal na hora.' },
  { n: '02', t: 'Protocolo', d: 'Monta as refeições com substituições e acompanha os totais contra a meta enquanto edita.' },
  { n: '03', t: 'Registro', d: 'O paciente marca refeições e copos de água ao longo do dia, direto no celular.' },
  { n: '04', t: 'Evolução', d: 'Os dois veem a semana e a variação entre avaliações, com o que melhorou em destaque.' },
];

const alvo = ref<HTMLElement | null>(null);
const { scrollYProgress } = useScroll({ target: alvo, offset: ['start 70%', 'end 60%'] });
const progresso = useSpring(scrollYProgress, { stiffness: 140, damping: 30 });
</script>

<template>
  <div class="grid gap-12 lg:grid-cols-[0.9fr_1.1fr]">
    <div class="lg:sticky lg:top-24 lg:self-start">
      <p class="text-sm font-semibold text-menta-texto">Como funciona</p>
      <h2 class="mt-2 text-4xl font-bold sm:text-5xl">Do consultório ao dia a dia, em quatro passos.</h2>
      <p class="mt-4 max-w-sm text-tinta-2">Cada passo alimenta o seguinte. Nada é digitado duas vezes.</p>
    </div>

    <ol ref="alvo" class="relative flex flex-col gap-6 pl-10">
      <span class="absolute top-2 bottom-2 left-[11px] w-[3px] rounded-full bg-linha" aria-hidden="true" />
      <motion.span
        class="absolute top-2 bottom-2 left-[11px] w-[3px] origin-top rounded-full bg-menta"
        :style="{ scaleY: progresso }"
        aria-hidden="true"
      />
      <li v-for="(s, i) in passos" :key="s.n" class="relative">
        <span class="absolute top-6 -left-10 flex size-6 items-center justify-center rounded-full border-[3px] border-menta bg-superficie" aria-hidden="true" />
        <motion.article
          class="rounded-3xl bg-superficie p-6 shadow-card sm:p-8"
          :initial="{ opacity: 0, x: 30 }"
          :while-in-view="{ opacity: 1, x: 0 }"
          :in-view-options="{ once: true, margin: '0px 0px -120px 0px' }"
          :transition="{ duration: 0.6, delay: i * 0.05 }"
        >
          <span class="num text-sm font-bold text-menta-texto">{{ s.n }}</span>
          <h3 class="mt-1 text-2xl font-bold">{{ s.t }}</h3>
          <p class="mt-2 leading-relaxed text-tinta-2">{{ s.d }}</p>
        </motion.article>
      </li>
    </ol>
  </div>
</template>
