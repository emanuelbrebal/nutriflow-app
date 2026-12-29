<script setup>
import AuthLayout from '@/Layouts/AuthLayout.vue';
import BusyLabel from '@/Layouts/Components/Shell/BusyLabel.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Link, useForm } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

const form = useForm({
    email: '',
    password: '',
});

const submit = () => {
    form.post(route('login.post'), {
        onError: () => form.reset('password'),
    });
};

defineOptions({
    layout: AuthLayout,
});
</script>

<template>
    <div class="flex min-h-[50vh] flex-col justify-center">
        <h2 class="mb-8 text-center text-2xl font-bold">Acessar conta</h2>

        <form class="space-y-4" @submit.prevent="submit">
            <div>
                <Label class="mb-2" for="email">E-mail</Label>
                <Input
                    id="email"
                    name="email"
                    type="email"
                    inputmode="email"
                    placeholder="voce@exemplo.com"
                    v-model="form.email"
                    autocomplete="username"
                    spellcheck="false"
                    autocapitalize="none"
                />
                <div v-if="form.errors.email" class="mt-1 text-sm text-destructive">
                    {{ form.errors.email }}
                </div>
            </div>

            <div>
                <Label class="mb-2" for="password">Senha</Label>
                <Input id="password" name="password" type="password" v-model="form.password" autocomplete="current-password" />
                <div v-if="form.errors.password" class="mt-1 text-sm text-destructive">
                    {{ form.errors.password }}
                </div>
            </div>

            <Button class="mt-4 w-full" type="submit" :disabled="form.processing">
                <BusyLabel :busy="form.processing" label="Entrar" />
            </Button>
        </form>

        <p class="mt-6 text-center text-sm text-tinta-2">
            Não tem conta?
            <Link :href="route('register.redirect')" class="alvo justify-center font-bold text-menta-texto hover:underline"> Cadastre-se </Link>
        </p>
    </div>
</template>
