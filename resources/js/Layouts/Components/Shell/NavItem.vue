<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { route } from 'ziggy-js';
import { estaAtivo, type NavLink } from './nav';

const props = defineProps<{ item: NavLink }>();
const page = usePage();
const active = computed(() => Boolean(page.url) && estaAtivo(props.item));
</script>

<template>
    <Link
        :href="route(item.to)"
        :aria-current="active ? 'page' : undefined"
        class="group flex press items-center gap-3 rounded-lg px-4 py-2.5 text-sm font-semibold transition-colors pointer-coarse:min-h-11"
        :class="active ? 'bg-menta-claro text-floresta' : 'text-tinta-2 hover:bg-fundo hover:text-tinta'"
    >
        <component
            :is="item.icon"
            class="size-[18px] shrink-0"
            :class="active ? 'text-menta-texto' : 'text-tinta-2 group-hover:text-tinta'"
            aria-hidden="true"
        />
        {{ item.label }}
    </Link>
</template>
