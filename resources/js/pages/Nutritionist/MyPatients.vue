<script setup lang="ts">
import ProfessionalLayout from '@/Layouts/ProfessionalLayout.vue';
import { Head } from '@inertiajs/vue3';

import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Tooltip, TooltipContent, TooltipProvider, TooltipTrigger } from '@/components/ui/tooltip';
import { Info, Search } from 'lucide-vue-next';

// import Planner from '@/Layouts/Components/Nutritionist/MyPatients/Planner.vue';
import InviteNewPatients from '@/Layouts/Components/modals/InviteNewPatients.vue';
import PatientsListTable from './MyPatientsComponents/PatientsListTable.vue';

defineOptions({
    layout: ProfessionalLayout,
});

defineProps<{
    patients: any[];
}>();
</script>

<template>
    <Head title="Meus pacientes" />

    <div class="mx-auto flex max-w-6xl flex-col gap-6">
        <header class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="flex items-center gap-1.5 text-sm font-semibold text-tinta-2">
                    Pacientes vinculados
                    <TooltipProvider>
                        <Tooltip>
                            <TooltipTrigger class="alvo justify-center rounded-full">
                                <Info class="size-4" aria-hidden="true" /><span class="sr-only">Sobre esta tela</span>
                            </TooltipTrigger>
                            <TooltipContent>
                                <p class="max-w-xs text-center text-xs">Acompanhe protocolos, avaliações e status dos seus pacientes.</p>
                            </TooltipContent>
                        </Tooltip>
                    </TooltipProvider>
                </p>
                <h1 class="mt-1 text-3xl font-bold sm:text-4xl">Meus pacientes</h1>
            </div>
            <InviteNewPatients />
        </header>

        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3">
            <div class="on-dark rounded-2xl bg-floresta p-5 text-white">
                <p class="text-sm text-neblina">Pacientes ativos</p>
                <p class="mt-1 num text-4xl font-bold">{{ patients.filter((p) => p.user?.account_status === 2).length }}</p>
            </div>
            <div class="rounded-2xl bg-superficie p-5 shadow-card">
                <p class="text-sm text-tinta-2">Total vinculado</p>
                <p class="mt-1 num text-4xl font-bold">{{ patients.length }}</p>
            </div>
            <div class="col-span-2 flex items-center rounded-2xl bg-menta-claro p-5 sm:col-span-1">
                <p class="text-sm text-floresta">Os pacientes que se vincularem pelo seu código aparecem nesta lista.</p>
            </div>
        </div>

        <div class="relative">
            <Label for="patient-search" class="sr-only">Buscar paciente</Label>
            <Input id="patient-search" type="text" placeholder="Buscar paciente por nome, código ou e-mail…" class="h-12 rounded-lg pl-11" />
            <Search class="pointer-events-none absolute top-1/2 left-4 size-4 -translate-y-1/2 text-tinta-2" aria-hidden="true" />
        </div>

        <PatientsListTable :patients="patients" />
    </div>
</template>
