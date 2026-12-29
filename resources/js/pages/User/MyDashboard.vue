<script setup lang="ts">
import { Button } from '@/components/ui/button';
import MacroRing from '@/Layouts/Components/Diet/MacroRing.vue';
import DeltaChip from '@/Layouts/Components/Evaluations/DeltaChip.vue';
import Sparkline from '@/Layouts/Components/Evaluations/Sparkline.vue';
import TrendChart from '@/Layouts/Components/Evaluations/TrendChart.vue';
import UserLayout from '@/Layouts/UserLayout.vue';
import { resumo, type Evaluation } from '@/lib/evaluations';
import { fmt, iniciais } from '@/lib/format';
import type { DietProtocol } from '@/types';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { ArrowRight } from 'lucide-vue-next';
import { computed } from 'vue';
import { route } from 'ziggy-js';

defineOptions({ layout: UserLayout });

const props = defineProps<{ evaluations: Evaluation[]; protocol: DietProtocol | null; nutritionist: string | null }>();

const page = usePage();
const nome = computed(() => (page.props.auth as { user?: { name?: string } }).user?.name?.split(' ')[0]);
const agora = new Date();
const dataHoje = agora.toLocaleDateString('pt-BR', { weekday: 'long', day: 'numeric', month: 'long' });
const hora = agora.toTimeString().slice(0, 5);

const medidas = computed(() => resumo(props.evaluations));
const proxima = computed(() => props.protocol?.meals.find((m) => m.time >= hora) ?? null);
</script>

<template>
    <Head title="Meu painel" />

    <div class="mx-auto flex max-w-6xl flex-col gap-5">
        <header>
            <p class="text-sm font-semibold text-tinta-2 first-letter:uppercase">{{ dataHoje }}</p>
            <h1 class="mt-1 text-3xl font-bold sm:text-4xl">Bom te ver, {{ nome || 'paciente' }}.</h1>
        </header>

        <div class="grid grid-cols-1 gap-5 lg:grid-cols-12">
            <section aria-labelledby="plano" class="on-dark flex flex-col gap-5 rounded-2xl bg-floresta p-5 text-white sm:p-6 lg:col-span-4">
                <h2 id="plano" class="text-lg font-semibold">Seu plano de hoje</h2>
                <template v-if="protocol">
                    <MacroRing :totals="protocol.totals" />
                    <ol class="flex flex-col gap-1" aria-label="Refeições de hoje">
                        <li
                            v-for="m in protocol.meals"
                            :key="m.id"
                            class="flex flex-wrap items-baseline justify-between gap-x-3 rounded-xl px-3 py-2.5"
                            :class="m.id === proxima?.id ? 'bg-floresta-2 font-semibold' : ''"
                            :aria-current="m.id === proxima?.id ? 'step' : undefined"
                        >
                            <span>{{ m.title }}<span v-if="m.id === proxima?.id" class="ml-2 text-sm text-menta">a seguir</span></span>
                            <span class="num text-neblina">{{ m.time }}</span>
                        </li>
                    </ol>
                    <Button as-child variant="accent" class="mt-auto h-auto min-h-11 w-full whitespace-normal">
                        <Link :href="route('user.my-diet')">Ver minha dieta <ArrowRight aria-hidden="true" /></Link>
                    </Button>
                </template>
                <template v-else>
                    <p class="text-neblina">
                        {{ nutritionist ? 'Sua dieta aparece aqui assim que for publicada.' : 'Vincule um nutricionista para receber sua dieta.' }}
                    </p>
                    <Button v-if="!nutritionist" as-child variant="accent" class="h-auto min-h-11 w-full whitespace-normal">
                        <Link :href="route('user.my-profile')">Vincular nutricionista</Link>
                    </Button>
                </template>
            </section>

            <div class="flex min-w-0 flex-col gap-5 lg:col-span-8">
                <section v-if="medidas.length" aria-label="Última avaliação" class="flex flex-wrap gap-4">
                    <article
                        v-for="m in medidas"
                        :key="m.campo"
                        class="flex flex-[1_1_9rem] flex-col gap-2 rounded-2xl bg-superficie p-4 shadow-card sm:p-5"
                    >
                        <h2 class="font-sans text-sm font-semibold text-tinta-2">{{ m.label }}</h2>
                        <p class="num text-3xl leading-none font-bold sm:text-4xl">
                            {{ fmt.dec(m.atual) }}<span class="ml-1 text-base font-semibold text-tinta-2">{{ m.unidade }}</span>
                        </p>
                        <div v-if="m.variacao !== null" class="mt-auto flex flex-wrap items-center justify-between gap-2 pt-1">
                            <DeltaChip :valor="m.variacao" :unidade="m.delta" :melhor="m.melhor" />
                            <div class="hidden w-20 sm:block"><Sparkline :values="m.pontos.map((p) => p.valor)" :height="28" /></div>
                        </div>
                    </article>
                </section>
                <section v-else class="rounded-2xl bg-superficie p-5 shadow-card">
                    <h2 class="text-lg font-semibold">Sua evolução</h2>
                    <p class="mt-1 text-tinta-2">Peso e % de gordura aparecem aqui depois da primeira avaliação.</p>
                </section>

                <TrendChart :evaluations="evaluations" />

                <article v-if="protocol?.message" class="flex flex-col gap-4 rounded-2xl bg-menta-claro p-5 text-floresta">
                    <h2 class="text-lg font-semibold">Recado do plano</h2>
                    <p class="leading-relaxed">{{ protocol.message }}</p>
                    <footer v-if="nutritionist" class="flex items-center gap-3 text-sm font-semibold">
                        <span
                            class="flex size-9 shrink-0 items-center justify-center rounded-full bg-floresta text-xs font-bold text-white"
                            aria-hidden="true"
                            >{{ iniciais(nutritionist) }}</span
                        >
                        {{ nutritionist }}
                    </footer>
                </article>
            </div>
        </div>
    </div>
</template>
