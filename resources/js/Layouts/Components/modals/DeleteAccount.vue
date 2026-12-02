<script setup lang="ts">
import BusyLabel from '@/Layouts/Components/Shell/BusyLabel.vue';
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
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

const isLoading = ref(false);

const handleDeleteAccount = () => {
    isLoading.value = true;
    
    router.post(route('user.delete'), {
        preserveScroll: true,
    });
};
</script>

<template>
    <Card class="border-destructive/40 bg-destructive/5">
        <CardHeader>
            <CardTitle class="text-destructive">Zona de Perigo</CardTitle>
        </CardHeader>
        <CardContent>
            <p class="text-sm text-destructive mb-4">
                Excluir sua conta é uma ação permanente.
            </p>

            <AlertDialog>
                <AlertDialogTrigger as-child>
                    <Button 
                        variant="destructive" 
                        class="w-full bg-destructive hover:bg-destructive/90 text-white border-none shadow-sm"
                    >
                        Desativar conta
                    </Button>
                </AlertDialogTrigger>
                
                <AlertDialogContent>
                    <AlertDialogHeader>
                        <AlertDialogTitle class="text-destructive">
                            Tem certeza que deseja desativar sua conta?
                        </AlertDialogTitle>
                        
                        <AlertDialogDescription class="text-tinta-2">
                            Pense bem! Esta ação é <strong>irreversível</strong>! 
                            <br><br>
                            Todos os seus dados serão removidos. Caso tenha interesse em reativar a sua conta posteriormente, você precisará entrar em contato com o suporte.
                            <br><br>
                            E-mail: suporte.nutriflow@email.com
                        </AlertDialogDescription>
                    </AlertDialogHeader>

                    <AlertDialogFooter>
                        <AlertDialogCancel :disabled="isLoading">
                            Cancelar
                        </AlertDialogCancel>

                        <AlertDialogAction 
                            @click.prevent="handleDeleteAccount" 
                            class="bg-destructive hover:bg-destructive/90 text-white border-none"
                            :disabled="isLoading"
                        >
                            <BusyLabel :busy="isLoading" label="Desativar conta" />
                        </AlertDialogAction>
                    </AlertDialogFooter>
                </AlertDialogContent>
            </AlertDialog>
        </CardContent>
    </Card>
</template>