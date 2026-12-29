<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { route } from 'ziggy-js';
import { estaAtivo, type NavLink } from './nav';

const props = defineProps<{ itens: NavLink[] }>();
const page = usePage();
// depende de page.url para recalcular a cada troca de tela
const abas = computed(() => props.itens.map((i) => ({ ...i, ativo: Boolean(page.url) && estaAtivo(i) })));
</script>

<template>
    <nav
        aria-label="Navegação principal"
        class="fixed inset-x-0 bottom-0 z-40 border-t border-linha bg-superficie pb-[env(safe-area-inset-bottom)] lg:hidden"
    >
        <ul class="mx-auto flex max-w-xl">
            <li v-for="a in abas" :key="a.to" class="min-w-0 flex-1">
                <Link
                    :href="route(a.to)"
                    :aria-current="a.ativo ? 'page' : undefined"
                    class="flex min-h-16 flex-col items-center justify-center gap-1 px-1 text-[min(0.75rem,4.2vw)] font-semibold"
                    :class="a.ativo ? 'text-floresta' : 'text-tinta-2'"
                >
                    <span class="flex h-7 w-full max-w-14 items-center justify-center rounded-full" :class="a.ativo ? 'bg-menta-claro' : ''">
                        <component :is="a.icon" class="size-5" aria-hidden="true" />
                    </span>
                    <span class="max-w-full truncate">{{ a.curto ?? a.label }}</span>
                </Link>
            </li>
        </ul>
    </nav>
</template>
