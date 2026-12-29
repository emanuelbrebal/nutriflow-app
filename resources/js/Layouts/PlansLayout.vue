<script setup lang="ts">
import Wordmark from '@/Layouts/Components/Shell/Wordmark.vue';
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <div class="min-h-screen bg-fundo px-4 py-6 sm:px-6 lg:px-10">
        <header class="mx-auto mb-8 flex max-w-6xl flex-wrap items-center justify-between gap-3">
            <Link href="/" class="rounded-full"><Wordmark /></Link>
            <span class="rounded-full bg-menta-claro px-3 py-1 text-xs font-semibold text-floresta">Modo demonstração</span>
        </header>
        <div class="mx-auto max-w-6xl">
            <slot />
        </div>
    </div>
</template>
