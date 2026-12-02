<script setup lang="ts">
import { Button } from '@/components/ui/button';
import Wordmark from '@/Layouts/Components/Shell/Wordmark.vue';
import { Head, Link } from '@inertiajs/vue3';
import {
  ArrowRight,
  ChartNoAxesCombined,
  ClipboardList,
  Droplet,
  Leaf,
  Salad,
  Smartphone,
  Target,
  UsersRound,
} from 'lucide-vue-next';
import { route } from 'ziggy-js';

const nav = [
  { href: '#para-quem', label: 'Para quem' },
  { href: '#como-funciona', label: 'Como funciona' },
  { href: '#demo', label: 'Demonstração' },
  { href: '#faq', label: 'Dúvidas' },
];

const numeros = [
  { valor: '8', label: 'circunferências por avaliação' },
  { valor: '7', label: 'dobras cutâneas (Pollock 7)' },
  { valor: '3+1', label: 'macros e água acompanhados' },
];

const perfis = [
  {
    id: 'nutri',
    titulo: 'Para nutricionistas',
    texto: 'Avalie, monte o protocolo e acompanhe cada paciente sem planilha paralela.',
    itens: [
      { icon: ClipboardList, t: 'Avaliação física com circunferências, dobras e resultados calculados' },
      { icon: Salad, t: 'Montador de dieta com totais de calorias e macros em tempo real' },
      { icon: UsersRound, t: 'Pacientes vinculados por código, com histórico de avaliações' },
    ],
  },
  {
    id: 'paciente',
    titulo: 'Para pacientes',
    texto: 'Veja o dia de hoje num olhar e saiba o que falta para bater a meta.',
    itens: [
      { icon: Target, t: 'Calorias, proteínas, carboidratos e gorduras contra a meta do protocolo' },
      { icon: Droplet, t: 'Água em copos, sem conta de cabeça' },
      { icon: ChartNoAxesCombined, t: 'Semana em gráfico e recado da sua nutricionista' },
    ],
  },
];

const passos = [
  { n: '01', t: 'Avaliação', d: 'A nutricionista registra medidas, dobras e calcula composição corporal.' },
  { n: '02', t: 'Protocolo', d: 'Monta as refeições com substituições e vê os totais contra a meta.' },
  { n: '03', t: 'Registro', d: 'O paciente marca refeições e água ao longo do dia.' },
  { n: '04', t: 'Evolução', d: 'Os dois acompanham a semana e a variação entre avaliações.' },
];

const faq = [
  {
    q: 'O NutriFlow é um produto à venda?',
    a: 'Não. É um projeto de portfólio. Os planos aparecem apenas em modo demonstração, sem cobrança.',
  },
  {
    q: 'Os dados das telas são reais?',
    a: 'Não. Pacientes, avaliações e refeições exibidos são fictícios, criados para demonstrar o fluxo.',
  },
  {
    q: 'Como o paciente se vincula à nutricionista?',
    a: 'Cada conta tem um código de usuário. A nutricionista convida pelo código e o vínculo aparece nos dois perfis.',
  },
  {
    q: 'Com que tecnologias foi feito?',
    a: 'Laravel 12, Inertia 2, Vue 3 com TypeScript, Tailwind 4, shadcn-vue, Unovis para gráficos e PostgreSQL.',
  },
];
</script>

