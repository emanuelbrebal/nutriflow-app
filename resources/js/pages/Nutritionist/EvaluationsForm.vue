<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/components/ui/tabs';
import Textarea from '@/components/ui/textarea/Textarea.vue';
import EvaluationHistory from '@/Layouts/Components/Nutritionist/Evaluations/EvaluationHistory.vue';
import Metrics from '@/Layouts/Components/Nutritionist/NewEvaluation/Metrics.vue';
import ProfessionalLayout from '@/Layouts/ProfessionalLayout.vue';
import { paciente } from '@/lib/demo';
import { Head } from '@inertiajs/vue3';
import { guardarNaUrl, lerDaUrl } from '@/lib/url';
import { Save } from 'lucide-vue-next';
import { ref, watch } from 'vue';

defineOptions({ layout: ProfessionalLayout });

const dataDeHoje = new Date().toISOString().slice(0, 10);
const aba = ref(lerDaUrl('aba', ['nova', 'historico'] as const, 'nova'));
watch(aba, (v) => guardarNaUrl('aba', v === 'nova' ? null : v));

const resultados = [
  { label: '% de gordura', valor: '21,5', un: '%' },
  { label: 'IMC', valor: '22,9', un: '' },
  { label: 'Massa gorda', valor: '15,1', un: 'kg' },
  { label: 'Massa magra', valor: '55,4', un: 'kg' },
  { label: 'TMB', valor: '1.650', un: 'kcal' },
];
</script>

<template>
  <Head title="Avaliações" />

  <div class="mx-auto flex max-w-6xl flex-col gap-6">
    <Tabs v-model="aba" class="gap-6">
      <header class="flex flex-wrap items-end justify-between gap-4">
        <div>
          <p class="text-sm font-semibold text-tinta-2">Avaliação física · {{ paciente.nome }}</p>
          <h1 class="mt-1 text-3xl font-bold sm:text-4xl">Avaliações</h1>
        </div>
        <TabsList aria-label="Seção">
          <TabsTrigger value="nova">Nova avaliação</TabsTrigger>
          <TabsTrigger value="historico">Histórico</TabsTrigger>
        </TabsList>
      </header>

      <TabsContent value="historico">
        <EvaluationHistory />
      </TabsContent>

      <TabsContent value="nova">
        <div class="grid grid-cols-1 gap-5 lg:grid-cols-3">
          <main class="space-y-5 lg:col-span-2">
            <Card>
              <CardHeader>
                <CardTitle>Informações básicas</CardTitle>
              </CardHeader>
              <CardContent class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="space-y-2">
                  <Label for="assessment_date">Data da avaliação</Label>
                  <Input id="assessment_date" type="date" :model-value="dataDeHoje" />
                </div>
                <div class="space-y-2">
                  <Label for="weight">Peso (kg)</Label>
                  <Input id="weight" type="number" step="0.1" model-value="70.5" />
                </div>
                <div class="space-y-2">
                  <Label for="height">Altura (cm)</Label>
                  <Input id="height" type="number" model-value="175" />
                </div>
              </CardContent>
            </Card>
            <Metrics />
          </main>

          <aside class="flex flex-col gap-5">
            <section aria-labelledby="res-titulo" class="on-dark rounded-2xl bg-floresta p-5 text-white lg:sticky lg:top-6">
              <h2 id="res-titulo" class="text-lg font-semibold">Resultados</h2>
              <p class="text-xs text-neblina">Calculados a partir das medidas</p>
              <dl class="mt-4 grid grid-cols-2 gap-3">
                <div
                  v-for="(r, i) in resultados"
                  :key="r.label"
                  class="rounded-xl p-3"
                  :class="i === 0 ? 'col-span-2 bg-menta text-floresta' : 'bg-floresta-2'"
                >
                  <dt class="text-xs font-semibold" :class="i === 0 ? '' : 'text-neblina'">{{ r.label }}</dt>
                  <dd class="num font-bold" :class="i === 0 ? 'text-4xl' : 'text-2xl'">
                    {{ r.valor }}<span class="ml-1 text-sm font-semibold">{{ r.un }}</span>
                  </dd>
                </div>
              </dl>
              <Button variant="accent" class="mt-5 w-full"><Save aria-hidden="true" /> Salvar avaliação</Button>
            </section>
            <Card>
              <CardHeader>
                <CardTitle>Observações</CardTitle>
              </CardHeader>
              <CardContent>
                <Label for="obs" class="sr-only">Observações da consulta</Label>
                <Textarea
                  id="obs"
                  class="min-h-28"
                  placeholder="Digite as observações da consulta…"
                  model-value="Paciente relata boa adesão à dieta. Sentiu melhora na disposição. Aumentar foco em hidratação."
                />
              </CardContent>
            </Card>
          </aside>
        </div>
      </TabsContent>
    </Tabs>
  </div>
</template>
