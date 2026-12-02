<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import MacroBar from '@/Layouts/Components/Nutritionist/DietBuilder/MacroBar.vue';
import ProfessionalLayout from '@/Layouts/ProfessionalLayout.vue';
import { fmt, paciente, protocolo, type Refeicao } from '@/lib/demo';
import { Head } from '@inertiajs/vue3';
import { Clock, Plus, Search, Send, Trash2 } from 'lucide-vue-next';
import { computed } from 'vue';

defineOptions({ layout: ProfessionalLayout });

// totais pela primeira opção de cada refeição (substituições não somam)
const somaRefeicao = (r: Refeicao) =>
  r.opcoes[0].itens.reduce((a, i) => ({ kcal: a.kcal + i.kcal, p: a.p + i.p, c: a.c + i.c, g: a.g + i.g }), { kcal: 0, p: 0, c: 0, g: 0 });

const totais = computed(() =>
  protocolo.refeicoes.map(somaRefeicao).reduce((a, t) => ({ kcal: a.kcal + t.kcal, p: a.p + t.p, c: a.c + t.c, g: a.g + t.g }), { kcal: 0, p: 0, c: 0, g: 0 }),
);
const m = protocolo.metas;
const pctKcal = computed(() => Math.round((totais.value.kcal / m.kcal) * 100));
</script>

