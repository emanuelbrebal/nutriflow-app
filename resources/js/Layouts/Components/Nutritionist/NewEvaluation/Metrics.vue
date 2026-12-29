<script setup lang="ts">
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

defineProps<{
    form: any;
    sites: { key: string; label: string }[];
}>();

const circumferences = [
    { key: 'circ_neck_cm', label: 'Pescoço' },
    { key: 'circ_chest_cm', label: 'Tórax' },
    { key: 'circ_waist_cm', label: 'Cintura' },
    { key: 'circ_abdomen_cm', label: 'Abdômen' },
    { key: 'circ_hip_cm', label: 'Quadril' },
    { key: 'circ_arm_cm', label: 'Braço' },
    { key: 'circ_thigh_cm', label: 'Coxa' },
    { key: 'circ_calf_cm', label: 'Panturrilha' },
];
</script>

<template>
    <Card>
        <CardHeader>
            <CardTitle>Circunferências (cm)</CardTitle>
        </CardHeader>
        <CardContent class="grid grid-cols-2 gap-4 md:grid-cols-4">
            <div v-for="field in circumferences" :key="field.key" class="space-y-2">
                <Label :for="field.key">{{ field.label }}</Label>
                <Input :id="field.key" :name="field.key" type="number" step="0.1" v-model="form[field.key]" />
                <p v-if="form.errors[field.key]" class="text-xs text-destructive">{{ form.errors[field.key] }}</p>
            </div>
        </CardContent>
    </Card>

    <Card>
        <CardHeader>
            <CardTitle>Dobras cutâneas (mm)</CardTitle>
        </CardHeader>
        <CardContent class="space-y-4">
            <div class="space-y-2">
                <Label>Protocolo de cálculo</Label>
                <p class="text-sm text-tinta">Pollock 3 dobras</p>
                <p v-if="form.errors.calculus_protocol" class="text-xs text-destructive">{{ form.errors.calculus_protocol }}</p>
            </div>
            <p v-if="!sites.length" class="text-sm text-tinta">
                O paciente ainda não informou o sexo biológico no perfil; as dobras do protocolo dependem dessa informação.
            </p>
            <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
                <div v-for="site in sites" :key="site.key" class="space-y-2">
                    <Label :for="site.key">{{ site.label }}</Label>
                    <Input :id="site.key" :name="site.key" type="number" step="0.1" v-model="form[site.key]" />
                    <p v-if="form.errors[site.key]" class="text-xs text-destructive">{{ form.errors[site.key] }}</p>
                </div>
            </div>
        </CardContent>
    </Card>
</template>
