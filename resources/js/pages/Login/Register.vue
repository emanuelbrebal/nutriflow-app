<script setup lang="ts">
import AuthLayout from '@/Layouts/AuthLayout.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Link, useForm } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

interface Option {
    value: string;
    label: string;
}

defineProps<{
    accountTypes: Option[];
}>();

defineOptions({
    layout: AuthLayout,
});

const form = useForm({
    account_type: '',
    name: '',
    email: '',
    password: '',
});

const submit = () => {
    form.post(route('register.post'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <div>
        <h2 class="mb-2 text-2xl font-bold">Crie sua conta</h2>
        <p class="mb-6 text-sm text-gray-500">Preencha os dados básicos para acessar a plataforma.</p>

        <form class="space-y-4" @submit.prevent="submit">
            <div>
                <Label class="mb-2 block" for="account_type">Eu sou...</Label>
                <Select v-model="form.account_type">
                    <SelectTrigger id="account_type">
                        <SelectValue placeholder="Selecione seu perfil" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem v-for="type in accountTypes" :key="type.value" :value="type.value">
                            {{ type.label }}
                        </SelectItem>
                    </SelectContent>
                </Select>
                <div v-if="form.errors.account_type" class="mt-1 text-sm text-red-500">
                    {{ form.errors.account_type }}
                </div>
            </div>

            <div>
                <Label class="mb-2 block" for="name">Nome completo</Label>
                <Input id="name" type="text" placeholder="Digite seu nome" v-model="form.name" />
                <div v-if="form.errors.name" class="mt-1 text-sm text-red-500">
                    {{ form.errors.name }}
                </div>
            </div>

            <div>
                <Label class="mb-2 block" for="email">E-mail</Label>
                <Input id="email" type="email" placeholder="seu@email.com" v-model="form.email" />
                <div v-if="form.errors.email" class="mt-1 text-sm text-red-500">
                    {{ form.errors.email }}
                </div>
            </div>

            <div>
                <Label class="mb-2 block" for="password">Senha</Label>
                <Input id="password" type="password" placeholder="••••••••" v-model="form.password" />
                <div v-if="form.errors.password" class="mt-1 text-sm text-red-500">
                    {{ form.errors.password }}
                </div>
            </div>

            <Button class="mt-4 w-full" type="submit" :disabled="form.processing">
                {{ form.processing ? 'Criando conta...' : 'Continuar' }}
            </Button>
        </form>

        <p class="mt-6 text-center text-sm text-gray-500">
            Já tem conta?
            <Link :href="route('login.redirect')" class="font-semibold text-green-600 hover:underline">Faça login</Link>
        </p>

        <p class="mt-4 px-4 text-center text-xs text-gray-400">
            Ao continuar, você concorda com nossos <a href="#" class="underline">termos de uso</a> e
            <a href="#" class="underline">política de privacidade</a>.
        </p>
    </div>
</template>
