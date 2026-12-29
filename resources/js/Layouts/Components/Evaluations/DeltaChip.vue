<script setup lang="ts">
import { fmt } from '@/lib/format';
import { ArrowDownRight, ArrowUpRight, Minus } from 'lucide-vue-next';
import { computed } from 'vue';

// peso e cintura não têm direção certa sem saber o objetivo: ficam neutros
const props = withDefaults(defineProps<{ valor: number | null; unidade?: string; melhor?: 'cai' | 'sobe' | null; escuro?: boolean }>(), {
    unidade: '',
    melhor: null,
});

const estado = computed(() => {
    if (props.valor === null || Math.abs(props.valor) < 0.05 || !props.melhor) return 'neutro';
    return (props.melhor === 'cai') === props.valor < 0 ? 'bom' : 'atencao';
});
const cor = computed(() => {
    if (props.escuro) return { bom: 'bg-menta text-floresta', atencao: 'bg-gordura text-tinta', neutro: 'bg-white/15 text-white' }[estado.value];
    return { bom: 'bg-menta-claro text-floresta', atencao: 'bg-gordura/30 text-tinta', neutro: 'bg-muted text-tinta-2' }[estado.value];
});
const icone = computed(() => (Math.abs(props.valor ?? 0) < 0.05 ? Minus : (props.valor ?? 0) < 0 ? ArrowDownRight : ArrowUpRight));
const sinal = computed(() => (Math.abs(props.valor ?? 0) < 0.05 ? '' : (props.valor ?? 0) > 0 ? '+' : '−'));
</script>

<template>
    <span v-if="valor === null" class="text-tinta-2"><span aria-hidden="true">—</span><span class="sr-only">sem comparação</span></span>
    <span v-else class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 num text-xs font-bold whitespace-nowrap" :class="cor">
        <component :is="icone" class="size-3.5" aria-hidden="true" />{{ sinal }}{{ fmt.dec(Math.abs(valor)) }}{{ unidade }}
        <span v-if="estado !== 'neutro'" class="sr-only">{{ estado === 'bom' ? '(melhora)' : '(piora)' }}</span>
    </span>
</template>