<template>
  <Head title="Dieta, avaliação e evolução no mesmo fluxo" />

  <div class="bg-fundo text-tinta">
    <a
      href="#principal"
      class="sr-only z-50 rounded-full bg-amarelo px-4 py-2 font-semibold text-floresta focus:not-sr-only focus:fixed focus:top-4 focus:left-4"
    >
      Pular para o conteúdo
    </a>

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

      <div class="relative z-10 mx-auto grid max-w-6xl items-center gap-12 px-5 pt-8 pb-16 sm:px-8 lg:grid-cols-[1.05fr_1fr] lg:pt-14 lg:pb-24">
        <div>
          <p class="mb-5 inline-flex items-center gap-2 rounded-full bg-floresta-2 px-3 py-1 text-xs font-semibold text-menta">
            <Leaf class="size-3.5" aria-hidden="true" /> Nutricionista e paciente no mesmo app
          </p>
          <h1 class="font-display text-[2.6rem] leading-[1.02] font-extrabold sm:text-6xl lg:text-[4.2rem]">
            Dieta, avaliação<br />e evolução no<br /><span class="text-menta">mesmo fluxo.</span>
          </h1>
          <p class="mt-6 max-w-md text-lg text-neblina">
            A nutricionista monta o protocolo. O paciente registra o dia. Os dois enxergam os números que importam.
          </p>
          <div class="mt-8 flex flex-wrap items-center gap-4">
            <Button variant="accent" size="lg" as-child>
              <Link :href="route('register.redirect')">Começar agora <ArrowRight aria-hidden="true" /></Link>
            </Button>
            <a href="#como-funciona" class="rounded px-1 font-semibold text-white underline decoration-menta decoration-2 underline-offset-8 hover:decoration-amarelo">
              Ver como funciona
            </a>
          </div>

          <dl class="mt-12 grid max-w-lg grid-cols-3 gap-4">
            <div v-for="n in numeros" :key="n.label">
              <dt class="sr-only">{{ n.label }}</dt>
              <dd>
                <span class="num block border-b-2 border-menta pb-1 text-3xl font-bold sm:text-4xl">{{ n.valor }}</span>
                <span class="mt-2 block text-xs leading-snug text-neblina sm:text-sm">{{ n.label }}</span>
              </dd>
            </div>
          </dl>
        </div>

        <!-- recorte do painel -->
        <div class="relative mx-auto w-full max-w-md lg:max-w-none" aria-hidden="true">
          <div class="relative rounded-3xl bg-superficie p-5 text-tinta shadow-float lg:-mr-24 lg:translate-y-10">
            <div class="flex items-center justify-between">
              <p class="font-display text-lg font-bold">Hoje</p>
              <span class="rounded-full bg-menta-claro px-2.5 py-1 text-xs font-bold text-floresta">12 dias seguidos</span>
            </div>
            <div class="mt-4 grid grid-cols-[auto_1fr] items-center gap-5">
              <svg viewBox="0 0 120 120" class="size-28 -rotate-90 sm:size-36">
                <circle cx="60" cy="60" r="50" fill="none" stroke-width="12" style="stroke: var(--nf-menta-claro)" />
                <circle cx="60" cy="60" r="50" fill="none" stroke-width="12" stroke-linecap="round" style="stroke: var(--nf-menta)" stroke-dasharray="314" stroke-dashoffset="119" />
              </svg>
              <div>
                <p class="num text-4xl leading-none font-bold sm:text-5xl">1.240</p>
                <p class="mt-1 text-sm text-tinta-2">de 2.000 kcal</p>
              </div>
            </div>
            <div class="mt-5 space-y-3">
              <div v-for="b in [{ l: 'Proteínas', v: 59, c: 'var(--nf-proteina)' }, { l: 'Carboidratos', v: 59, c: 'var(--nf-carbo)' }, { l: 'Gorduras', v: 57, c: 'var(--nf-gordura)' }]" :key="b.l">
                <div class="flex justify-between text-xs font-semibold"><span>{{ b.l }}</span><span class="text-tinta-2">{{ b.v }}%</span></div>
                <div class="mt-1 h-2 rounded-full bg-muted"><div class="h-full rounded-full" :style="{ width: `${b.v}%`, background: b.c }" /></div>
              </div>
            </div>
          </div>

          <div class="absolute -top-7 right-6 flex size-14 -rotate-6 items-center justify-center rounded-2xl bg-proteina shadow-float lg:right-auto lg:-left-6">
            <Target class="size-7 text-floresta" />
          </div>
          <div class="absolute -right-3 -bottom-6 flex size-14 rotate-6 items-center justify-center rounded-2xl bg-agua shadow-float lg:right-8 lg:-bottom-20">
            <Droplet class="size-7 text-white" />
          </div>
          <div class="absolute top-1/2 -left-8 hidden size-12 rotate-12 items-center justify-center rounded-2xl bg-menta shadow-float lg:flex">
            <Leaf class="size-6 text-floresta" />
          </div>
        </div>
      </div>
    </header>

    <main id="principal">
      <!-- PARA QUEM -->
      <section id="para-quem" class="mx-auto max-w-6xl scroll-mt-6 px-5 py-20 sm:px-8 lg:py-28">
        <h2 class="max-w-2xl text-4xl font-bold sm:text-5xl">Duas visões do mesmo acompanhamento.</h2>
        <div class="mt-12 grid gap-5 md:grid-cols-2">
          <article
            v-for="(p, i) in perfis"
            :key="p.id"
            class="flex flex-col gap-6 rounded-3xl p-7 sm:p-9"
            :class="i === 0 ? 'on-dark bg-floresta text-white' : 'bg-superficie shadow-card'"
          >
            <div>
              <h3 class="text-2xl font-bold">{{ p.titulo }}</h3>
              <p class="mt-2" :class="i === 0 ? 'text-neblina' : 'text-tinta-2'">{{ p.texto }}</p>
            </div>
            <ul class="flex flex-col gap-4">
              <li v-for="it in p.itens" :key="it.t" class="flex gap-3">
                <span
                  class="flex size-10 shrink-0 items-center justify-center rounded-xl"
                  :class="i === 0 ? 'bg-floresta-2 text-menta' : 'bg-menta-claro text-menta-texto'"
                >
                  <component :is="it.icon" class="size-5" aria-hidden="true" />
                </span>
                <span class="pt-2 text-sm leading-relaxed">{{ it.t }}</span>
              </li>
            </ul>
          </article>
        </div>
      </section>

      <!-- COMO FUNCIONA -->
      <section id="como-funciona" class="scroll-mt-6 bg-superficie py-20 lg:py-28">
        <div class="mx-auto max-w-6xl px-5 sm:px-8">
          <h2 class="max-w-2xl text-4xl font-bold sm:text-5xl">Do consultório ao dia a dia, em quatro passos.</h2>
          <ol class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            <li v-for="(s, i) in passos" :key="s.n" class="relative flex flex-col gap-3 rounded-3xl bg-fundo p-6">
              <span class="num text-5xl font-bold" :class="i === 0 ? 'text-menta-texto' : 'text-tinta-2'" aria-hidden="true">{{ s.n }}</span>
              <h3 class="text-xl font-bold">{{ s.t }}</h3>
              <p class="text-sm leading-relaxed text-tinta-2">{{ s.d }}</p>
            </li>
          </ol>
        </div>
      </section>

      <!-- DEMO -->
      <section id="demo" class="mx-auto max-w-6xl scroll-mt-6 px-5 py-20 sm:px-8 lg:py-28">
        <div class="grid items-center gap-10 rounded-3xl bg-menta-claro p-7 sm:p-12 lg:grid-cols-[1.2fr_1fr]">
          <div>
            <p class="text-sm font-semibold text-menta-texto">Modo demonstração</p>
            <h2 class="mt-2 text-4xl font-bold text-floresta sm:text-5xl">Explore com dados de exemplo.</h2>
            <p class="mt-4 max-w-md text-floresta">
              Crie uma conta como nutricionista ou paciente e veja as telas com dados fictícios. Nada é cobrado.
            </p>
          </div>
          <div class="flex flex-col gap-3">
            <Link
              :href="route('register.redirect')"
              class="press flex items-center justify-between gap-4 rounded-2xl bg-floresta p-5 text-white hover:bg-floresta-2"
            >
              <span class="flex items-center gap-3"><ClipboardList class="size-6 text-menta" aria-hidden="true" />
                <span><span class="block font-semibold">Sou nutricionista</span><span class="text-sm text-neblina">Avaliações e protocolos</span></span>
              </span>
              <ArrowRight class="size-5" aria-hidden="true" />
            </Link>
            <Link
              :href="route('register.redirect')"
              class="press flex items-center justify-between gap-4 rounded-2xl bg-superficie p-5 text-tinta shadow-card hover:bg-fundo"
            >
              <span class="flex items-center gap-3"><Smartphone class="size-6 text-menta-texto" aria-hidden="true" />
                <span><span class="block font-semibold">Sou paciente</span><span class="text-sm text-tinta-2">Painel do dia e evolução</span></span>
              </span>
              <ArrowRight class="size-5" aria-hidden="true" />
            </Link>
            <p class="text-center text-sm text-floresta">
              Já tem conta?
              <Link :href="route('login.redirect')" class="font-semibold underline underline-offset-4">Entrar</Link>
            </p>
          </div>
        </div>
      </section>

      <!-- FAQ -->
      <section id="faq" class="mx-auto max-w-3xl scroll-mt-6 px-5 pb-24 sm:px-8">
        <h2 class="text-center text-4xl font-bold sm:text-5xl">Dúvidas frequentes</h2>
        <div class="mt-10 flex flex-col gap-3">
          <details
            v-for="(f, i) in faq"
            :key="f.q"
            :open="i === 0"
            class="group rounded-2xl bg-superficie p-5 shadow-card open:ring-2 open:ring-menta"
          >
            <summary class="flex cursor-pointer list-none items-center justify-between gap-4 rounded font-semibold [&::-webkit-details-marker]:hidden">
              {{ f.q }}
              <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-fundo text-lg transition-transform group-open:rotate-45" aria-hidden="true">+</span>
            </summary>
            <p class="mt-3 text-tinta-2">{{ f.a }}</p>
          </details>
        </div>
      </section>
    </main>

    <!-- CTA final em onda + rodapé -->
    <footer class="on-dark relative bg-floresta text-white">
      <svg class="absolute -top-px left-0 h-12 w-full text-fundo sm:h-20" viewBox="0 0 1440 80" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0 0h1440v28c-180 40-360 52-540 36S540 16 360 20 120 52 0 44z" fill="currentColor" />
      </svg>
      <div class="mx-auto max-w-6xl px-5 pt-28 pb-10 sm:px-8 sm:pt-36">
        <div class="flex flex-col items-start justify-between gap-8 md:flex-row md:items-end">
          <h2 class="max-w-xl text-4xl font-bold sm:text-5xl">Pronto para ver os números do seu dia?</h2>
          <Button variant="accent" size="lg" as-child>
            <Link :href="route('register.redirect')">Criar conta grátis <ArrowRight aria-hidden="true" /></Link>
          </Button>
        </div>

        <div class="mt-16 flex flex-col justify-between gap-6 border-t border-floresta-2 pt-8 text-sm text-neblina sm:flex-row">
          <ul class="flex flex-wrap gap-6">
            <li v-for="l in nav" :key="l.href"><a :href="l.href" class="rounded hover:text-white">{{ l.label }}</a></li>
          </ul>
          <p>© {{ new Date().getFullYear() }} NutriFlow · projeto de portfólio, dados fictícios</p>
        </div>

        <svg class="pointer-events-none mt-8 w-full select-none" viewBox="0 0 1000 210" aria-hidden="true" focusable="false">
          <text x="500" y="168" text-anchor="middle" textLength="990" lengthAdjust="spacingAndGlyphs" class="font-display" font-weight="800" font-size="230" style="fill: var(--nf-floresta-2)">nutriflow</text>
        </svg>
      </div>
    </footer>
  </div>
</template>
