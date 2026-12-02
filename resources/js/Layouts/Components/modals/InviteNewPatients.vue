<script setup lang="ts">
import { computed, ref } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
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
import { UserPlus } from 'lucide-vue-next';
import LinkPatientsCard from '../MyProfile/LinkedNutritionist/LinkPatientsCard.vue';

const page = usePage();

const user = computed(() => page.props.auth.user)

</script>

<template>
  <AlertDialog>
    <AlertDialogTrigger as-child>
      <Button>
        <UserPlus aria-hidden="true" /> Convidar pacientes
      </Button>
    </AlertDialogTrigger>
    <AlertDialogContent class="sm:max-w-4xl w-[95vw]">
      <AlertDialogHeader>
        <AlertDialogTitle>Vincular pacientes</AlertDialogTitle>
        <AlertDialogDescription >
         <LinkPatientsCard :user-code="user.user_code"/>
        </AlertDialogDescription>
      </AlertDialogHeader>
      <AlertDialogFooter>
        <AlertDialogCancel>Cancelar</AlertDialogCancel>
      </AlertDialogFooter>
    </AlertDialogContent>
  </AlertDialog>
</template>