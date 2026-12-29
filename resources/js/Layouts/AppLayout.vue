<script setup lang="ts">
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import FlashMessages from '@/Layouts/Components/FlashMessages.vue';
import Wordmark from '@/Layouts/Components/Shell/Wordmark.vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { LogOut, Menu, UserRound, X } from 'lucide-vue-next';
import { computed, onBeforeUnmount, ref } from 'vue';
import { route } from 'ziggy-js';

const page = usePage();
const user = computed(() => page.props.auth.user as any);
const initials = computed(() => (user.value?.name ?? 'NF').substring(0, 2).toUpperCase());

const open = ref(false);
const stop = router.on('navigate', () => (open.value = false));
onBeforeUnmount(() => stop());
</script>

<template>
    <div class="fixed top-6 left-1/2 z-[60] w-full max-w-md -translate-x-1/2 px-4">
        <FlashMessages />
    </div>

    <a href="#conteudo" class="sr-only z-[70] rounded-full bg-floresta px-4 py-2 text-white focus:not-sr-only focus:fixed focus:top-4 focus:left-4">
        Pular para o conteúdo
    </a>

    <div class="min-h-screen bg-fundo lg:flex">
        <!-- barra superior (até 1024px) -->
        <header class="sticky top-0 z-40 flex items-center justify-between border-b border-linha bg-superficie/90 px-4 py-3 backdrop-blur lg:hidden">
            <Wordmark />
            <button
                type="button"
                class="inline-flex size-11 press items-center justify-center rounded-lg border border-linha bg-superficie"
                :aria-expanded="open"
                aria-controls="menu-lateral"
                @click="open = !open"
            >
                <component :is="open ? X : Menu" class="size-5" aria-hidden="true" />
                <span class="sr-only">{{ open ? 'Fechar menu' : 'Abrir menu' }}</span>
            </button>
        </header>

        <div v-if="open" class="fixed inset-0 z-40 bg-floresta/40 backdrop-blur-sm lg:hidden" aria-hidden="true" @click="open = false" />

        <aside
            id="menu-lateral"
            class="fixed inset-y-0 left-0 z-50 w-72 border-r border-linha bg-superficie transition-transform duration-300 lg:static lg:w-64 lg:shrink-0 lg:translate-x-0"
            :class="open ? 'translate-x-0' : '-translate-x-full'"
        >
            <div class="flex h-full flex-col overflow-y-auto overscroll-contain px-5 py-6 lg:sticky lg:top-0 lg:h-screen">
                <div class="hidden px-2 lg:block">
                    <Wordmark />
                </div>

                <div v-if="user" class="mt-8 flex items-center gap-3 rounded-2xl bg-fundo p-3">
                    <Avatar class="size-11 shrink-0">
                        <AvatarImage
                            :src="user.profile_picture_path ? `/storage/${user.profile_picture_path}` : ''"
                            :alt="user.name"
                            class="object-cover"
                        />
                        <AvatarFallback class="bg-floresta font-display text-sm font-bold text-white">{{ initials }}</AvatarFallback>
                    </Avatar>
                    <div class="min-w-0">
                        <slot name="user-greeting" />
                    </div>
                </div>

                <nav aria-label="Navegação principal" class="mt-6 flex flex-1 flex-col gap-1">
                    <p class="px-4 pb-2 text-xs font-semibold tracking-wider text-tinta-2 uppercase">Menu</p>
                    <slot name="navigation-links" />
                </nav>

                <div class="flex flex-col gap-1 border-t border-linha pt-4">
                    <Link
                        :href="route('user.my-profile')"
                        class="flex press items-center gap-3 rounded-lg px-4 py-2.5 text-sm font-semibold text-tinta-2 hover:bg-fundo hover:text-tinta pointer-coarse:min-h-11"
                    >
                        <UserRound class="size-[18px]" aria-hidden="true" />
                        Meu perfil
                    </Link>
                    <Link
                        :href="route('logout')"
                        method="post"
                        as="button"
                        type="button"
                        class="flex press items-center gap-3 rounded-lg px-4 py-2.5 text-left text-sm font-semibold text-tinta-2 hover:bg-fundo hover:text-tinta pointer-coarse:min-h-11"
                    >
                        <LogOut class="size-[18px]" aria-hidden="true" />
                        Encerrar sessão
                    </Link>
                </div>
            </div>
        </aside>

        <div class="flex min-h-screen min-w-0 flex-1 flex-col">
            <main id="conteudo" class="flex-1 px-4 py-6 sm:px-6 lg:px-10 lg:py-8">
                <slot />
            </main>
            <footer class="px-4 pb-6 text-xs text-tinta-2 sm:px-6 lg:px-10">
                © {{ new Date().getFullYear() }} NutriFlow · projeto de portfólio com dados fictícios
            </footer>
        </div>
    </div>
</template>