<template>
  <Head title="Montador de dieta" />

  <div class="mx-auto flex max-w-6xl flex-col gap-6 pb-28 lg:pb-0">
    <header class="flex flex-wrap items-end justify-between gap-4">
      <div>
        <p class="text-sm font-semibold text-tinta-2">Protocolo para {{ paciente.nome }}</p>
        <h1 class="mt-1 text-3xl font-bold sm:text-4xl">Montador de dieta</h1>
      </div>
      <Button><Send aria-hidden="true" /> Salvar e publicar</Button>
    </header>

    <div class="grid grid-cols-1 gap-5 lg:grid-cols-12">
      <main class="flex flex-col gap-5 lg:col-span-8">
        <div class="rounded-2xl bg-superficie p-5 shadow-card">
          <Label for="protocol_name" class="text-sm font-semibold">Nome do protocolo</Label>
          <Input id="protocol_name" type="text" :model-value="protocolo.nome" class="mt-2" />
        </div>

        <article v-for="r in protocolo.refeicoes" :key="r.nome" class="rounded-2xl bg-superficie p-5 shadow-card">
          <header class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3">
              <span class="inline-flex items-center gap-1 rounded-full bg-menta-claro px-2.5 py-1 text-xs font-bold text-floresta">
                <Clock class="size-3.5" aria-hidden="true" />{{ r.hora }}
              </span>
              <h2 class="text-lg font-semibold">{{ r.nome }}</h2>
            </div>
            <p class="num text-lg font-bold">{{ fmt.int(somaRefeicao(r).kcal) }} <span class="text-sm font-semibold text-tinta-2">kcal</span></p>
          </header>

          <div v-for="(o, oi) in r.opcoes" :key="o.rotulo" class="mt-4">
            <p class="mb-1 text-xs font-semibold tracking-wide text-tinta-2 uppercase">
              {{ o.rotulo }}<span v-if="oi > 0"> · não soma no total</span>
            </p>
            <ul class="divide-y divide-linha rounded-xl border border-linha" :class="oi > 0 ? 'border-dashed' : ''">
              <li v-for="it in o.itens" :key="it.nome" class="grid grid-cols-[1fr_auto] items-center gap-x-4 gap-y-1 px-4 py-2.5 sm:grid-cols-[1fr_auto_auto]">
                <div class="min-w-0">
                  <p class="truncate font-medium">{{ it.nome }}</p>
                  <p class="text-xs text-tinta-2">{{ it.qtd }}</p>
                </div>
                <p class="hidden gap-3 text-xs text-tinta-2 tabular-nums sm:flex" :aria-label="`Proteínas ${it.p} g, carboidratos ${it.c} g, gorduras ${it.g} g`">
                  <span><b class="text-tinta">{{ it.p }}</b> P</span><span><b class="text-tinta">{{ it.c }}</b> C</span><span><b class="text-tinta">{{ it.g }}</b> G</span>
                </p>
                <p class="text-right text-sm font-semibold tabular-nums">{{ it.kcal }} kcal</p>
              </li>
            </ul>
          </div>

          <footer class="mt-4 flex items-center justify-between">
            <Button variant="outline" size="sm"><Search aria-hidden="true" /> Adicionar alimento</Button>
            <Button variant="ghost" size="icon" class="text-destructive hover:bg-destructive/10 hover:text-destructive">
              <Trash2 aria-hidden="true" /><span class="sr-only">Remover {{ r.nome }}</span>
            </Button>
          </footer>
        </article>

        <button
          type="button"
          class="press flex items-center justify-center gap-2 rounded-2xl border-2 border-dashed border-input bg-transparent p-5 font-semibold text-tinta-2 hover:border-menta-texto hover:text-menta-texto"
        >
          <Plus class="size-4" aria-hidden="true" /> Adicionar refeição
        </button>
      </main>

      <!-- totais: coluna fixa no desktop -->
      <aside class="hidden lg:col-span-4 lg:block">
        <section aria-labelledby="totais-titulo" class="on-dark sticky top-6 flex flex-col gap-5 rounded-2xl bg-floresta p-6 text-white">
          <div>
            <h2 id="totais-titulo" class="text-lg font-semibold">Totais do protocolo</h2>
            <p class="text-xs text-neblina">Metas da avaliação de {{ protocolo.baseadoEm }}</p>
          </div>
          <div>
            <p class="num text-6xl leading-none font-bold">{{ fmt.int(totais.kcal) }}</p>
            <p class="mt-1 text-sm text-neblina">de {{ fmt.int(m.kcal) }} kcal · {{ pctKcal }}% da meta</p>
            <div class="mt-3 h-3 overflow-hidden rounded-full bg-floresta-2" aria-hidden="true">
              <div class="h-full rounded-full bg-menta" :style="{ width: `${Math.min(pctKcal, 100)}%` }" />
            </div>
          </div>
          <div class="flex flex-col gap-4 border-t border-floresta-2 pt-5">
            <MacroBar label="Proteínas" :atual="totais.p" :meta="m.p" unidade="g" cor="var(--nf-proteina)" />
            <MacroBar label="Carboidratos" :atual="totais.c" :meta="m.c" unidade="g" cor="var(--nf-carbo)" />
            <MacroBar label="Gorduras" :atual="totais.g" :meta="m.g" unidade="g" cor="var(--nf-gordura)" />
          </div>
        </section>
      </aside>
    </div>

    <!-- totais: barra fixa no celular/tablet -->
    <section
      aria-label="Totais do protocolo"
      class="on-dark fixed inset-x-3 bottom-[max(0.75rem,env(safe-area-inset-bottom))] z-30 rounded-2xl bg-floresta p-4 text-white shadow-float lg:hidden"
    >
      <div class="flex items-baseline justify-between">
        <p class="num text-2xl font-bold">{{ fmt.int(totais.kcal) }}<span class="text-sm font-semibold text-neblina"> / {{ fmt.int(m.kcal) }} kcal</span></p>
        <p class="text-xs font-semibold text-neblina">{{ pctKcal }}%</p>
      </div>
      <div class="mt-2 grid grid-cols-3 gap-3">
        <MacroBar compacto label="P" :atual="totais.p" :meta="m.p" unidade="g" cor="var(--nf-proteina)" />
        <MacroBar compacto label="C" :atual="totais.c" :meta="m.c" unidade="g" cor="var(--nf-carbo)" />
        <MacroBar compacto label="G" :atual="totais.g" :meta="m.g" unidade="g" cor="var(--nf-gordura)" />
      </div>
    </section>
  </div>
</template>
