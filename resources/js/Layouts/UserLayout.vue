<script setup lang="ts">
import NavItem from '@/Layouts/Components/Shell/NavItem.vue';
import UserGreeting from '@/Layouts/Components/Shell/UserGreeting.vue';
import { LayoutDashboard, UtensilsCrossed } from 'lucide-vue-next';
import AppLayout from './AppLayout.vue';
</script>

<template>
    <AppLayout>
        <template #user-greeting>
            <UserGreeting />
        </template>

        <template #navigation-links>
            <NavItem to="user.my-dashboard" label="Meu painel" :icon="LayoutDashboard" />
            <NavItem to="user.my-diet" label="Minha dieta" :icon="UtensilsCrossed" />
        </template>
        <slot />
    </AppLayout>
</template>
