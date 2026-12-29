<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import ProfessionalLayout from '@/Layouts/ProfessionalLayout.vue';
import { Link } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

defineOptions({
    layout: ProfessionalLayout,
});

interface EvaluationRow {
    id: number;
    evaluation_date: string | null;
    weight_kg: number | null;
    imc: number | null;
    body_fat_percentage: number | null;
    lean_mass: number | null;
    basal_metabolic_rate: number | null;
    observations: string | null;
}

defineProps<{
    patient: { id: number; name: string };
    evaluations: EvaluationRow[];
}>();

const fmt = (value: number | null, digits = 1) => (value === null || value === undefined ? '-' : Number(value).toFixed(digits));
const fmtDate = (iso: string | null) => (iso ? iso.split('-').reverse().join('/') : '-');
</script>

<template>
    <div class="h-full p-4 md:p-6">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-2">
            <div>
                <h1 class="text-3xl font-bold">Histórico de Avaliações</h1>
                <p class="text-gray-600">Paciente: {{ patient.name }}</p>
            </div>
            <Button as-child>
                <Link :href="route('nutritionist.evaluations.create', { patient: patient.id })">Nova avaliação</Link>
            </Button>
        </div>

        <Card>
            <CardHeader>
                <CardTitle>Avaliações registradas</CardTitle>
            </CardHeader>
            <CardContent>
                <p v-if="!evaluations.length" class="text-gray-500">Nenhuma avaliação registrada ainda.</p>
                <Table v-else>
                    <TableHeader>
                        <TableRow>
                            <TableHead>Data</TableHead>
                            <TableHead>Peso (kg)</TableHead>
                            <TableHead>IMC</TableHead>
                            <TableHead>% Gordura</TableHead>
                            <TableHead>Massa magra (kg)</TableHead>
                            <TableHead>TMB (kcal)</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        <TableRow v-for="evaluation in evaluations" :key="evaluation.id">
                            <TableCell>{{ fmtDate(evaluation.evaluation_date) }}</TableCell>
                            <TableCell>{{ fmt(evaluation.weight_kg) }}</TableCell>
                            <TableCell>{{ fmt(evaluation.imc) }}</TableCell>
                            <TableCell>{{ fmt(evaluation.body_fat_percentage) }}%</TableCell>
                            <TableCell>{{ fmt(evaluation.lean_mass) }}</TableCell>
                            <TableCell>{{ fmt(evaluation.basal_metabolic_rate, 0) }}</TableCell>
                        </TableRow>
                    </TableBody>
                </Table>
            </CardContent>
        </Card>
    </div>
</template>
