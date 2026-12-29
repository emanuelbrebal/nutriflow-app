<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import Textarea from '@/components/ui/textarea/Textarea.vue';

import Metrics from '@/Layouts/Components/Nutritionist/NewEvaluation/Metrics.vue';
import ProfessionalLayout from '@/Layouts/ProfessionalLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Save } from 'lucide-vue-next';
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
    <Head title="Avaliações" />

    <form class="mx-auto flex max-w-6xl flex-col gap-6" @submit.prevent="submit">
        <header class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-sm font-semibold text-tinta-2">Avaliação física · {{ patient.name }}</p>
                <h1 class="mt-1 text-3xl font-bold sm:text-4xl">Nova avaliação</h1>
            </div>
            <Button as-child variant="outline">
                <Link :href="route('nutritionist.evaluations.index', { patient: patient.id })">Ver histórico</Link>
            </Button>
        </header>

        <p v-if="!patient.profile_complete" class="rounded-xl border border-gordura/60 bg-gordura/15 p-3 text-sm text-tinta">
            O paciente ainda não informou sexo biológico e data de nascimento no perfil. Esses dados são necessários para calcular a avaliação.
        </p>

        <div class="grid grid-cols-1 gap-5 lg:grid-cols-3">
            <main class="space-y-5 lg:col-span-2">
                <Card>
                    <CardHeader>
                        <CardTitle>Informações básicas</CardTitle>
                    </CardHeader>
                    <CardContent class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <div class="space-y-2">
                            <Label for="evaluation_date">Data da avaliação</Label>
                            <Input id="evaluation_date" name="evaluation_date" type="date" v-model="form.evaluation_date" />
                            <p v-if="form.errors.evaluation_date" class="text-xs text-destructive">{{ form.errors.evaluation_date }}</p>
                        </div>
                        <div class="space-y-2">
                            <Label for="weight_kg">Peso (kg)</Label>
                            <Input id="weight_kg" name="weight_kg" type="number" step="0.1" v-model="form.weight_kg" />
                            <p v-if="form.errors.weight_kg" class="text-xs text-destructive">{{ form.errors.weight_kg }}</p>
                        </div>
                        <div class="space-y-2">
                            <Label for="height_cm">Altura (cm)</Label>
                            <Input id="height_cm" name="height_cm" type="number" step="0.1" v-model="form.height_cm" />
                            <p v-if="form.errors.height_cm" class="text-xs text-destructive">{{ form.errors.height_cm }}</p>
                        </div>
                    </CardContent>
                </Card>
                <Metrics :form="form" :sites="skinfoldSites" />
            </main>

            <aside class="flex flex-col gap-5">
                <section aria-labelledby="res-titulo" class="on-dark rounded-2xl bg-floresta p-5 text-white lg:sticky lg:top-6">
                    <h2 id="res-titulo" class="text-lg font-semibold">Resultados</h2>
                    <p class="text-sm text-neblina">IMC, % de gordura, massas e TMB são calculados ao salvar e aparecem no histórico.</p>
                    <Button type="submit" variant="accent" class="mt-5 w-full" :disabled="form.processing">
                        <Save aria-hidden="true" /> Salvar avaliação
                    </Button>
                </section>
                <Card>
                    <CardHeader>
                        <CardTitle>Observações</CardTitle>
                    </CardHeader>
                    <CardContent>
                        <Label for="obs" class="sr-only">Observações da consulta</Label>
                        <Textarea
                            id="obs"
                            name="observations"
                            class="min-h-28"
                            v-model="form.observations"
                            placeholder="Digite as observações da consulta…"
                        />
                        <p v-if="form.errors.observations" class="mt-1 text-xs text-destructive">{{ form.errors.observations }}</p>
                    </CardContent>
                </Card>
            </aside>
        </div>
    </form>
</template>
