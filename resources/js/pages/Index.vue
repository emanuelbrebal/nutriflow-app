<script setup lang="ts">
import { Button } from '@/components/ui/button';
import AudienceSwitch from '@/Layouts/Components/Landing/AudienceSwitch.vue';
import HeroPanel from '@/Layouts/Components/Landing/HeroPanel.vue';
import ScreensCarousel from '@/Layouts/Components/Landing/ScreensCarousel.vue';
import StepsScroll from '@/Layouts/Components/Landing/StepsScroll.vue';
import LogoMark from '@/Layouts/Components/Shell/LogoMark.vue';
import Wordmark from '@/Layouts/Components/Shell/Wordmark.vue';
import { Head, Link } from '@inertiajs/vue3';
import { ArrowRight, ClipboardList, Smartphone } from 'lucide-vue-next';
import { AnimatePresence, motion, MotionConfig, useMotionValueEvent, useScroll } from 'motion-v';
import { ref } from 'vue';
import { route } from 'ziggy-js';

const nav = [
    { href: '#para-quem', label: 'O que cada um vê' },
    { href: '#telas', label: 'Telas' },
    { href: '#como-funciona', label: 'Como funciona' },
    { href: '#faq', label: 'Perguntas' },
];

// a barra de atalhos aparece depois que o hero sai de vista
const { scrollY } = useScroll();
const flutuante = ref(false);
useMotionValueEvent(scrollY, 'change', (y) => (flutuante.value = y > 560));

const titulo = ['A', 'dieta', 'da', 'consulta,', 'acompanhada', 'no', 'dia', 'a', 'dia.'];
const destaque = 5; // a partir de “no dia a dia.”

const faq = [
    { q: 'O NutriFlow está à venda?', a: 'Não. É um projeto de portfólio. Os planos pagos existem só como demonstração e nada é cobrado.' },
    { q: 'Os dados das telas são reais?', a: 'Não. Pacientes, avaliações e refeições são fictícios, criados para mostrar o fluxo.' },
    {
        q: 'Como o paciente se vincula à nutricionista?',
        a: 'Cada conta tem um código. A nutricionista convida pelo código e o vínculo aparece no perfil dos dois.',
    },
    {
        q: 'Com que tecnologias foi feito?',
        a: 'Laravel 12, Inertia 2, Vue 3 com TypeScript, Tailwind 4, shadcn-vue, Motion, NumberFlow, Embla e PostgreSQL.',
    },
];
</script>

