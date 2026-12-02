<script setup lang="ts">
import BusyLabel from '@/Layouts/Components/Shell/BusyLabel.vue';
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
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

const handleUnlink = () => {
    isLoading.value = true;
    
    router.post(route('user.unlink-nutritionist.post'), {}, {
        preserveScroll: true,
        onSuccess: () => {
            isLoading.value = false;
        },
        onError: () => {
            isLoading.value = false;
        },
        onFinish: () => {
            isLoading.value = false;
        }
    });
};
</script>

<template>
  <AlertDialog>
    <AlertDialogTrigger as-child>
      <Button variant="outline" class="border-destructive/40 text-destructive hover:bg-destructive/5 hover:text-destructive">
        Cancelar vínculo
      </Button>
    </AlertDialogTrigger>
    <AlertDialogContent>
      <AlertDialogHeader>
        <AlertDialogTitle class="text-destructive">Tem certeza que deseja cancelar o vínculo?</AlertDialogTitle>
        <AlertDialogDescription>
          Ao cancelar, seu nutricionista perderá o acesso aos seus dados e não poderá mais atualizar seu protocolo.
          <br><br>
          Seus dados históricos serão mantidos, mas o acompanhamento será interrompido.
        </AlertDialogDescription>
      </AlertDialogHeader>
      <AlertDialogFooter>
        <AlertDialogCancel :disabled="isLoading">Cancelar</AlertDialogCancel>
        
        <AlertDialogAction 
            @click.prevent="handleUnlink" 
            class="bg-destructive hover:bg-destructive/90 text-white"
            :disabled="isLoading"
        >
            <BusyLabel :busy="isLoading" label="Cancelar vínculo" />
        </AlertDialogAction>
      </AlertDialogFooter>
    </AlertDialogContent>
  </AlertDialog>
</template>