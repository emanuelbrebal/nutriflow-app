<script setup lang="ts">
import { motion, useScroll, useSpring } from 'motion-v';
import { ref } from 'vue';

const passos = [
  { t: 'Avaliação', d: 'Na consulta, a nutricionista registra peso, medidas e dobras.' },
  { t: 'Dieta', d: 'Monta as refeições e ajusta as quantidades até os totais baterem com a meta.' },
  { t: 'Registro', d: 'O paciente marca o que comeu e a água ao longo do dia.' },
  { t: 'Retorno', d: 'Na consulta seguinte, a nova avaliação aparece ao lado das anteriores.' },
];

const alvo = ref<HTMLElement | null>(null);
const { scrollYProgress } = useScroll({ target: alvo, offset: ['start 70%', 'end 60%'] });
const progresso = useSpring(scrollYProgress, { stiffness: 140, damping: 30 });
</script>

<template>
  <div class="grid gap-12 lg:grid-cols-[0.9fr_1.1fr]">
    <div class="lg:sticky lg:top-24 lg:self-start">
      <h2 class="text-4xl font-bold sm:text-5xl">Como funciona</h2>
      <p class="mt-4 max-w-sm text-tinta-2">Da primeira consulta ao retorno, nutricionista e paciente olham para os mesmos dados.</p>
    </div>

    <ol ref="alvo" class="relative flex flex-col gap-4 pl-12">
      <span class="absolute top-2 bottom-2 left-[11px] w-[3px] rounded-full bg-linha" aria-hidden="true" />
      <motion.span
        class="absolute top-2 bottom-2 left-[11px] w-[3px] origin-top rounded-full bg-menta"
        :style="{ scaleY: progresso }"
        aria-hidden="true"
      />
      <li v-for="(s, i) in passos" :key="s.t" class="relative">
        <span class="absolute top-5 -left-12 flex size-6 items-center justify-center rounded-full border-[3px] border-menta bg-superficie" aria-hidden="true" />
        <motion.article
          class="pt-4 pb-6"
          :initial="{ opacity: 0, x: 30 }"
          :while-in-view="{ opacity: 1, x: 0 }"
          :in-view-options="{ once: true, margin: '0px 0px -120px 0px' }"
          :transition="{ duration: 0.6, delay: i * 0.05 }"
        >
          <h3 class="text-3xl font-bold">{{ s.t }}</h3>
          <p class="mt-2 max-w-md text-lg leading-relaxed text-tinta-2">{{ s.d }}</p>
        </motion.article>
      </li>
    </ol>
  </div>
</template>
