<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { fmt, hoje } from '@/lib/demo';
import { Droplet, Flame, Plus } from 'lucide-vue-next';
import { computed } from 'vue';
import CaloriesRing from './CaloriesRing.vue';

const copos = computed(() => Math.round(hoje.agua.meta / hoje.agua.coposDe));
const bebidos = computed(() => Math.round(hoje.agua.atual / hoje.agua.coposDe));
</script>

<template>
  <section aria-labelledby="kpi-hoje" class="on-dark flex h-full flex-col gap-4 rounded-2xl bg-floresta p-5 text-white sm:p-6">
    <header class="flex items-center justify-between">
      <h2 id="kpi-hoje" class="text-lg font-semibold">Hoje</h2>
      <span class="inline-flex items-center gap-1.5 rounded-full bg-floresta-2 px-3 py-1 text-xs font-semibold text-neblina">
        <Flame class="size-3.5 text-amarelo" aria-hidden="true" />
        {{ hoje.sequenciaDias }} dias seguidos
      </span>
    </header>

    <CaloriesRing :atual="hoje.calorias.atual" :meta="hoje.calorias.meta" />

    <div class="rounded-xl bg-floresta-2 p-4">
      <div class="flex items-baseline justify-between">
        <h3 class="flex items-center gap-2 font-sans text-sm font-semibold text-neblina">
          <Droplet class="size-4 text-agua" aria-hidden="true" /> Água
        </h3>
        <p class="num text-2xl font-bold">
          {{ fmt.dec(hoje.agua.atual) }}<span class="text-base font-semibold text-neblina"> / {{ fmt.dec(hoje.agua.meta) }} L</span>
        </p>
      </div>
      <ol class="mt-3 grid grid-cols-[repeat(auto-fill,minmax(14px,1fr))] gap-1.5" :aria-label="`${bebidos} de ${copos} copos de 250 ml`">
        <li
          v-for="n in copos"
          :key="n"
          class="h-6 rounded-md"
          :class="n <= bebidos ? 'bg-agua' : 'border border-neblina/40'"
        />
      </ol>
    </div>

    <Button variant="accent" class="mt-auto w-full">
      <Plus aria-hidden="true" /> Registrar refeição
    </Button>
  </section>
</template>
