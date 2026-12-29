<script setup lang="ts">
import type { NavLink } from '@/Layouts/Components/Shell/nav';
import { UsersRound } from 'lucide-vue-next';
import AppLayout from './AppLayout.vue';

const itens: NavLink[] = [
    {
        to: 'nutritionist.my-patients',
        label: 'Meus pacientes',
        curto: 'Pacientes',
        icon: UsersRound,
        inclui: ['nutritionist.evaluations.*', 'nutritionist.redirect.diet_builder'],
    },
];
</script>

<template>
    <AppLayout :itens="itens"><slot /></AppLayout>
</template>
