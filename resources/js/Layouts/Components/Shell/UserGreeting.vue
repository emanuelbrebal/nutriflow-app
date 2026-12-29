<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const user = computed(() => page.props.auth.user as any);
const firstName = computed(() => (user.value?.name ?? '').split(' ')[0]);
</script>

<template>
    <div v-if="user" class="flex flex-col">
        <span class="truncate text-sm font-semibold text-tinta">Olá, {{ firstName }}</span>
        <span class="truncate text-xs text-tinta-2">{{ user.account_type_label }} · {{ user.plan_label }}</span>
    </div>
</template>
