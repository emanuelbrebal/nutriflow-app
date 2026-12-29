<script setup lang="ts">
import { Button } from '@/components/ui/button';
import UserLayout from '@/Layouts/UserLayout.vue';
import { Head, usePage } from '@inertiajs/vue3';
import { Droplet } from 'lucide-vue-next';
import { computed } from 'vue';

defineOptions({ layout: UserLayout });

const page = usePage();
const nome = computed(() => ((page.props.auth?.user as any)?.name ?? '').split(' ')[0]);
const dataHoje = new Date().toLocaleDateString('pt-BR', { weekday: 'long', day: 'numeric', month: 'long' });

// o back-end ainda não registra consumo, água nem peso: cada bloco fica vazio até existir dado real
const blocos = [
    { titulo: 'Calorias de hoje', classe: 'lg:col-span-4' },
    { titulo: 'Proteínas', classe: 'lg:col-span-4' },
    { titulo: 'Carboidratos', classe: 'lg:col-span-4' },
    { titulo: 'Gorduras', classe: 'lg:col-span-4' },
    { titulo: 'Água', classe: 'lg:col-span-4' },
    { titulo: 'Meta de peso', classe: 'lg:col-span-4' },
    { titulo: 'Sua semana', classe: 'lg:col-span-8' },
    { titulo: 'Recado da nutricionista', classe: 'lg:col-span-4' },
];
</script>

<template>
    <Head title="Meu painel" />

    <div class="mx-auto flex max-w-6xl flex-col gap-6">
        <header class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-sm font-semibold text-tinta-2 first-letter:uppercase">{{ dataHoje }}</p>
                <h1 class="mt-1 text-3xl font-bold sm:text-4xl">Bom te ver, {{ nome || 'paciente' }}.</h1>
            </div>
            <Button variant="outline" disabled><Droplet aria-hidden="true" class="text-agua" /> Registrar água (em breve)</Button>
        </header>

        <div class="grid grid-cols-1 gap-5 lg:grid-cols-12">
            <section v-for="b in blocos" :key="b.titulo" class="rounded-2xl bg-superficie p-5 shadow-card" :class="b.classe">
                <h2 class="text-lg font-semibold">{{ b.titulo }}</h2>
                <p class="mt-6 text-sm text-tinta-2">Sem registros ainda.</p>
            </section>
        </div>
    </div>
</template>
