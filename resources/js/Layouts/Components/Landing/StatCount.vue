<script setup lang="ts">
import NumberFlow from '@number-flow/vue';
import { useInView } from 'motion-v';
import { ref, watch } from 'vue';

const props = defineProps<{ valor: number; sufixo?: string; label: string }>();
const el = ref<HTMLElement | null>(null);
const visivel = useInView(el);
const mostrado = ref(0);
watch(visivel, (v) => v && (mostrado.value = props.valor), { immediate: true });
</script>

<template>
  <div ref="el">
    <dt class="sr-only">{{ label }}</dt>
    <dd>
      <span class="num block border-b-2 border-menta pb-1 text-3xl font-bold sm:text-4xl">
        <NumberFlow :value="mostrado" locales="pt-BR" aria-hidden="true" /><span aria-hidden="true">{{ sufixo }}</span>
        <span class="sr-only">{{ valor }}{{ sufixo }}</span>
      </span>
      <span class="mt-2 block text-xs leading-snug text-neblina sm:text-sm">{{ label }}</span>
    </dd>
  </div>
</template>
