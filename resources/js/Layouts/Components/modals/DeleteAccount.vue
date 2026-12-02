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
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { useForm } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

const form = useForm({ current_password: '' });

const handleDeleteAccount = () => {
    form.post(route('user.delete'), {
        preserveScroll: true,
        onError: () => form.reset('current_password'),
    });
};
</script>

<template>
    <Card class="border-red-200 bg-red-50">
        <CardHeader>
            <CardTitle class="text-red-600">Zona de Perigo</CardTitle>
        </CardHeader>
        <CardContent>
            <p class="mb-4 text-sm text-red-800">Excluir sua conta é uma ação permanente.</p>

            <AlertDialog>
                <AlertDialogTrigger as-child>
                    <Button variant="destructive" class="w-full border-none bg-red-600 text-white shadow-sm hover:bg-red-700"> Excluir conta </Button>
                </AlertDialogTrigger>

                <AlertDialogContent>
                    <AlertDialogHeader>
                        <AlertDialogTitle class="text-red-600"> Tem certeza que deseja excluir sua conta? </AlertDialogTitle>

                        <AlertDialogDescription class="text-gray-600">
                            Pense bem! Esta ação é <strong>irreversível</strong>! <br /><br />
                            Seus dados pessoais e de saúde serão eliminados e a conta não poderá ser reativada. Veja os detalhes na
                            <a href="/privacidade" class="underline" target="_blank">política de privacidade</a>.
                        </AlertDialogDescription>
                    </AlertDialogHeader>

                    <div class="space-y-2 py-2">
                        <Label for="delete_current_password">Confirme com a sua senha</Label>
                        <Input
                            id="delete_current_password"
                            type="password"
                            autocomplete="current-password"
                            v-model="form.current_password"
                            @keydown.enter.prevent="handleDeleteAccount"
                            :class="{ 'border-red-500': form.errors.current_password }"
                        />
                        <div v-if="form.errors.current_password" class="text-xs font-medium text-red-500">{{ form.errors.current_password }}</div>
                    </div>

                    <AlertDialogFooter>
                        <AlertDialogCancel :disabled="form.processing"> Cancelar </AlertDialogCancel>

                        <AlertDialogAction
                            @click.prevent="handleDeleteAccount"
                            class="border-none bg-red-600 text-white hover:bg-red-700"
                            :disabled="form.processing || !form.current_password"
                        >
                            <span v-if="form.processing">Excluindo...</span>
                            <span v-else>Sim, excluir minha conta</span>
                        </AlertDialogAction>
                    </AlertDialogFooter>
                </AlertDialogContent>
            </AlertDialog>
        </CardContent>
    </Card>
</template>
