<script setup lang="ts">
import { Button } from '@/components/ui/button';
import AudienceSwitch from '@/Layouts/Components/Landing/AudienceSwitch.vue';
import HeroPanel from '@/Layouts/Components/Landing/HeroPanel.vue';
import Marquee from '@/Layouts/Components/Landing/Marquee.vue';
import Reveal from '@/Layouts/Components/Landing/Reveal.vue';
import ScreensCarousel from '@/Layouts/Components/Landing/ScreensCarousel.vue';
import StatCount from '@/Layouts/Components/Landing/StatCount.vue';
import StepsScroll from '@/Layouts/Components/Landing/StepsScroll.vue';
import LogoMark from '@/Layouts/Components/Shell/LogoMark.vue';
import Wordmark from '@/Layouts/Components/Shell/Wordmark.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ArrowRight, ClipboardList, Code2, Contrast, Leaf, MonitorSmartphone, Palette, Smartphone } from 'lucide-vue-next';
import { AnimatePresence, motion, MotionConfig, useMotionValueEvent, useScroll } from 'motion-v';
import { ref } from 'vue';
import { route } from 'ziggy-js';

const nav = [
  { href: '#para-quem', label: 'Para quem' },
  { href: '#telas', label: 'Telas' },
  { href: '#como-funciona', label: 'Como funciona' },
  { href: '#faq', label: 'Dúvidas' },
];

// barra flutuante em pill aparece depois que o hero sai de vista
const { scrollY } = useScroll();
const flutuante = ref(false);
useMotionValueEvent(scrollY, 'change', (y) => (flutuante.value = y > 560));

const titulo = ['Dieta,', 'avaliação', 'e', 'evolução', 'no', 'mesmo', 'fluxo.'];

const recursos = [
  'Avaliação física',
  'Pollock 7 dobras',
  'Montador de dieta',
  'Substituições',
  'Metas de macros',
  'Água em copos',
  'Histórico de avaliações',
  'Gráfico semanal',
  'Vínculo por código',
  'Recado da nutri',
];

const detalhes = [
  { icon: Contrast, t: 'Contraste AA e foco visível', d: 'Texto com no mínimo 4,5:1 e navegação completa pelo teclado.' },
  { icon: MonitorSmartphone, t: 'Do celular ao desktop', d: 'Bento que se reorganiza de 360 a 1440 px; totais viram barra fixa no celular.' },
  { icon: Palette, t: 'Um só lugar para o visual', d: 'Cores, fontes, raio e sombra saem de tokens; os gráficos também.' },
  { icon: Code2, t: 'Stack', d: 'Laravel 12 · Inertia 2 · Vue 3 + TypeScript · Tailwind 4 · shadcn-vue · Unovis.' },
];

const faq = [
  { q: 'O NutriFlow é um produto à venda?', a: 'Não. É um projeto de portfólio. Os planos aparecem apenas em modo demonstração, sem cobrança.' },
  { q: 'Os dados das telas são reais?', a: 'Não. Pacientes, avaliações e refeições exibidos são fictícios, criados para demonstrar o fluxo.' },
  {
    q: 'Como o paciente se vincula à nutricionista?',
    a: 'Cada conta tem um código de usuário. A nutricionista convida pelo código e o vínculo aparece nos dois perfis.',
  },
  {
    q: 'Com que tecnologias foi feito?',
    a: 'Laravel 12, Inertia 2, Vue 3 com TypeScript, Tailwind 4, shadcn-vue, Unovis, Motion, NumberFlow, Embla e PostgreSQL.',
  },
];
</script>

