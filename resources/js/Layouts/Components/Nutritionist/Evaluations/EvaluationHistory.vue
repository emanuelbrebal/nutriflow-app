<script setup lang="ts">
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import Sparkline from '@/Layouts/Components/UserDashboard/Sparkline.vue';
import { avaliacoes, fmt, paciente, type Avaliacao } from '@/lib/demo';
import {
  createColumnHelper,
  FlexRender,
  getCoreRowModel,
  getSortedRowModel,
  useVueTable,
  type SortingState,
} from '@tanstack/vue-table';
import { ArrowDown, ArrowDownRight, ArrowDownUp, ArrowUp, ArrowUpRight } from 'lucide-vue-next';
import { h, ref } from 'vue';
import DeltaChip from './DeltaChip.vue';

type Linha = Avaliacao & { dPeso: number | null; dGordura: number | null; dMagra: number | null };

const linhas: Linha[] = avaliacoes.map((a, i) => {
  const ant = avaliacoes[i - 1];
  return {
    ...a,
    dPeso: ant ? a.peso - ant.peso : null,
    dGordura: ant ? a.gordura - ant.gordura : null,
    dMagra: ant ? a.massaMagra - ant.massaMagra : null,
  };
});

const primeira = avaliacoes[0];
const ultima = avaliacoes[avaliacoes.length - 1];

const col = createColumnHelper<Linha>();
const columns = [
  col.accessor('data', { header: 'Data', cell: (c) => fmt.data(c.getValue()), sortingFn: 'alphanumeric' }),
  col.accessor('peso', { header: 'Peso', cell: (c) => `${fmt.dec(c.getValue())} kg` }),
  col.accessor('dPeso', { header: 'Δ peso', enableSorting: false, cell: (c) => h(DeltaChip, { valor: c.getValue(), unidade: ' kg' }) }),
  col.accessor('gordura', { header: '% gordura', cell: (c) => `${fmt.dec(c.getValue())}%` }),
  col.accessor('dGordura', { header: 'Δ gordura', enableSorting: false, cell: (c) => h(DeltaChip, { valor: c.getValue(), unidade: ' p.p.' }) }),
  col.accessor('massaMagra', { header: 'Massa magra', cell: (c) => `${fmt.dec(c.getValue())} kg` }),
  col.accessor('dMagra', { header: 'Δ magra', enableSorting: false, cell: (c) => h(DeltaChip, { valor: c.getValue(), unidade: ' kg', melhorQuando: 'sobe' }) }),
  col.accessor('imc', { header: 'IMC', cell: (c) => fmt.dec(c.getValue()) }),
  col.accessor('cintura', { header: 'Cintura', cell: (c) => `${fmt.dec(c.getValue())} cm` }),
];

const sorting = ref<SortingState>([{ id: 'data', desc: true }]);
const table = useVueTable({
  data: linhas,
  columns,
  state: { get sorting() { return sorting.value; } },
  onSortingChange: (u) => (sorting.value = typeof u === 'function' ? u(sorting.value) : u),
  getCoreRowModel: getCoreRowModel(),
  getSortedRowModel: getSortedRowModel(),
});

const resumo = [
  { label: 'Peso atual', valor: fmt.dec(ultima.peso), un: 'kg', delta: ultima.peso - primeira.peso, du: ' kg', serie: avaliacoes.map((a) => a.peso), melhor: 'cai' as const },
  { label: '% de gordura', valor: fmt.dec(ultima.gordura), un: '%', delta: ultima.gordura - primeira.gordura, du: ' p.p.', serie: avaliacoes.map((a) => a.gordura), melhor: 'cai' as const },
  { label: 'Massa magra', valor: fmt.dec(ultima.massaMagra), un: 'kg', delta: ultima.massaMagra - primeira.massaMagra, du: ' kg', serie: avaliacoes.map((a) => a.massaMagra), melhor: 'sobe' as const },
];

const ordemLabel = (s: false | 'asc' | 'desc') => (s === 'asc' ? 'crescente' : s === 'desc' ? 'decrescente' : 'sem ordenação');
</script>

