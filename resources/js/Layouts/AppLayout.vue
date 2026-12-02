<script setup lang="ts">
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import FlashMessages from '@/Layouts/Components/FlashMessages.vue';
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { route } from 'ziggy-js';

const page = usePage();
const user = computed(() => page.props.auth.user);
</script>

<template>
    <div class="fixed top-6 left-1/2 z-50 w-full max-w-md -translate-x-1/2 transform">
        <FlashMessages />
    </div>

    <div class="flex">
        <aside class="pdl-4 justify-content-evenly sticky top-0 flex h-screen w-64 flex-col border-r-4 border-[#5AD598] bg-white p-6 text-black">
            <section id="header-top" class="h-fit">
                <h1 class="mb-6 justify-self-center text-4xl font-bold text-[#5AD598]">Nutriflow</h1>
                <div id="user-info" class="m-4 flex flex-col justify-center">
                    <div id="user-avatar" class="mb-4">
                        <Avatar class="h-24 w-24 justify-self-center">
                            <AvatarImage
                                :src="user.profile_picture_path ? `/storage/${user.profile_picture_path}` : ''"
                                :alt="user.name"
                                class="rounded-full border-3 border-[#1dd177] object-cover"
                            />
                            <AvatarFallback>
                                {{ user.name.substring(0, 2).toUpperCase() }}
                            </AvatarFallback>
                        </Avatar>
                    </div>
                    <div id="hello-user">
                        <span>
                            <slot name="user-greeting" />
                        </span>
                    </div>
                </div>
            </section>

            <nav id="navigation" class="m-4 flex-1 space-y-4">
                <slot name="navigation-links" />
            </nav>

            <hr />
            <section id="header-bottom" class="justify-content-evenly flex flex-col">
                <div id="upgrade-tag" class="mb-4 flex flex-col items-center gap-[6px] rounded-lg bg-[#00B359] p-3 text-white">
                    <span id="upgrade-title" class="font-bold"> Melhore seu Plano </span>
                    <span id="upgrade-trust"> Desbloqueie análises, recursos avançados e IA. </span>
                    <Link :href="route('plans.upgrade')" class="rounded bg-[#49D18D] p-1 text-white transition hover:bg-[#3db376]">
                        Fazer Upgrade
                    </Link>
                </div>

                <div id="profile" class="m-4">
                    <Link :href="route('user.my-profile')" class="block transition hover:text-gray-500">Meu Perfil</Link>
                    <Link :href="route('logout')" method="post" as="button" type="button" class="mt-2 block transition hover:text-gray-500">
                        Encerrar sessão
                    </Link>
                </div>
            </section>
        </aside>

        <div class="flex h-fit min-h-screen flex-1 flex-col bg-[#e1e1e1]">
            <main class="flex-1 p-6">
                <slot />
            </main>

            <footer class="bg-gray-200 p-4 text-center text-sm text-gray-600">© 2025 - Nutriflow. Todos os direitos reservados.</footer>
        </div>
    </div>
</template>
