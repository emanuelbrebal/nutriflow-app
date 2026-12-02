<script setup lang="ts">
import NavItem from '@/Layouts/Components/Shell/NavItem.vue';
import UserGreeting from '@/Layouts/Components/Shell/UserGreeting.vue';
import { ChartNoAxesColumn, LayoutDashboard, TrendingUp, UtensilsCrossed } from 'lucide-vue-next';
import AppLayout from './AppLayout.vue';
</script>

<template>
  <AppLayout>
    <template #user-greeting>
      <UserGreeting />
    </template>

    <template #navigation-links>
      <NavItem to="user.my-dashboard" label="Meu painel" :icon="LayoutDashboard" />
      <NavItem to="user.my-meals" label="Minhas refeições" :icon="UtensilsCrossed" />
      <NavItem to="user.progresses" label="Progressos" :icon="TrendingUp" />
      <NavItem to="user.analysis" label="Análises" :icon="ChartNoAxesColumn" />
    </template>
    <slot />
  </AppLayout>
</template>
