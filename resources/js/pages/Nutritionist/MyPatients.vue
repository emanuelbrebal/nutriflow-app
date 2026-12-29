<script setup lang="ts">
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import InviteNewPatients from '@/Layouts/Components/modals/InviteNewPatients.vue';
import LinkPatientsCard from '@/Layouts/Components/MyProfile/LinkedNutritionist/LinkPatientsCard.vue';
import ProfessionalLayout from '@/Layouts/ProfessionalLayout.vue';
import { Head, usePage } from '@inertiajs/vue3';
import { Search } from 'lucide-vue-next';
import { computed, ref } from 'vue';
import PatientsListTable from './MyPatientsComponents/PatientsListTable.vue';

defineOptions({ layout: ProfessionalLayout });

const props = defineProps<{ patients: any[] }>();

const page = usePage();
const busca = ref('');
const simples = (t: unknown) =>
    String(t ?? '')
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .toLowerCase();
const encontrados = computed(() => {
    const termo = simples(busca.value.trim());
    return props.patients.filter((p) => [p.user?.name, p.user?.email, p.user?.user_code].some((campo) => simples(campo).includes(termo)));
});
</script>

<template>
    <Head title="Meus pacientes" />

    <div class="mx-auto flex max-w-6xl flex-col gap-5">
        <header class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p v-if="patients.length" class="text-sm font-semibold text-tinta-2">
                    {{ patients.length === 1 ? '1 paciente vinculado' : `${patients.length} pacientes vinculados` }}
                </p>
                <h1 class="mt-1 text-3xl font-bold sm:text-4xl">Meus pacientes</h1>
            </div>
            <InviteNewPatients />
        </header>

        <LinkPatientsCard v-if="!patients.length" :user-code="page.props.auth.user.user_code" />
        <template v-else>
            <div class="relative">
                <Label for="patient-search" class="sr-only">Buscar paciente por nome, código ou e-mail</Label>
                <Input id="patient-search" v-model="busca" type="search" placeholder="Nome, código ou e-mail" class="h-12 rounded-lg pl-11" />
                <Search class="pointer-events-none absolute top-1/2 left-4 size-4 -translate-y-1/2 text-tinta-2" aria-hidden="true" />
            </div>
            <PatientsListTable v-if="encontrados.length" :patients="encontrados" />
            <p v-else role="status" class="rounded-2xl bg-superficie p-5 text-tinta-2 shadow-card">Ninguém encontrado com “{{ busca }}”.</p>
        </template>
    </div>
</template>
