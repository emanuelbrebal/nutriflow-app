<script setup lang="ts">
import { Button } from '@/components/ui/button';
import EvaluationHistory from '@/Layouts/Components/Evaluations/EvaluationHistory.vue';
import ProfessionalLayout from '@/Layouts/ProfessionalLayout.vue';
import type { Evaluation } from '@/lib/evaluations';
import { Head, Link } from '@inertiajs/vue3';
import { Plus } from 'lucide-vue-next';
import { route } from 'ziggy-js';

defineOptions({ layout: ProfessionalLayout });

defineProps<{ patient: { id: number; name: string }; evaluations: Evaluation[] }>();
</script>

<template>
    <Head :title="`Avaliações de ${patient.name}`" />

    <div class="mx-auto flex max-w-6xl flex-col gap-5">
        <header class="flex flex-wrap items-end justify-between gap-4">
            <div class="min-w-0">
                <p class="text-sm font-semibold text-tinta-2">Histórico de avaliações</p>
                <h1 class="mt-1 text-3xl font-bold break-words sm:text-4xl">{{ patient.name }}</h1>
            </div>
            <Button as-child>
                <Link :href="route('nutritionist.evaluations.create', { patient: patient.id })"><Plus aria-hidden="true" /> Nova avaliação</Link>
            </Button>
        </header>
        <EvaluationHistory v-if="evaluations.length" :evaluations="evaluations" />
        <p v-else class="rounded-2xl bg-superficie p-5 text-tinta-2 shadow-card">Nenhuma avaliação ainda. A primeira vira a base de comparação.</p>
    </div>
</template>