<template>
    <Head title="Avaliação física e dieta" />

    <MotionConfig reduced-motion="user">
        <div class="bg-fundo text-tinta">
            <a
                href="#principal"
                class="sr-only z-[60] rounded-full bg-amarelo px-4 py-2 font-semibold text-floresta focus:not-sr-only focus:fixed focus:top-4 focus:left-4"
            >
                Pular para o conteúdo
            </a>

            <!-- barra que acompanha a rolagem depois do hero -->
            <AnimatePresence>
                <motion.nav
                    v-if="flutuante"
                    aria-label="Atalhos"
                    class="fixed inset-x-0 top-4 z-50 mx-auto flex w-[calc(100%-2rem)] max-w-3xl items-center justify-between gap-3 rounded-full border border-linha bg-superficie py-2 pr-2 pl-4 shadow-float"
                    :initial="{ y: -80, opacity: 0 }"
                    :animate="{ y: 0, opacity: 1 }"
                    :exit="{ y: -80, opacity: 0 }"
                    :transition="{ type: 'spring', stiffness: 260, damping: 26 }"
                >
                    <a href="#" class="alvo justify-center rounded-lg" aria-label="Voltar ao topo"><LogoMark :size="28" /></a>
                    <ul class="hidden items-center gap-6 text-sm font-semibold text-tinta-2 sm:flex">
                        <li v-for="l in nav" :key="l.href">
                            <a :href="l.href" class="rounded hover:text-tinta">{{ l.label }}</a>
                        </li>
                    </ul>
                    <Button size="sm" as-child>
                        <Link :href="route('register.redirect')">Criar conta</Link>
                    </Button>
                </motion.nav>
            </AnimatePresence>

            <!-- HERO -->
            <header class="on-dark relative overflow-hidden bg-floresta text-white">
                <svg class="pointer-events-none absolute -top-40 -right-40 size-[720px] text-floresta-2" viewBox="0 0 200 200" aria-hidden="true">
                    <circle
                        v-for="r in [96, 82, 68, 54, 40]"
                        :key="r"
                        cx="100"
                        cy="100"
                        :r="r"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="0.6"
                    />
                </svg>

                <nav
                    aria-label="Principal"
                    class="relative z-10 mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-5 py-5 sm:px-8"
                >
                    <Link href="/" class="alvo rounded-lg" aria-label="NutriFlow, início"><Wordmark tone="light" /></Link>
                    <ul class="hidden items-center gap-7 text-sm font-semibold text-neblina md:flex">
                        <li v-for="l in nav" :key="l.href">
                            <a :href="l.href" class="alvo rounded hover:text-white">{{ l.label }}</a>
                        </li>
                    </ul>
                    <Link
                        :href="route('login.redirect')"
                        class="alvo press rounded-lg border border-neblina/40 px-4 py-2 text-sm font-semibold hover:bg-floresta-2"
                    >
                        Entrar
                    </Link>
                </nav>

                <div
                    class="relative z-10 mx-auto grid max-w-6xl items-center gap-14 px-5 pt-10 pb-24 sm:px-8 lg:grid-cols-[1.05fr_1fr] lg:pt-16 lg:pb-32"
                >
                    <div class="min-w-0">
                        <h1
                            class="font-display text-[min(2.6rem,12.4vw)] leading-[1.02] font-extrabold sm:text-6xl lg:text-[4.2rem]"
                            aria-label="A dieta da consulta, acompanhada no dia a dia."
                        >
                            <span class="flex max-w-[12ch] flex-wrap gap-x-[0.24em]" aria-hidden="true">
                                <motion.span
                                    v-for="(p, i) in titulo"
                                    :key="`${p}-${i}`"
                                    class="inline-block"
                                    :class="i >= destaque ? 'text-menta' : ''"
                                    :initial="{ opacity: 0, y: '0.4em' }"
                                    :animate="{ opacity: 1, y: 0 }"
                                    :transition="{ duration: 0.6, delay: 0.1 + i * 0.06, ease: [0.22, 1, 0.36, 1] }"
                                >
                                    {{ p }}
                                </motion.span>
                            </span>
                        </h1>
                        <p class="mt-6 max-w-md text-lg text-neblina">
                            A nutricionista registra a avaliação e monta a dieta. O paciente vê o plano do dia e a própria evolução.
                        </p>
                        <div class="mt-8 flex flex-wrap items-center gap-4">
                            <Button variant="accent" size="lg" class="h-auto min-h-11 max-w-full whitespace-normal" as-child>
                                <Link :href="route('register.redirect')">Criar conta de teste <ArrowRight aria-hidden="true" /></Link>
                            </Button>
                            <a
                                href="#telas"
                                class="alvo rounded px-1 font-semibold text-white underline decoration-menta decoration-2 underline-offset-8 hover:decoration-amarelo"
                            >
                                Ver as telas
                            </a>
                        </div>
                        <p class="mt-10 text-sm text-neblina">Projeto de portfólio. Os dados mostrados são fictícios.</p>
                    </div>

                    <HeroPanel />
                </div>
            </header>

            <main id="principal">
                <section id="para-quem" class="mx-auto max-w-6xl scroll-mt-24 px-5 py-20 sm:px-8 lg:py-28">
                    <h2 class="mb-8 text-4xl font-bold sm:text-5xl">O que cada um vê</h2>
                    <AudienceSwitch />
                </section>

                <section id="telas" class="scroll-mt-24 overflow-hidden bg-superficie py-20 lg:py-28">
                    <div class="mx-auto max-w-6xl px-5 sm:px-8">
                        <div class="mb-10 flex flex-wrap items-end justify-between gap-4">
                            <h2 class="text-4xl font-bold sm:text-5xl">As telas</h2>
                            <p class="max-w-xs text-tinta-2">Capturas do app com dados de exemplo. Arraste ou use as setas.</p>
                        </div>
                        <ScreensCarousel />
                    </div>
                </section>

                <section id="como-funciona" class="mx-auto max-w-6xl scroll-mt-24 px-5 py-20 sm:px-8 lg:py-28">
                    <StepsScroll />
                </section>

                <section id="demo" aria-labelledby="demo-titulo" class="mx-auto max-w-6xl scroll-mt-24 px-5 pb-20 sm:px-8 lg:pb-28">
                    <div class="grid items-center gap-10 rounded-3xl bg-menta-claro p-7 sm:p-12 lg:grid-cols-[1.2fr_1fr]">
                        <div class="min-w-0">
                            <h2 id="demo-titulo" class="text-[min(2.25rem,11vw)] leading-tight font-bold text-floresta sm:text-5xl">
                                Teste as duas contas
                            </h2>
                            <p class="mt-4 max-w-md text-floresta">Crie uma conta de nutricionista ou de paciente. Nada é cobrado.</p>
                        </div>
                        <div class="flex min-w-0 flex-col gap-3">
                            <Link
                                :href="route('register.redirect')"
                                class="group flex press items-center justify-between gap-4 rounded-2xl bg-floresta p-5 text-white hover:bg-floresta-2"
                            >
                                <span class="flex items-center gap-3">
                                    <ClipboardList class="size-6 text-menta" aria-hidden="true" />
                                    <span
                                        ><span class="block font-semibold">Criar conta de nutricionista</span
                                        ><span class="text-sm text-neblina">Avaliações, dietas e pacientes</span></span
                                    >
                                </span>
                                <ArrowRight class="size-5 transition-transform group-hover:translate-x-1" aria-hidden="true" />
                            </Link>
                            <Link
                                :href="route('register.redirect')"
                                class="group flex press items-center justify-between gap-4 rounded-2xl bg-superficie p-5 text-tinta shadow-card hover:bg-fundo"
                            >
                                <span class="flex items-center gap-3">
                                    <Smartphone class="size-6 text-menta-texto" aria-hidden="true" />
                                    <span
                                        ><span class="block font-semibold">Criar conta de paciente</span
                                        ><span class="text-sm text-tinta-2">Plano do dia e evolução</span></span
                                    >
                                </span>
                                <ArrowRight class="size-5 transition-transform group-hover:translate-x-1" aria-hidden="true" />
                            </Link>
                            <p class="text-center text-sm text-floresta">
                                Já tem conta?
                                <Link :href="route('login.redirect')" class="alvo justify-center font-semibold underline underline-offset-4"
                                    >Entrar</Link
                                >
                            </p>
                        </div>
                    </div>
                </section>

                <section id="faq" aria-labelledby="faq-titulo" class="mx-auto max-w-3xl scroll-mt-24 px-5 pb-24 sm:px-8">
                    <h2 id="faq-titulo" class="text-center text-4xl font-bold sm:text-5xl">Perguntas frequentes</h2>
                    <div class="mt-10 flex flex-col gap-3">
                        <details
                            v-for="(f, i) in faq"
                            :key="f.q"
                            :open="i === 0"
                            class="group rounded-2xl bg-superficie p-5 shadow-card open:ring-2 open:ring-menta"
                        >
                            <summary
                                class="flex min-h-11 cursor-pointer list-none items-center justify-between gap-4 rounded font-semibold [&::-webkit-details-marker]:hidden"
                            >
                                {{ f.q }}
                                <span
                                    class="flex size-8 shrink-0 items-center justify-center rounded-full bg-fundo text-lg transition-transform group-open:rotate-45"
                                    aria-hidden="true"
                                    >+</span
                                >
                            </summary>
                            <p class="mt-3 text-tinta-2">{{ f.a }}</p>
                        </details>
                    </div>
                </section>
            </main>

            <footer class="on-dark relative bg-floresta text-white">
                <svg
                    class="absolute -top-px left-0 h-12 w-full text-fundo sm:h-20"
                    viewBox="0 0 1440 80"
                    preserveAspectRatio="none"
                    aria-hidden="true"
                >
                    <path d="M0 0h1440v28c-180 40-360 52-540 36S540 16 360 20 120 52 0 44z" fill="currentColor" />
                </svg>
                <div class="mx-auto max-w-6xl px-5 pt-28 pb-10 sm:px-8 sm:pt-32">
                    <div class="flex flex-col justify-between gap-6 text-sm text-neblina sm:flex-row sm:items-center">
                        <ul class="flex flex-wrap gap-6">
                            <li v-for="l in nav" :key="l.href">
                                <a :href="l.href" class="alvo rounded hover:text-white">{{ l.label }}</a>
                            </li>
                            <li><Link :href="route('login.redirect')" class="alvo rounded hover:text-white">Entrar</Link></li>
                            <li><a href="/privacidade" class="alvo rounded hover:text-white">Privacidade</a></li>
                        </ul>
                        <p>Projeto de portfólio de Emanuel Brebal · dados fictícios</p>
                    </div>

                    <svg class="pointer-events-none mt-10 w-full select-none" viewBox="0 0 1000 210" aria-hidden="true" focusable="false">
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
