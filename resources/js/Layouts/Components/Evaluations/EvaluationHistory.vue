<script setup lang="ts">
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import { diferenca, resumo, type Evaluation } from '@/lib/evaluations';
import { fmt } from '@/lib/format';
import { computed } from 'vue';
import DeltaChip from './DeltaChip.vue';
import Sparkline from './Sparkline.vue';
import TrendChart from './TrendChart.vue';

const props = defineProps<{ evaluations: Evaluation[] }>();

const medidas = computed(() => resumo(props.evaluations).slice(0, 3));
const primeira = computed(() => props.evaluations[props.evaluations.length - 1]);
const linhas = computed(() =>
    props.evaluations.map((e, i) => {
        const antes = props.evaluations[i + 1];
        return {
            ...e,
            dPeso: diferenca(e.weight_kg, antes?.weight_kg),
            dGordura: diferenca(e.body_fat_percentage, antes?.body_fat_percentage),
            dMagra: diferenca(e.lean_mass, antes?.lean_mass),
        };
    }),
);
</script>

<template>
    <div class="flex flex-col gap-5">
        <section aria-label="Situação atual" class="on-dark grid gap-3 rounded-2xl bg-floresta p-4 text-white sm:grid-cols-3 sm:p-5">
            <p class="text-sm text-neblina sm:col-span-3">
                {{ evaluations.length === 1 ? '1 avaliação, em' : `${evaluations.length} avaliações, desde` }}
                {{ fmt.data(primeira.evaluation_date) }}
            </p>
            <article
                v-for="m in medidas"
                :key="m.campo"
                class="flex flex-wrap items-end justify-between gap-3 rounded-xl bg-floresta-2 p-4 sm:flex-col sm:items-stretch"
            >
                <div>
                    <h2 class="font-sans text-sm font-semibold text-neblina">{{ m.label }}</h2>
                    <p class="mt-1 num text-4xl leading-none font-bold">
                        {{ fmt.dec(m.atual) }}<span class="ml-1 text-base text-neblina">{{ m.unidade }}</span>
                    </p>
                </div>
                <div v-if="m.variacao !== null" class="flex flex-col items-end gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <DeltaChip :valor="m.variacao" :unidade="m.delta" :melhor="m.melhor" escuro />
                    <div class="w-20"><Sparkline :values="m.pontos.map((p) => p.valor)" color="var(--nf-menta)" :height="28" /></div>
                </div>
            </article>
        </section>

        <TrendChart :evaluations="evaluations" />

        <section aria-labelledby="hist-titulo" class="rounded-2xl bg-superficie p-3 shadow-card sm:p-4">
            <div class="flex flex-wrap items-baseline justify-between gap-x-3 px-2 pt-1 pb-3">
                <h2 id="hist-titulo" class="text-lg font-semibold">Todas as avaliações</h2>
                <p class="text-xs text-tinta-2">Variação contra a anterior</p>
            </div>

            <!-- celular: uma avaliação por bloco, sem rolagem lateral -->
            <ol class="divide-y divide-linha md:hidden">
                <li v-for="e in linhas" :key="e.id" class="px-2 py-4">
                    <h3 class="font-sans text-sm font-semibold">{{ fmt.data(e.evaluation_date) }}</h3>
                    <dl class="mt-2 grid gap-2">
                        <div class="flex flex-wrap items-center justify-between gap-x-3">
                            <dt class="text-sm text-tinta-2">% de gordura</dt>
                            <dd class="flex items-center gap-2 num font-bold">
                                <DeltaChip v-if="e.dGordura !== null" :valor="e.dGordura" unidade=" p.p." melhor="cai" />{{
                                    fmt.dec(e.body_fat_percentage)
                                }}%
                            </dd>
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-x-3">
                            <dt class="text-sm text-tinta-2">Peso</dt>
                            <dd class="flex items-center gap-2 num font-bold">
                                <DeltaChip v-if="e.dPeso !== null" :valor="e.dPeso" unidade=" kg" />{{ fmt.dec(e.weight_kg) }} kg
                            </dd>
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-x-3">
                            <dt class="text-sm text-tinta-2">Massa magra</dt>
                            <dd class="flex items-center gap-2 num font-bold">
                                <DeltaChip v-if="e.dMagra !== null" :valor="e.dMagra" unidade=" kg" melhor="sobe" />{{ fmt.dec(e.lean_mass) }} kg
                            </dd>
                        </div>
                    </dl>
                    <p v-if="e.observations" class="mt-3 text-sm text-tinta-2">{{ e.observations }}</p>
                </li>
            </ol>

            <div class="hidden md:block">
                <Table>
                    <TableHeader>
                        <TableRow class="hover:bg-transparent">
                            <TableHead>Data</TableHead>
                            <TableHead>% de gordura</TableHead>
                            <TableHead>Peso</TableHead>
                            <TableHead>Massa magra</TableHead>
                            <TableHead>IMC</TableHead>
                            <TableHead>Gasto basal</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow v-for="e in linhas" :key="e.id">
                            <TableCell class="font-semibold whitespace-nowrap">{{ fmt.data(e.evaluation_date) }}</TableCell>
                            <TableCell class="tabular-nums">
                                <span class="mr-2 inline-block w-12">{{ fmt.dec(e.body_fat_percentage) }}%</span>
                                <DeltaChip :valor="e.dGordura" unidade=" p.p." melhor="cai" />
                            </TableCell>
                            <TableCell class="tabular-nums">
                                <span class="mr-2 inline-block w-16">{{ fmt.dec(e.weight_kg) }} kg</span>
                                <DeltaChip :valor="e.dPeso" unidade=" kg" />
                            </TableCell>
                            <TableCell class="tabular-nums">
                                <span class="mr-2 inline-block w-16">{{ fmt.dec(e.lean_mass) }} kg</span>
                                <DeltaChip :valor="e.dMagra" unidade=" kg" melhor="sobe" />
                            </TableCell>
                            <TableCell class="tabular-nums">{{ fmt.dec(e.imc) }}</TableCell>
                            <TableCell class="whitespace-nowrap tabular-nums">{{ fmt.int(e.basal_metabolic_rate) }} kcal</TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            </div>
        </section>
    </div>
</template>
