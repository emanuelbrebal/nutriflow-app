<script setup lang="ts">
import { Button } from '@/components/ui/button';
import KpiColumn from '@/Layouts/Components/UserDashboard/KpiColumn.vue';
import MetricCard from '@/Layouts/Components/UserDashboard/MetricCard.vue';
import NutriNote from '@/Layouts/Components/UserDashboard/NutriNote.vue';
import WeekStrip from '@/Layouts/Components/UserDashboard/WeekStrip.vue';
import WeeklyChart from '@/Layouts/Components/UserDashboard/WeeklyChart.vue';
import UserLayout from '@/Layouts/UserLayout.vue';
import { fmt, hoje, meta, semana } from '@/lib/demo';
import { Head, usePage } from '@inertiajs/vue3';
import { Droplet } from 'lucide-vue-next';
import { computed } from 'vue';

defineOptions({ layout: UserLayout });

const page = usePage();
const nome = computed(() => ((page.props.auth?.user as any)?.name ?? '').split(' ')[0]);
const dataHoje = new Date().toLocaleDateString('pt-BR', { weekday: 'long', day: 'numeric', month: 'long' });

const perdido = meta.pesoInicial - meta.pesoAtual;
const alvo = meta.pesoInicial - meta.pesoAlvo;
const pesos = [82.4, 81.6, 80.9, 81.2, 80.1, 79.2];

const cards = [
  {
    label: 'Proteínas', valor: fmt.int(hoje.proteina.atual), unidade: 'g', cor: 'var(--nf-proteina)',
    pct: (hoje.proteina.atual / hoje.proteina.meta) * 100, detalhe: `meta de ${hoje.proteina.meta} g`, serie: semana.map((d) => d.proteina),
  },
  {
    label: 'Carboidratos', valor: fmt.int(hoje.carbo.atual), unidade: 'g', cor: 'var(--nf-carbo)',
    pct: (hoje.carbo.atual / hoje.carbo.meta) * 100, detalhe: `meta de ${hoje.carbo.meta} g`, serie: semana.map((d) => d.carbo),
  },
  {
    label: 'Gorduras', valor: fmt.int(hoje.gordura.atual), unidade: 'g', cor: 'var(--nf-gordura)',
    pct: (hoje.gordura.atual / hoje.gordura.meta) * 100, detalhe: `meta de ${hoje.gordura.meta} g`, serie: semana.map((d) => d.gordura),
  },
  {
    label: 'Meta de peso', valor: `−${fmt.dec(perdido)}`, unidade: 'kg', cor: 'var(--nf-floresta)',
    pct: (perdido / alvo) * 100, detalhe: `${fmt.dec(meta.pesoAtual)} kg hoje · alvo ${fmt.dec(meta.pesoAlvo)} kg`, serie: pesos.map((p) => -p),
  },
];
</script>

<template>
  <Head title="Meu painel" />

  <div class="mx-auto flex max-w-6xl flex-col gap-6">
    <header class="flex flex-wrap items-end justify-between gap-4">
      <div>
        <p class="text-sm font-semibold text-tinta-2 first-letter:uppercase">{{ dataHoje }}</p>
        <h1 class="mt-1 text-3xl font-bold sm:text-4xl">Bom te ver, {{ nome || 'paciente' }}.</h1>
      </div>
      <Button variant="outline"><Droplet aria-hidden="true" class="text-agua" /> Registrar água</Button>
    </header>

    <div class="grid grid-cols-1 gap-5 lg:grid-cols-12">
      <div class="lg:col-span-4 lg:row-span-2">
        <KpiColumn />
      </div>

      <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:col-span-8">
        <MetricCard v-for="c in cards" :key="c.label" v-bind="c" />
      </div>

      <section aria-label="Semana" class="rounded-2xl bg-superficie p-5 shadow-card lg:col-span-8">
        <div class="mb-3 flex items-center justify-between">
          <h2 class="text-lg font-semibold">Sua semana</h2>
          <span class="text-xs font-semibold text-tinta-2">meta ± 10%</span>
        </div>
        <WeekStrip />
      </section>

      <div class="lg:col-span-8">
        <WeeklyChart />
      </div>
      <div class="lg:col-span-4">
        <NutriNote />
      </div>
    </div>
  </div>
</template>
