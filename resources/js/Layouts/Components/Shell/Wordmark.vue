<script setup lang="ts">
import LogoMark from './LogoMark.vue';

withDefaults(defineProps<{ tone?: 'dark' | 'light' }>(), { tone: 'dark' });
</script>

<template>
    <span class="inline-flex items-center gap-2">
        <LogoMark :size="30" />
        <span
            class="font-display text-[1.45rem] leading-none font-bold tracking-[-0.035em]"
            :class="tone === 'dark' ? 'text-floresta' : 'text-white'"
            translate="no"
            >nutriflow</span
        >
    </span>
</template>
