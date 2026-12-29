<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import Textarea from '@/components/ui/textarea/Textarea.vue';

import Metrics from '@/Layouts/Components/Nutritionist/NewEvaluation/Metrics.vue';
import ProfessionalLayout from '@/Layouts/ProfessionalLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

defineOptions({
    layout: ProfessionalLayout,
});

const props = defineProps<{
    patient: { id: number; name: string; weight: number | null; height: number | null; profile_complete: boolean };
    skinfoldSites: { key: string; label: string }[];
    today: string;
}>();

const form = useForm<Record<string, any>>({
    evaluation_date: props.today,
    weight_kg: props.patient.weight ?? '',
    height_cm: props.patient.height ?? '',
    calculus_protocol: 1,
    observations: '',
    circ_neck_cm: '',
    circ_chest_cm: '',
    circ_waist_cm: '',
    circ_abdomen_cm: '',
    circ_hip_cm: '',
    circ_arm_cm: '',
    circ_thigh_cm: '',
    circ_calf_cm: '',
    fold_triceps_mm: '',
    fold_biceps_mm: '',
    fold_subscapular_mm: '',
    fold_chest_mm: '',
    fold_midaxillary_mm: '',
    fold_suprailiac_mm: '',
    fold_abdominal_mm: '',
    fold_thigh_mm: '',
    fold_calf_mm: '',
});

const submit = () => {
    form.post(route('nutritionist.evaluations.store', { patient: props.patient.id }), { preserveScroll: true });
};
</script>

<template>
    <form class="h-full p-4 md:p-6" @submit.prevent="submit">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-2">
            <div>
                <h1 class="text-3xl font-bold">Registrar Nova Avaliação</h1>
                <p class="text-gray-600">Paciente: {{ patient.name }}</p>
            </div>
            <div class="flex gap-2">
                <Button as-child variant="outline" type="button">
                    <Link :href="route('nutritionist.evaluations.index', { patient: patient.id })">Ver histórico</Link>
                </Button>
                <Button type="submit" :disabled="form.processing">Salvar Avaliação</Button>
            </div>
        </div>

        <p v-if="!patient.profile_complete" class="mb-4 rounded-md border border-amber-200 bg-amber-50 p-3 text-sm text-amber-900">
            O paciente ainda não informou sexo biológico e data de nascimento no perfil. Esses dados são necessários para calcular a avaliação.
        </p>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <main class="space-y-4 lg:col-span-2">
                <Card>
                    <CardHeader>
                        <CardTitle>Informações Básicas</CardTitle>
                    </CardHeader>
                    <CardContent class="grid grid-cols-1 gap-4 md:grid-cols-3">
                        <div class="space-y-2">
                            <Label for="evaluation_date">Data da Avaliação</Label>
                            <Input id="evaluation_date" name="evaluation_date" type="date" v-model="form.evaluation_date" />
                            <p v-if="form.errors.evaluation_date" class="text-xs text-red-500">{{ form.errors.evaluation_date }}</p>
                        </div>
                        <div class="space-y-2">
                            <Label for="weight_kg">Peso (kg)</Label>
                            <Input id="weight_kg" name="weight_kg" type="number" step="0.1" v-model="form.weight_kg" />
                            <p v-if="form.errors.weight_kg" class="text-xs text-red-500">{{ form.errors.weight_kg }}</p>
                        </div>
                        <div class="space-y-2">
                            <Label for="height_cm">Altura (cm)</Label>
                            <Input id="height_cm" name="height_cm" type="number" step="0.1" v-model="form.height_cm" />
                            <p v-if="form.errors.height_cm" class="text-xs text-red-500">{{ form.errors.height_cm }}</p>
                        </div>
                    </CardContent>
                </Card>
                <Metrics :form="form" :sites="skinfoldSites" />
            </main>

            <aside class="grid gap-4 lg:col-span-1">
                <Card>
                    <CardHeader>
                        <CardTitle>Observações</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <Textarea v-model="form.observations" name="observations" placeholder="Digite as observações da consulta..." />
                        <p v-if="form.errors.observations" class="mt-1 text-xs text-red-500">{{ form.errors.observations }}</p>
                    </CardContent>
                </Card>
                <p class="text-sm text-gray-500">Os resultados (IMC, % de gordura, massas e TMB) são calculados ao salvar e aparecem no histórico.</p>
            </aside>
        </div>
    </form>
</template>
