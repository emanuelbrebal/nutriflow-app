<script setup lang="ts">
import EvaluationHistory from '@/Layouts/Components/Evaluations/EvaluationHistory.vue';
import UserLayout from '@/Layouts/UserLayout.vue';
import type { Evaluation } from '@/lib/evaluations';
import { Head } from '@inertiajs/vue3';

defineOptions({ layout: UserLayout });

defineProps<{ evaluations: Evaluation[] }>();
</script>

<template>
    <Head title="Minha evolução" />

    <div class="mx-auto flex max-w-6xl flex-col gap-5">
        <h1 class="text-3xl font-bold sm:text-4xl">Minha evolução</h1>
        <EvaluationHistory v-if="evaluations.length" :evaluations="evaluations" />
        <p v-else class="rounded-2xl bg-superficie p-5 text-tinta-2 shadow-card">Suas avaliações aparecem aqui depois da primeira consulta.</p>
    </div>
</template>
