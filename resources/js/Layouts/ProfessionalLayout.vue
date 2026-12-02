<script setup lang="ts">
import NavItem from '@/Layouts/Components/Shell/NavItem.vue';
import UserGreeting from '@/Layouts/Components/Shell/UserGreeting.vue';
import { ClipboardList, Salad, UsersRound } from 'lucide-vue-next';
import AppLayout from './AppLayout.vue';
</script>

<template>
  <AppLayout>
    <template #user-greeting>
      <UserGreeting />
    </template>

    <template #navigation-links>
      <NavItem to="nutritionist.my-patients" label="Meus pacientes" :icon="UsersRound" />
      <NavItem to="nutritionist.redirect.set_new_evaluation" label="Avaliações" :icon="ClipboardList" />
      <NavItem to="nutritionist.redirect.diet_builder" label="Montador de dieta" :icon="Salad" />
    </template>

    <slot />
  </AppLayout>
</template>
