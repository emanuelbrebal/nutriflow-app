<script setup lang="ts">
import { resumo, type Evaluation } from '@/lib/evaluations';
import { fmt } from '@/lib/format';
import { useElementSize } from '@vueuse/core';
import { computed, ref } from 'vue';

const props = defineProps<{ evaluations: Evaluation[] }>();

const medidas = computed(() => resumo(props.evaluations).filter((m) => m.pontos.length > 1));
const campo = ref<string>('body_fat_percentage');
const atual = computed(() => medidas.value.find((m) => m.campo === campo.value) ?? medidas.value[0]);

const caixa = ref<HTMLElement | null>(null);
const { width } = useElementSize(caixa);
const ALTURA = 200;
const M = { topo: 34, base: 30, lado: 30 };

const pontos = computed(() => {
    const serie = atual.value?.pontos ?? [];
    const w = Math.max(width.value, 240);
    const t = serie.map((p) => Date.parse(p.data));
    const v = serie.map((p) => p.valor);
    const [t0, dt] = [Math.min(...t), Math.max(...t) - Math.min(...t) || 1];
    const [v0, dv] = [Math.min(...v), Math.max(...v) - Math.min(...v) || 1];
    const minimo = w < 520 ? 62 : 74;
    let anterior = -Infinity;
    return serie.map((p, i) => {
        const x = M.lado + ((t[i] - t0) / dt) * (w - M.lado * 2);
        const y = ALTURA - M.base - ((p.valor - v0) / dv) * (ALTURA - M.topo - M.base);
        const ultimo = i === serie.length - 1;
        const fim = M.lado + (w - M.lado * 2);
        const rotulo = ultimo || (x - anterior >= minimo && fim - x >= minimo);
        if (rotulo) anterior = x;
        return { ...p, x, y, rotulo };
    });
});
const linha = computed(() => pontos.value.map((p) => `${p.x},${p.y}`).join(' '));
</script>

<template>
    <section v-if="atual" aria-labelledby="evolucao-titulo" class="flex flex-col gap-4 rounded-2xl bg-superficie p-5 shadow-card">
        <header class="flex flex-wrap items-center justify-between gap-3">
            <h2 id="evolucao-titulo" class="text-lg font-semibold">Evolução</h2>
            <div class="flex max-w-full flex-wrap gap-1 rounded-2xl bg-muted p-1" role="group" aria-label="Medida do gráfico">
                <button
                    v-for="m in medidas"
                    :key="m.campo"
                    type="button"
                    :aria-pressed="m.campo === atual.campo"
                    class="min-h-9 rounded-xl px-3 text-sm font-semibold pointer-coarse:min-h-11"
                    :class="m.campo === atual.campo ? 'bg-floresta text-white' : 'text-tinta-2 hover:text-tinta'"
                    @click="campo = m.campo"
                >
                    {{ m.label }}
                </button>
            </div>
        </header>
        <div ref="caixa" class="w-full">
            <svg
                :height="ALTURA"
                class="w-full overflow-visible"
                role="img"
                :aria-label="`${atual.label}: ${atual.pontos.map((p) => `${fmt.diaMes(p.data)}, ${fmt.dec(p.valor)} ${atual.unidade}`).join('; ')}`"
            >
                <line :x1="0" :x2="width" :y1="ALTURA - M.base + 6" :y2="ALTURA - M.base + 6" class="stroke-linha" />
                <polyline :points="linha" fill="none" class="stroke-menta-texto" stroke-width="3" stroke-linejoin="round" stroke-linecap="round" />
                <g v-for="p in pontos" :key="p.data + p.valor">
                    <circle :cx="p.x" :cy="p.y" r="5" class="fill-superficie stroke-menta-texto" stroke-width="3" />
                    <template v-if="p.rotulo">
                        <text :x="p.x" :y="p.y - 14" text-anchor="middle" class="fill-tinta num text-sm font-bold">{{ fmt.dec(p.valor) }}</text>
                        <text :x="p.x" :y="ALTURA - 6" text-anchor="middle" class="fill-tinta-2 text-xs">{{ fmt.diaMes(p.data) }}</text>
                    </template>
                </g>
            </svg>
        </div>
    </section>
</template>
