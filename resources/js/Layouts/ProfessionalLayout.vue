<script setup lang="ts">
import NavItem from '@/Layouts/Components/Shell/NavItem.vue';
import UserGreeting from '@/Layouts/Components/Shell/UserGreeting.vue';
import { UsersRound } from 'lucide-vue-next';
import AppLayout from './AppLayout.vue';
</script>

<template>
    <AppLayout>
        <template #user-greeting>
            <UserGreeting />
        </template>

        <template #navigation-links>
            <NavItem to="nutritionist.my-patients" label="Meus pacientes" :icon="UsersRound" />
        </template>

        <slot />
    </AppLayout>
</template>
