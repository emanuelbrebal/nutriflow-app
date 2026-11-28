<script setup lang="ts">
import {
    AlertDialog,
    AlertDialogAction,
    AlertDialogCancel,
    AlertDialogContent,
    AlertDialogDescription,
    AlertDialogFooter,
    AlertDialogHeader,
    AlertDialogTitle,
    AlertDialogTrigger,
} from '@/components/ui/alert-dialog';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import Input from '@/components/ui/input/Input.vue';
import Label from '@/components/ui/label/Label.vue';
import { useForm } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

const form = useForm({
    current_password: '',
    password: '',
});

const handlePasswordChange = () => {
    form.post(route('user.change-password'), {
        preserveScroll: true,
        onSuccess: () => {
            form.reset();
        },
        onError: () => {
            form.reset('current_password', 'password');
        },
    });
};
</script>

<template>
    <Card>
        <CardHeader>
            <CardTitle>Segurança da Conta</CardTitle>
        </CardHeader>
        <CardContent>
            <p class="mb-4 text-sm text-gray-600">Deseja alterar sua senha de acesso?</p>

            <AlertDialog>
                <AlertDialogTrigger as-child>
                    <Button variant="outline" class="w-full border-red-200 text-red-700 hover:bg-red-50 hover:text-red-800">
                        Alterar senha de acesso
                    </Button>
                </AlertDialogTrigger>

                <AlertDialogContent>
                    <AlertDialogHeader>
                        <AlertDialogTitle class="text-red-600"> Tem certeza que deseja alterar a sua senha? </AlertDialogTitle>

                        <AlertDialogDescription class="text-gray-600">
                            Nossa equipe nunca entrará em contato solicitando dados sensíveis.
                            <br />
                            Ao suspeitar de algo, envie um e-mail para: suporte.nutriflow@email.com
                        </AlertDialogDescription>
                    </AlertDialogHeader>

                    <div class="space-y-2 py-4">
                        <Label for="current_password">Senha atual</Label>
                        <Input
                            id="current_password"
                            type="password"
                            placeholder="••••••••"
                            autocomplete="current-password"
                            v-model="form.current_password"
                            :class="{ 'border-red-500': form.errors.current_password }"
                        />
                        <div v-if="form.errors.current_password" class="text-xs font-medium text-red-500">
                            {{ form.errors.current_password }}
                        </div>
                        <Label for="password">Nova Senha</Label>
                        <Input
                            id="password"
                            type="password"
                            placeholder="••••••••"
                            v-model="form.password"
                            @keydown.enter.prevent="handlePasswordChange"
                            :class="{ 'border-red-500': form.errors.password }"
                        />
                        <div v-if="form.errors.password" class="text-xs font-medium text-red-500">
                            {{ form.errors.password }}
                        </div>
                    </div>

                    <AlertDialogFooter>
                        <AlertDialogCancel :disabled="form.processing"> Cancelar </AlertDialogCancel>

                        <AlertDialogAction
                            @click.prevent="handlePasswordChange"
                            class="bg-red-600 text-white hover:bg-red-700"
                            :disabled="form.processing"
                        >
                            <span v-if="form.processing">Alterando...</span>
                            <span v-else>Sim, alterar senha</span>
                        </AlertDialogAction>
                    </AlertDialogFooter>
                </AlertDialogContent>
            </AlertDialog>
        </CardContent>
    </Card>
</template>
