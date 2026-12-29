<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { Component } from 'vue';
import { computed } from 'vue';
import { route } from 'ziggy-js';

const props = defineProps<{
    to: string;
    label: string;
    icon: Component;
}>();

const active = computed(() => {
    try {
        return route().current(props.to) ?? false;
    } catch {
        return false;
    }
});
</script>

<template>
    <Link
        :href="route(to)"
        :aria-current="active ? 'page' : undefined"
        class="group flex press items-center gap-3 rounded-lg px-4 py-2.5 text-sm font-semibold transition-colors pointer-coarse:min-h-11"
        :class="active ? 'bg-menta-claro text-floresta' : 'text-tinta-2 hover:bg-fundo hover:text-tinta'"
    >
        <component
            :is="icon"
            class="size-[18px] shrink-0"
            :class="active ? 'text-menta-texto' : 'text-tinta-2 group-hover:text-tinta'"
            aria-hidden="true"
        />
        {{ label }}
    </Link>
</template>
