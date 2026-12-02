<script setup lang="ts">
withDefaults(defineProps<{ tone?: 'dark' | 'light' }>(), { tone: 'dark' });
</script>

<template>
  <span
    class="font-display inline-flex items-center gap-2 text-2xl font-bold tracking-tight"
    :class="tone === 'dark' ? 'text-floresta' : 'text-white'"
  >
    <span class="relative inline-flex size-7 items-center justify-center rounded-full bg-menta" aria-hidden="true">
      <span class="size-2.5 rounded-full" :class="tone === 'dark' ? 'bg-floresta' : 'bg-floresta'" />
    </span>
    nutriflow
  </span>
</template>
