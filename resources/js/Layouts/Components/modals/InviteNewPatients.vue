<script setup lang="ts">
import {
    AlertDialog,
    AlertDialogCancel,
    AlertDialogContent,
    AlertDialogDescription,
    AlertDialogFooter,
    AlertDialogHeader,
    AlertDialogTitle,
    AlertDialogTrigger,
} from '@/components/ui/alert-dialog';
import { Button } from '@/components/ui/button';
import { usePage } from '@inertiajs/vue3';
import { UserPlus } from 'lucide-vue-next';
import { computed } from 'vue';
import LinkPatientsCard from '../MyProfile/LinkedNutritionist/LinkPatientsCard.vue';

const page = usePage();

const user = computed(() => page.props.auth.user);
</script>

<template>
    <AlertDialog>
        <AlertDialogTrigger as-child>
            <Button> <UserPlus aria-hidden="true" /> Convidar pacientes </Button>
        </AlertDialogTrigger>
        <AlertDialogContent class="w-[95vw] sm:max-w-4xl">
            <AlertDialogHeader>
                <AlertDialogTitle>Vincular pacientes</AlertDialogTitle>
                <AlertDialogDescription>
                    <LinkPatientsCard :user-code="user.user_code" />
                </AlertDialogDescription>
            </AlertDialogHeader>
            <AlertDialogFooter>
                <AlertDialogCancel>Cancelar</AlertDialogCancel>
            </AlertDialogFooter>
        </AlertDialogContent>
    </AlertDialog>
</template>