<template>
  <Head title="Dieta, avaliação e evolução no mesmo fluxo" />

  <MotionConfig reduced-motion="user">
    <div class="bg-fundo text-tinta">
      <a
        href="#principal"
        class="sr-only z-[60] rounded-full bg-amarelo px-4 py-2 font-semibold text-floresta focus:not-sr-only focus:fixed focus:top-4 focus:left-4"
      >
        Pular para o conteúdo
      </a>

      <!-- barra flutuante -->
      <AnimatePresence>
        <motion.nav
          v-if="flutuante"
          aria-label="Atalhos"
          class="fixed inset-x-0 top-4 z-50 mx-auto flex w-[calc(100%-2rem)] max-w-3xl items-center justify-between gap-3 rounded-full border border-linha bg-superficie/85 py-2 pr-2 pl-4 shadow-float backdrop-blur-md"
          :initial="{ y: -80, opacity: 0 }"
          :animate="{ y: 0, opacity: 1 }"
          :exit="{ y: -80, opacity: 0 }"
          :transition="{ type: 'spring', stiffness: 260, damping: 26 }"
        >
          <a href="#" class="rounded-full" aria-label="Voltar ao topo"><LogoMark :size="28" /></a>
          <ul class="hidden items-center gap-6 text-sm font-semibold text-tinta-2 sm:flex">
            <li v-for="l in nav" :key="l.href"><a :href="l.href" class="rounded hover:text-tinta">{{ l.label }}</a></li>
          </ul>
          <Button size="sm" as-child>
            <Link :href="route('register.redirect')">Começar</Link>
          </Button>
        </motion.nav>
      </AnimatePresence>

      <!-- HERO -->
      <header class="on-dark relative overflow-hidden bg-floresta text-white">
        <svg class="pointer-events-none absolute -top-40 -right-40 size-[720px] text-floresta-2" viewBox="0 0 200 200" aria-hidden="true">
          <circle v-for="r in [96, 82, 68, 54, 40]" :key="r" cx="100" cy="100" :r="r" fill="none" stroke="currentColor" stroke-width="0.6" />
        </svg>

        <nav aria-label="Principal" class="relative z-10 mx-auto flex max-w-6xl items-center justify-between px-5 py-5 sm:px-8">
          <Link href="/" class="rounded-full"><Wordmark tone="light" /></Link>
          <ul class="hidden items-center gap-7 text-sm font-semibold text-neblina md:flex">
            <li v-for="l in nav" :key="l.href"><a :href="l.href" class="rounded hover:text-white">{{ l.label }}</a></li>
          </ul>
          <Link :href="route('login.redirect')" class="press rounded-full border border-neblina/40 px-4 py-2 text-sm font-semibold hover:bg-floresta-2">
            Entrar
          </Link>
        </nav>

        <div class="relative z-10 mx-auto grid max-w-6xl items-center gap-14 px-5 pt-8 pb-20 sm:px-8 lg:grid-cols-[1.05fr_1fr] lg:pt-14 lg:pb-28">
          <div>
            <motion.p
              class="mb-5 inline-flex items-center gap-2 rounded-full bg-floresta-2 px-3 py-1 text-xs font-semibold text-menta"
              :initial="{ opacity: 0, y: 10 }"
              :animate="{ opacity: 1, y: 0 }"
            >
              <Leaf class="size-3.5" aria-hidden="true" /> Nutricionista e paciente no mesmo app
            </motion.p>
            <h1 class="font-display text-[2.6rem] leading-[1.02] font-extrabold sm:text-6xl lg:text-[4.2rem]" aria-label="Dieta, avaliação e evolução no mesmo fluxo.">
              <span class="flex max-w-[11ch] flex-wrap gap-x-[0.24em]" aria-hidden="true">
                <motion.span
                  v-for="(p, i) in titulo"
                  :key="p"
                  class="inline-block"
                  :class="i >= 5 ? 'text-menta' : ''"
                  :initial="{ opacity: 0, y: '0.5em', filter: 'blur(8px)' }"
                  :animate="{ opacity: 1, y: 0, filter: 'blur(0px)' }"
                  :transition="{ duration: 0.6, delay: 0.1 + i * 0.07, ease: [0.22, 1, 0.36, 1] }"
                >
                  {{ p }}
                </motion.span>
              </span>
            </h1>
            <Reveal :delay="0.55" :y="16">
              <p class="mt-6 max-w-md text-lg text-neblina">
                A nutricionista monta o protocolo. O paciente registra o dia. Os dois enxergam os números que importam.
              </p>
              <div class="mt-8 flex flex-wrap items-center gap-4">
                <Button variant="accent" size="lg" as-child>
                  <Link :href="route('register.redirect')">Começar agora <ArrowRight aria-hidden="true" /></Link>
                </Button>
                <a href="#telas" class="rounded px-1 font-semibold text-white underline decoration-menta decoration-2 underline-offset-8 hover:decoration-amarelo">
                  Ver as telas
                </a>
              </div>
            </Reveal>

            <dl class="mt-12 grid max-w-lg grid-cols-3 gap-4">
              <StatCount :valor="8" label="circunferências por avaliação" />
              <StatCount :valor="7" label="dobras cutâneas (Pollock 7)" />
              <StatCount :valor="4" label="indicadores no dia: 3 macros e água" />
            </dl>
          </div>

          <HeroPanel />
        </div>
      </header>

      <Marquee :itens="recursos" />

      <main id="principal">
        <!-- PARA QUEM -->
        <section id="para-quem" class="mx-auto max-w-6xl scroll-mt-24 px-5 py-20 sm:px-8 lg:py-28">
          <Reveal>
            <p class="text-sm font-semibold text-menta-texto">Para quem</p>
            <h2 class="mt-2 mb-8 max-w-2xl text-4xl font-bold sm:text-5xl">Duas visões do mesmo acompanhamento.</h2>
          </Reveal>
          <AudienceSwitch />
        </section>

        <!-- TELAS -->
        <section id="telas" class="scroll-mt-24 overflow-hidden bg-superficie py-20 lg:py-28">
          <div class="mx-auto max-w-6xl px-5 sm:px-8">
            <Reveal class="mb-10 flex flex-wrap items-end justify-between gap-4">
              <div>
                <p class="text-sm font-semibold text-menta-texto">Telas</p>
                <h2 class="mt-2 max-w-xl text-4xl font-bold sm:text-5xl">O app de verdade, não um mockup.</h2>
              </div>
              <p class="max-w-xs text-tinta-2">Arraste, use as setas ou os pontos. Todos os dados são fictícios.</p>
            </Reveal>
            <ScreensCarousel />
          </div>
        </section>

        <!-- COMO FUNCIONA -->
        <section id="como-funciona" class="mx-auto max-w-6xl scroll-mt-24 px-5 py-20 sm:px-8 lg:py-28">
          <StepsScroll />
        </section>

        <!-- DETALHES -->
        <section aria-labelledby="detalhes-titulo" class="mx-auto max-w-6xl px-5 pb-20 sm:px-8 lg:pb-28">
          <Reveal>
            <h2 id="detalhes-titulo" class="max-w-2xl text-4xl font-bold sm:text-5xl">Detalhes que não aparecem no print.</h2>
          </Reveal>
          <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <Reveal v-for="(d, i) in detalhes" :key="d.t" :delay="i * 0.08">
              <article class="flex h-full flex-col gap-3 rounded-3xl p-6" :class="i === 0 ? 'on-dark bg-floresta text-white' : 'bg-superficie shadow-card'">
                <span
                  class="flex size-11 items-center justify-center rounded-xl"
                  :class="i === 0 ? 'bg-floresta-2 text-menta' : 'bg-menta-claro text-menta-texto'"
                >
                  <component :is="d.icon" class="size-5" aria-hidden="true" />
                </span>
                <h3 class="text-xl font-bold">{{ d.t }}</h3>
                <p class="text-sm leading-relaxed" :class="i === 0 ? 'text-neblina' : 'text-tinta-2'">{{ d.d }}</p>
              </article>
            </Reveal>
          </div>
        </section>

        <!-- DEMO -->
        <section id="demo" class="mx-auto max-w-6xl scroll-mt-24 px-5 pb-20 sm:px-8 lg:pb-28">
          <Reveal>
            <div class="grid items-center gap-10 rounded-3xl bg-menta-claro p-7 sm:p-12 lg:grid-cols-[1.2fr_1fr]">
              <div>
                <p class="text-sm font-semibold text-menta-texto">Modo demonstração</p>
                <h2 class="mt-2 text-4xl font-bold text-floresta sm:text-5xl">Explore com dados de exemplo.</h2>
                <p class="mt-4 max-w-md text-floresta">Crie uma conta como nutricionista ou paciente e veja as telas com dados fictícios. Nada é cobrado.</p>
              </div>
              <div class="flex flex-col gap-3">
                <Link :href="route('register.redirect')" class="press group flex items-center justify-between gap-4 rounded-2xl bg-floresta p-5 text-white hover:bg-floresta-2">
                  <span class="flex items-center gap-3">
                    <ClipboardList class="size-6 text-menta" aria-hidden="true" />
                    <span><span class="block font-semibold">Sou nutricionista</span><span class="text-sm text-neblina">Avaliações e protocolos</span></span>
                  </span>
                  <ArrowRight class="size-5 transition-transform group-hover:translate-x-1" aria-hidden="true" />
                </Link>
                <Link :href="route('register.redirect')" class="press group flex items-center justify-between gap-4 rounded-2xl bg-superficie p-5 text-tinta shadow-card hover:bg-fundo">
                  <span class="flex items-center gap-3">
                    <Smartphone class="size-6 text-menta-texto" aria-hidden="true" />
                    <span><span class="block font-semibold">Sou paciente</span><span class="text-sm text-tinta-2">Painel do dia e evolução</span></span>
                  </span>
                  <ArrowRight class="size-5 transition-transform group-hover:translate-x-1" aria-hidden="true" />
                </Link>
                <p class="text-center text-sm text-floresta">
                  Já tem conta? <Link :href="route('login.redirect')" class="font-semibold underline underline-offset-4">Entrar</Link>
                </p>
              </div>
            </div>
          </Reveal>
        </section>

        <!-- FAQ -->
        <section id="faq" class="mx-auto max-w-3xl scroll-mt-24 px-5 pb-24 sm:px-8">
          <Reveal><h2 class="text-center text-4xl font-bold sm:text-5xl">Dúvidas frequentes</h2></Reveal>
          <div class="mt-10 flex flex-col gap-3">
            <Reveal v-for="(f, i) in faq" :key="f.q" :delay="i * 0.06" :y="16">
              <details :open="i === 0" class="group rounded-2xl bg-superficie p-5 shadow-card open:ring-2 open:ring-menta">
                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 rounded font-semibold [&::-webkit-details-marker]:hidden">
                  {{ f.q }}
                  <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-fundo text-lg transition-transform group-open:rotate-45" aria-hidden="true">+</span>
                </summary>
                <p class="mt-3 text-tinta-2">{{ f.a }}</p>
              </details>
            </Reveal>
          </div>
        </section>
      </main>

      <!-- CTA final em onda + rodapé -->
      <footer class="on-dark relative bg-floresta text-white">
        <svg class="absolute -top-px left-0 h-12 w-full text-fundo sm:h-20" viewBox="0 0 1440 80" preserveAspectRatio="none" aria-hidden="true">
          <path d="M0 0h1440v28c-180 40-360 52-540 36S540 16 360 20 120 52 0 44z" fill="currentColor" />
        </svg>
        <div class="mx-auto max-w-6xl px-5 pt-28 pb-10 sm:px-8 sm:pt-36">
          <Reveal class="flex flex-col items-start justify-between gap-8 md:flex-row md:items-end">
            <h2 class="max-w-xl text-4xl font-bold sm:text-5xl">Pronto para ver os números do seu dia?</h2>
            <Button variant="accent" size="lg" as-child>
              <Link :href="route('register.redirect')">Criar conta grátis <ArrowRight aria-hidden="true" /></Link>
            </Button>
          </Reveal>

          <div class="mt-16 flex flex-col justify-between gap-6 border-t border-floresta-2 pt-8 text-sm text-neblina sm:flex-row">
            <ul class="flex flex-wrap gap-6">
              <li v-for="l in nav" :key="l.href"><a :href="l.href" class="rounded hover:text-white">{{ l.label }}</a></li>
            </ul>
            <p>© {{ new Date().getFullYear() }} NutriFlow · projeto de portfólio, dados fictícios</p>
          </div>

          <svg class="pointer-events-none mt-8 w-full select-none" viewBox="0 0 1000 210" aria-hidden="true" focusable="false">
            <text
              x="500"
              y="168"
              text-anchor="middle"
              textLength="990"
              lengthAdjust="spacingAndGlyphs"
              class="font-display"
              font-weight="800"
              font-size="230"
              style="fill: var(--nf-floresta-2)"
            >
              nutriflow
            </text>
          </svg>
        </div>
      </footer>
    </div>
  </MotionConfig>
</template>
