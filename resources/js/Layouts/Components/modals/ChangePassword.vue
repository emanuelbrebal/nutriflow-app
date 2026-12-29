<script setup lang="ts">
import BusyLabel from '@/Layouts/Components/Shell/BusyLabel.vue';
import { useForm } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import {
  Card,
  CardHeader,
  CardTitle,
  CardContent,
} from '@/components/ui/card';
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
import Label from '@/components/ui/label/Label.vue';
import Input from '@/components/ui/input/Input.vue';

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
        }
    });
};
</script>

<template>
    <Card>
        <CardHeader>
            <CardTitle>Segurança da Conta</CardTitle>
        </CardHeader>
        <CardContent>
            <p class="text-sm text-tinta-2 mb-4">
                Deseja alterar sua senha de acesso?
            </p>

            <AlertDialog>
                <AlertDialogTrigger as-child>
                    <Button variant="outline" class="w-full border-destructive/40 text-destructive hover:bg-destructive/5 hover:text-destructive">
                        Alterar senha de acesso
                    </Button>
                </AlertDialogTrigger>
                
                <AlertDialogContent>
                    <AlertDialogHeader>
                        <AlertDialogTitle class="text-destructive">
                            Tem certeza que deseja alterar a sua senha?
                        </AlertDialogTitle>
                        
                        <AlertDialogDescription class="text-tinta-2">
                            Nossa equipe nunca entrará em contato solicitando dados sensíveis.
                            <br>
                            Ao suspeitar de algo, envie um e-mail para: suporte.nutriflow@email.com
                        </AlertDialogDescription>
                    </AlertDialogHeader>

                    <div class="py-4 space-y-2">
                        <Label for="current_password">Senha atual</Label>
                        <Input
                            id="current_password"
                            type="password"
                            autocomplete="current-password"
                            v-model="form.current_password"
                            :class="{ 'border-destructive': form.errors.current_password }"
                        />
                        <div v-if="form.errors.current_password" class="text-destructive text-xs font-medium">
                            {{ form.errors.current_password }}
                        </div>
                        <Label for="password">Nova Senha</Label>
                        <Input 
                            id="password" 
                            type="password" 
                            v-model="form.password"
                            @keydown.enter.prevent="handlePasswordChange"
                            :class="{ 'border-destructive': form.errors.password }"
                        />
                        <div v-if="form.errors.password" class="text-destructive text-xs font-medium">
                            {{ form.errors.password }}
                        </div>
                    </div>

                    <AlertDialogFooter>
                        <AlertDialogCancel :disabled="form.processing">
                            Cancelar
                        </AlertDialogCancel>

                        <AlertDialogAction 
                            @click.prevent="handlePasswordChange" 
                            class="bg-destructive hover:bg-destructive/90 text-white"
                            :disabled="form.processing"
                        >
                            <BusyLabel :busy="form.processing" label="Alterar senha" />
                        </AlertDialogAction>
                    </AlertDialogFooter>
                </AlertDialogContent>
            </AlertDialog>
        </CardContent>
    </Card>
</template>