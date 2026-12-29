<script setup lang="ts">
import { LineChart } from '@/components/ui/chart-line';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/components/ui/tabs';
import { hoje, semana } from '@/lib/demo';
import { token } from '@/lib/tokens';
import { guardarNaUrl, lerDaUrl } from '@/lib/url';
import { onMounted, ref, watch } from 'vue';

const grafico = ref(lerDaUrl('grafico', ['cal', 'macros', 'agua'] as const, 'cal'));
watch(grafico, (v) => guardarNaUrl('grafico', v === 'cal' ? null : v));

const pronto = ref(false);
const cores = ref({ menta: '', floresta: '', proteina: '', gordura: '', agua: '', linha: '' });
onMounted(() => {
  cores.value = {
    menta: token('menta-texto'),
    floresta: token('floresta'),
    proteina: token('proteina'),
    gordura: token('gordura'),
    agua: token('agua'),
    linha: token('tinta-2'),
  };
  pronto.value = true;
});

const dadosCal = semana.map((d) => ({ dia: d.dia, Consumo: d.calorias, Meta: hoje.calorias.meta }));
const dadosMacro = semana.map((d) => ({ dia: d.dia, Proteínas: d.proteina, Carboidratos: d.carbo, Gorduras: d.gordura }));
const dadosAgua = semana.map((d) => ({ dia: d.dia, Água: d.agua, Meta: hoje.agua.meta }));
const num = (t: number | Date) => (typeof t === 'number' ? t.toLocaleString('pt-BR') : '');
</script>

<template>
  <section aria-labelledby="semana-titulo" class="flex flex-col gap-4 rounded-2xl bg-superficie p-5 shadow-card sm:p-6">
    <Tabs v-model="grafico" class="gap-4">
      <div class="flex flex-wrap items-center justify-between gap-3">
        <h2 id="semana-titulo" class="text-lg font-semibold">Últimos 7 dias</h2>
        <TabsList aria-label="Indicador do gráfico">
          <TabsTrigger value="cal">Calorias</TabsTrigger>
          <TabsTrigger value="macros">Macros</TabsTrigger>
          <TabsTrigger value="agua">Água</TabsTrigger>
        </TabsList>
      </div>
      <template v-if="pronto">
        <TabsContent value="cal">
          <LineChart :data="dadosCal" index="dia" :categories="['Consumo', 'Meta']" :colors="[cores.menta, cores.linha]" :y-formatter="num" class="h-[240px] pb-6" />
        </TabsContent>
        <TabsContent value="macros">
          <LineChart
            :data="dadosMacro"
            index="dia"
            :categories="['Proteínas', 'Carboidratos', 'Gorduras']"
            :colors="[cores.proteina, cores.menta, cores.gordura]"
            :y-formatter="num"
            class="h-[240px] pb-6"
          />
        </TabsContent>
        <TabsContent value="agua">
          <LineChart :data="dadosAgua" index="dia" :categories="['Água', 'Meta']" :colors="[cores.agua, cores.linha]" :y-formatter="num" class="h-[240px] pb-6" />
        </TabsContent>
      </template>
    </Tabs>
  </section>
</template>
