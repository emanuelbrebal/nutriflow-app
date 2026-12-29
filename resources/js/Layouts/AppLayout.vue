<script setup lang="ts">
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import FlashMessages from '@/Layouts/Components/FlashMessages.vue';
import type { NavLink } from '@/Layouts/Components/Shell/nav';
import NavItem from '@/Layouts/Components/Shell/NavItem.vue';
import TabBar from '@/Layouts/Components/Shell/TabBar.vue';
import UserGreeting from '@/Layouts/Components/Shell/UserGreeting.vue';
import Wordmark from '@/Layouts/Components/Shell/Wordmark.vue';
import { iniciais } from '@/lib/format';
import { Link, usePage } from '@inertiajs/vue3';
import { LogOut, UserRound } from 'lucide-vue-next';
import { computed } from 'vue';
import { route } from 'ziggy-js';

defineProps<{ itens: NavLink[] }>();

const page = usePage();
const user = computed(() => page.props.auth.user as any);
const conta: NavLink = { to: 'user.my-profile', label: 'Meu perfil', curto: 'Conta', icon: UserRound };
</script>

<template>
    <div class="fixed top-6 left-1/2 z-[60] w-full max-w-md -translate-x-1/2 px-4">
        <FlashMessages />
    </div>

    <a href="#conteudo" class="sr-only z-[70] rounded-full bg-floresta px-4 py-2 text-white focus:not-sr-only focus:fixed focus:top-4 focus:left-4">
        Pular para o conteúdo
    </a>

    <div class="min-h-screen bg-fundo lg:flex">
        <!-- celular e tablet: marca em cima, abas embaixo -->
        <header class="flex items-center justify-between gap-3 px-4 pt-3 sm:px-6 lg:hidden">
            <Wordmark />
            <Link
                :href="route('logout')"
                method="post"
                as="button"
                type="button"
                class="inline-flex min-h-11 press items-center gap-2 rounded-lg px-2 text-sm font-semibold text-tinta-2"
            >
                <LogOut class="size-[18px]" aria-hidden="true" /> Sair
            </Link>
        </header>

        <aside class="hidden w-64 shrink-0 border-r border-linha bg-superficie lg:block">
            <div class="sticky top-0 flex h-screen flex-col overflow-y-auto overscroll-contain px-5 py-6">
                <div class="px-2"><Wordmark /></div>

                <div v-if="user" class="mt-8 flex items-center gap-3 rounded-2xl bg-fundo p-3">
                    <Avatar class="size-11 shrink-0">
                        <AvatarImage
                            :src="user.profile_picture_path ? `/storage/${user.profile_picture_path}` : ''"
                            :alt="user.name"
                            class="object-cover"
                        />
                        <AvatarFallback class="bg-floresta font-display text-sm font-bold text-white">{{ iniciais(user.name) }}</AvatarFallback>
                    </Avatar>
                    <div class="min-w-0"><UserGreeting /></div>
                </div>

                <nav aria-label="Navegação principal" class="mt-6 flex flex-1 flex-col gap-1">
                    <NavItem v-for="i in itens" :key="i.to" :item="i" />
                </nav>

                <div class="flex flex-col gap-1 border-t border-linha pt-4">
                    <NavItem :item="conta" />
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

        <div class="flex min-w-0 flex-1 flex-col lg:min-h-screen">
            <main id="conteudo" class="flex-1 px-4 pt-5 pb-28 sm:px-6 lg:px-10 lg:py-8">
                <slot />
            </main>
            <footer class="hidden px-10 pb-6 text-xs text-tinta-2 lg:block">
                © {{ new Date().getFullYear() }} NutriFlow · projeto de portfólio com dados fictícios
            </footer>
        </div>

        <TabBar :itens="[...itens, conta]" />
    </div>
</template>
