<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import AppLayout from './AppLayout.vue';

const page = usePage();
const user = computed(() => page.props.auth.user);
</script>

<template>
    <AppLayout>
        <template #user-greeting>
            <div class="flex flex-col gap-2" v-if="user">
                <span> Olá, {{ user.name }} </span>
                <span class="text-gray-400">
                    {{ user.account_type_label }}
                    •
                    {{ user.plan_label }}
                </span>
            </div>
        </template>

        <template #navigation-links>
            <Link :href="route('nutritionist.my-patients')" class="block hover:text-gray-200">Meus Pacientes</Link>
            <a href="#" class="block hover:text-gray-200">Gerenciar Cardápios</a>
        </template>

        <slot />
    </AppLayout>
</template>
