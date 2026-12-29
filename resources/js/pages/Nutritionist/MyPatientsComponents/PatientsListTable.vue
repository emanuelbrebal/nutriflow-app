<script setup lang="ts">
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { iniciais } from '@/lib/format';
import { Link } from '@inertiajs/vue3';
import { Activity, TrendingUp, UtensilsCrossed } from 'lucide-vue-next';
import { route } from 'ziggy-js';

defineProps<{ patients: any[] }>();
</script>

<template>
    <ul class="divide-y divide-linha rounded-2xl bg-superficie px-4 shadow-card sm:px-5">
        <li v-for="patient in patients" :key="patient.id" class="flex flex-wrap items-center gap-x-4 gap-y-3 py-4">
            <div class="flex min-w-0 flex-[1_1_16rem] items-center gap-3">
                <Avatar class="size-11 shrink-0">
                    <AvatarImage :src="patient.user?.profile_picture_path ? `/storage/${patient.user.profile_picture_path}` : ''" alt="" />
                    <AvatarFallback class="bg-menta-claro text-sm font-bold text-floresta">{{ iniciais(patient.user?.name) }}</AvatarFallback>
                </Avatar>
                <div class="min-w-0">
                    <h2 class="flex flex-wrap items-center gap-x-2 font-sans font-semibold break-words">
                        {{ patient.user?.name }}
                        <Badge v-if="patient.user?.account_status !== 2" class="border-transparent bg-destructive/10 text-destructive">Inativo</Badge>
                    </h2>
                    <p class="text-sm break-all text-tinta-2">{{ patient.user?.email }}</p>
                </div>
            </div>
            <div class="grid w-full grid-cols-[repeat(auto-fit,minmax(5.75rem,1fr))] gap-2 md:flex md:w-auto">
                <Button as-child size="sm" class="px-2.5" variant="secondary">
                    <Link :href="route('nutritionist.evaluations.create', { patient: patient.id })"
                        ><Activity aria-hidden="true" /> Avaliar<span class="sr-only"> {{ patient.user?.name }}</span></Link
                    >
                </Button>
                <Button as-child size="sm" class="px-2.5" variant="outline">
                    <Link :href="route('nutritionist.evaluations.index', { patient: patient.id })"
                        ><TrendingUp aria-hidden="true" /> Evolução<span class="sr-only"> de {{ patient.user?.name }}</span></Link
                    >
                </Button>
                <Button as-child size="sm" class="px-2.5" variant="outline">
                    <Link :href="route('nutritionist.redirect.diet_builder', { patient: patient.id })"
                        ><UtensilsCrossed aria-hidden="true" /> Dieta<span class="sr-only"> para {{ patient.user?.name }}</span></Link
                    >
                </Button>
            </div>
        </li>
    </ul>
</template>