<template>
  <div class="flex flex-col gap-5">
    <section aria-label="Resumo desde a primeira avaliação" class="on-dark grid gap-4 rounded-2xl bg-floresta p-5 text-white sm:p-6 md:grid-cols-[1.1fr_repeat(3,1fr)]">
      <div class="flex flex-col justify-between gap-2">
        <p class="text-sm text-neblina">Paciente</p>
        <p class="font-display text-2xl font-bold">{{ paciente.nome }}</p>
        <p class="text-sm text-neblina">{{ avaliacoes.length }} avaliações · desde {{ fmt.data(primeira.data) }}</p>
      </div>
      <article v-for="r in resumo" :key="r.label" class="flex flex-col gap-2 rounded-xl bg-floresta-2 p-4">
        <h3 class="font-sans text-sm font-semibold text-neblina">{{ r.label }}</h3>
        <p class="num text-4xl leading-none font-bold">{{ r.valor }}<span class="ml-1 text-base text-neblina">{{ r.un }}</span></p>
        <div class="flex items-center justify-between gap-3">
          <span
            class="num inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-xs font-bold"
            :class="(r.melhor === 'cai') === r.delta < 0 ? 'bg-menta text-floresta' : 'bg-amarelo text-floresta'"
          >
            <ArrowDownRight v-if="r.delta < 0" class="size-3.5" aria-hidden="true" />
            <ArrowUpRight v-else class="size-3.5" aria-hidden="true" />
            {{ r.delta < 0 ? '−' : '+' }}{{ fmt.dec(Math.abs(r.delta)) }}{{ r.du }}
            <span class="sr-only">desde a primeira avaliação</span>
          </span>
          <div class="w-20"><Sparkline :values="r.serie" color="var(--nf-menta)" :height="28" /></div>
        </div>
      </article>
    </section>

    <section aria-labelledby="hist-titulo" class="rounded-2xl bg-superficie p-2 shadow-card sm:p-4">
      <div class="flex flex-wrap items-center justify-between gap-3 px-3 pt-2 pb-3">
        <h2 id="hist-titulo" class="text-lg font-semibold">Todas as avaliações</h2>
        <p class="text-xs text-tinta-2">Variação em relação à avaliação anterior</p>
      </div>
      <Table class="min-w-[860px]">
        <TableHeader>
          <TableRow v-for="hg in table.getHeaderGroups()" :key="hg.id" class="hover:bg-transparent">
            <TableHead
              v-for="(header, i) in hg.headers"
              :key="header.id"
              :aria-sort="header.column.getIsSorted() === 'asc' ? 'ascending' : header.column.getIsSorted() === 'desc' ? 'descending' : undefined"
              :class="i === 0 ? 'sticky left-0 z-10 bg-superficie' : ''"
            >
              <button
                v-if="header.column.getCanSort()"
                type="button"
                class="alvo inline-flex items-center gap-1 rounded uppercase hover:text-tinta"
                :aria-label="`Ordenar por ${header.column.columnDef.header} (${ordemLabel(header.column.getIsSorted())})`"
                @click="header.column.toggleSorting()"
              >
                <FlexRender :render="header.column.columnDef.header" :props="header.getContext()" />
                <ArrowUp v-if="header.column.getIsSorted() === 'asc'" class="size-3.5" aria-hidden="true" />
                <ArrowDown v-else-if="header.column.getIsSorted() === 'desc'" class="size-3.5" aria-hidden="true" />
                <ArrowDownUp v-else class="size-3.5 opacity-50" aria-hidden="true" />
              </button>
              <FlexRender v-else :render="header.column.columnDef.header" :props="header.getContext()" />
            </TableHead>
          </TableRow>
        </TableHeader>
        <TableBody>
          <TableRow v-for="(row, ri) in table.getRowModel().rows" :key="row.id">
            <TableCell
              v-for="(cell, i) in row.getVisibleCells()"
              :key="cell.id"
              class="tabular-nums"
              :class="[i === 0 ? 'sticky left-0 z-10 bg-superficie font-sans font-semibold' : '', ri === 0 && sorting[0]?.id === 'data' && sorting[0]?.desc ? 'font-semibold' : '']"
            >
              <FlexRender :render="cell.column.columnDef.cell" :props="cell.getContext()" />
            </TableCell>
          </TableRow>
        </TableBody>
      </Table>
    </section>
  </div>
</template>
