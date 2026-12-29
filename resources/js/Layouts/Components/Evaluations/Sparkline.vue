<script setup lang="ts">
import { computed } from 'vue';

const props = withDefaults(defineProps<{ values: number[]; color?: string; height?: number }>(), {
    color: 'var(--nf-menta-texto)',
    height: 36,
});

const points = computed(() => {
    const v = props.values;
    const min = Math.min(...v);
    const span = Math.max(...v) - min || 1;
    return v.map((n, i) => `${(i / (v.length - 1)) * 100},${100 - ((n - min) / span) * 84 - 8}`).join(' ');
});
</script>

<template>
    <svg
        v-if="values.length > 1"
        :height="height"
        class="w-full overflow-visible"
        viewBox="0 0 100 100"
        preserveAspectRatio="none"
        aria-hidden="true"
    >
        <polyline
            :points="points"
            fill="none"
            :style="{ stroke: color }"
            stroke-width="2.5"
            stroke-linecap="round"
            stroke-linejoin="round"
            vector-effect="non-scaling-stroke"
        />
    </svg>
</template>
