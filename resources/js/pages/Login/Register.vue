<script setup lang="ts">
import AuthLayout from '@/Layouts/AuthLayout.vue';
import BusyLabel from '@/Layouts/Components/Shell/BusyLabel.vue';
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
        <p class="mb-6 text-sm text-tinta-2">Preencha os dados básicos para acessar a plataforma.</p>

        <form class="space-y-4" @submit.prevent="submit">
            <div>
                <Label class="mb-2 block" for="account_type">Tipo de conta</Label>
                <Select v-model="form.account_type">
                    <SelectTrigger class="w-full" id="account_type">
                        <SelectValue placeholder="Selecione seu perfil" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem v-for="type in accountTypes" :key="type.value" :value="type.value">
                            {{ type.label }}
                        </SelectItem>
                    </SelectContent>
                </Select>
                <div v-if="form.errors.account_type" class="mt-1 text-sm text-destructive">
                    {{ form.errors.account_type }}
                </div>
            </div>

            <div>
                <Label class="mb-2 block" for="name">Nome completo</Label>
                <Input id="name" name="name" type="text" placeholder="Ana Silva" v-model="form.name" autocomplete="name" />
                <div v-if="form.errors.name" class="mt-1 text-sm text-destructive">
                    {{ form.errors.name }}
                </div>
            </div>

            <div>
                <Label class="mb-2 block" for="email">E-mail</Label>
                <Input
                    id="email"
                    name="email"
                    type="email"
                    inputmode="email"
                    placeholder="voce@exemplo.com"
                    v-model="form.email"
                    autocomplete="email"
                    spellcheck="false"
                    autocapitalize="none"
                />
                <div v-if="form.errors.email" class="mt-1 text-sm text-destructive">
                    {{ form.errors.email }}
                </div>
            </div>

            <div>
                <Label class="mb-2 block" for="password">Senha</Label>
                <Input id="password" name="password" type="password" v-model="form.password" autocomplete="new-password" />
                <div v-if="form.errors.password" class="mt-1 text-sm text-destructive">
                    {{ form.errors.password }}
                </div>
            </div>

            <Button class="mt-4 w-full" type="submit" :disabled="form.processing">
                <BusyLabel :busy="form.processing" label="Continuar" />
            </Button>
        </form>

        <p class="mt-6 text-center text-sm text-tinta-2">
            Já tem conta?
            <Link :href="route('login.redirect')" class="alvo justify-center font-semibold text-menta-texto hover:underline">Entrar</Link>
        </p>

        <p class="mt-4 px-4 text-center text-xs text-tinta-2">
            Ao continuar, você declara ter lido a <a href="/privacidade" class="underline" target="_blank">política de privacidade</a>.
        </p>
    </div>
</template>
