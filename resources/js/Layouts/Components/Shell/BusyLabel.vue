<script setup lang="ts">
import { LoaderCircle } from 'lucide-vue-next';

// mantém o rótulo do botão e só acrescenta o indicador enquanto a requisição roda
defineProps<{ busy: boolean; label: string }>();
</script>

<template>
    <LoaderCircle v-if="busy" class="size-4 animate-spin motion-reduce:animate-none" aria-hidden="true" />
    <span>{{ label }}</span>
    <span v-if="busy" class="sr-only" role="status">Aguarde…</span>
</template>
