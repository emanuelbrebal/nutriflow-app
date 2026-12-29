<script setup lang="ts">
import { fmt } from '@/lib/demo';
import { ArrowDownRight, ArrowUpRight, Minus } from 'lucide-vue-next';
import { computed } from 'vue';

// queda é o resultado desejado para peso, % de gordura e cintura; para massa magra, alta
const props = withDefaults(defineProps<{ valor: number | null; unidade?: string; melhorQuando?: 'cai' | 'sobe' }>(), {
  unidade: '',
  melhorQuando: 'cai',
});

const estado = computed(() => {
  if (props.valor === null) return 'nulo';
  if (Math.abs(props.valor) < 0.05) return 'igual';
  const caiu = props.valor < 0;
  return (props.melhorQuando === 'cai') === caiu ? 'bom' : 'atencao';
});
const texto = computed(() => {
  if (props.valor === null) return '—';
  const s = props.valor > 0 ? '+' : props.valor < 0 ? '−' : '';
  return `${s}${fmt.dec(Math.abs(props.valor))}${props.unidade}`;
});
</script>

<template>
  <span v-if="estado === 'nulo'" class="text-tinta-2" aria-label="sem avaliação anterior">—</span>
  <span
    v-else
    class="num inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-xs font-bold"
    :class="{
      'bg-menta-claro text-floresta': estado === 'bom',
      'bg-gordura/30 text-tinta': estado === 'atencao',
      'bg-muted text-tinta-2': estado === 'igual',
    }"
  >
    <ArrowDownRight v-if="valor! < 0 && estado !== 'igual'" class="size-3.5" aria-hidden="true" />
    <ArrowUpRight v-else-if="estado !== 'igual'" class="size-3.5" aria-hidden="true" />
    <Minus v-else class="size-3.5" aria-hidden="true" />
    {{ texto }}
    <span class="sr-only">{{ estado === 'bom' ? '(melhora)' : estado === 'atencao' ? '(piora)' : '(estável)' }}</span>
  </span>
</template>
