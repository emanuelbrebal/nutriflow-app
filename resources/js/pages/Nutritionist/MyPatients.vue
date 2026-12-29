<script setup lang="ts">
import ProfessionalLayout from '@/Layouts/ProfessionalLayout.vue';
import { Head } from '@inertiajs/vue3';

import { Input } from '@/components/ui/input';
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
    <Head title="Nutriflow - Meus Pacientes">
        <link rel="preconnect" href="https://rsms.me/" />
        <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
    </Head>

    <section class="mb-4 flex min-h-full w-full flex-col gap-6 p-4 md:p-0 lg:flex-row">
        <article id="my-patients" class="w-[90%] justify-center rounded-xl border border-gray-100 bg-white p-6 shadow-sm md:p-8">
            <div class="mb-6">
                <h2 class="mb-2 text-xl font-bold text-gray-900">Bem-vindo ao painel de seus pacientes!</h2>
                <div class="flex items-center gap-2 text-sm text-gray-600">
                    <span class="font-medium">Seus pacientes vinculados</span>
                    <TooltipProvider>
                        <Tooltip>
                            <TooltipTrigger>
                                <Info class="h-4 w-4 cursor-help text-gray-400 hover:text-gray-600" />
                            </TooltipTrigger>
                            <TooltipContent>
                                <p class="max-w-xs text-center text-xs">
                                    Gerencie seus pacientes nesta aba.
                                    <br />
                                    Acompanhe protocolos, avaliações e status.
                                </p>
                            </TooltipContent>
                        </Tooltip>
                    </TooltipProvider>
                </div>
            </div>

            <div class="mb-6 flex flex-col gap-4">
                <div class="relative w-full">
                    <InviteNewPatients />
                </div>

                <div class="relative w-full">
                    <Input
                        id="patient-search"
                        type="text"
                        placeholder="Buscar paciente por nome, código ou email..."
                        class="border-gray-200 bg-gray-50 pl-10 transition-colors focus:bg-white"
                    />
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                        <Search class="h-4 w-4 text-gray-400" />
                    </span>
                </div>
            </div>

            <PatientsListTable :patients="patients" />
        </article>

        <!-- <aside id="planner" class="w-full lg:w-2/5 p-6 md:p-8 shadow-sm bg-white rounded-xl border border-gray-100 h-fit">
      <Planner/>
    </aside> -->
    </section>
</template>
