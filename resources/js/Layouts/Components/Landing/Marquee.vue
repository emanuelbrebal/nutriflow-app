<script setup lang="ts">
defineProps<{ itens: string[] }>();
</script>

<template>
  <div class="relative overflow-hidden border-y border-floresta-2 bg-floresta py-4" aria-label="Recursos do NutriFlow">
    <ul class="sr-only">
      <li v-for="t in itens" :key="t">{{ t }}</li>
    </ul>
    <div class="nf-marquee flex w-max gap-3" aria-hidden="true">
      <span
        v-for="(t, i) in [...itens, ...itens]"
        :key="i"
        class="rounded-full border border-floresta-2 px-4 py-1.5 text-sm font-semibold whitespace-nowrap"
        :class="i % 3 === 0 ? 'bg-menta text-floresta' : 'text-neblina'"
      >
        {{ t }}
      </span>
    </div>
  </div>
</template>

<style scoped>
.nf-marquee {
  animation: nf-marquee 40s linear infinite;
}
.nf-marquee:hover {
  animation-play-state: paused;
}
@keyframes nf-marquee {
  to {
    transform: translateX(-50%);
  }
}
@media (prefers-reduced-motion: reduce) {
  .nf-marquee {
    animation: none;
    flex-wrap: wrap;
    width: auto;
    justify-content: center;
  }
}
</style>
