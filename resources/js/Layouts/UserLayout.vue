<script setup lang="ts">
import type { NavLink } from '@/Layouts/Components/Shell/nav';
import { LayoutDashboard, TrendingUp, UtensilsCrossed } from 'lucide-vue-next';
import AppLayout from './AppLayout.vue';

const itens: NavLink[] = [
    { to: 'user.my-dashboard', label: 'Meu painel', curto: 'Painel', icon: LayoutDashboard },
    { to: 'user.my-diet', label: 'Minha dieta', curto: 'Dieta', icon: UtensilsCrossed },
    { to: 'user.my-evaluations', label: 'Minha evolução', curto: 'Evolução', icon: TrendingUp },
];
</script>

<template>
    <AppLayout :itens="itens"><slot /></AppLayout>
</template>
