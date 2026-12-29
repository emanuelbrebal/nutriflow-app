<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardFooter, CardHeader, CardTitle } from '@/components/ui/card';
import Input from '@/components/ui/input/Input.vue';
import Label from '@/components/ui/label/Label.vue';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { User } from '@/types';
import type { PageProps } from '@inertiajs/core';
import { useForm, usePage } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

import ChangePassword from '@/Layouts/Components/modals/ChangePassword.vue';
import DeleteAccount from '@/Layouts/Components/modals/DeleteAccount.vue';
import LinkPatientsCard from '@/Layouts/Components/MyProfile/LinkedNutritionist/LinkPatientsCard.vue';
import ProfessionalLayout from '@/Layouts/ProfessionalLayout.vue';

const props = defineProps<{
    user: User;
}>();

defineOptions({
    layout: ProfessionalLayout,
});

interface SelectOption {
    value: string | number;
    label: string;
}

interface PageEnums extends PageProps {
    enums: SelectOption[];
}

const page = usePage<PageEnums>();

const options = page.props.enums || [];

const form = useForm({
    name: props.user.name,
    email: props.user.email,
    mobile_number: props.user.mobile_number || '',
    profile_picture: null as File | null,

    crn: props.user.nutritionist?.crn || '',
    specialty: props.user.nutritionist?.specialty ? String(props.user.nutritionist.specialty) : '',
});

const handleFileChange = (e: Event) => {
    const target = e.target as HTMLInputElement;
    if (target.files && target.files.length > 0) {
        form.profile_picture = target.files[0];
    }
};

const submitProfileUpdate = () => {
    form.post(route('nutritionist.update.post'), {
        preserveScroll: true,
        forceFormData: true,
    });
};
</script>

<template>
    <div class="mx-auto max-w-6xl">
        <h1 class="mb-6 text-3xl font-bold sm:text-4xl">Minha conta</h1>

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
            <div class="min-w-0 lg:col-span-2">
                <div class="mb-6">
                    <LinkPatientsCard :user-code="user.user_code" />
                </div>

                <form @submit.prevent="submitProfileUpdate">
                    <Card>
                        <CardHeader>
                            <CardTitle>Informações Profissionais</CardTitle>
                            <CardDescription> Mantenha seus dados de contato e registro profissional atualizados. </CardDescription>
                        </CardHeader>

                        <CardContent class="grid grid-cols-1 gap-6 md:grid-cols-2">
                            <div class="flex flex-col gap-2 md:col-span-2">
                                <Label for="profile_picture">Foto de Perfil</Label>
                                <input
                                    id="profile_picture"
                                    name="profile_picture"
                                    type="file"
                                    accept="image/*"
                                    @change="handleFileChange"
                                    class="flex h-10 w-full cursor-pointer rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:mr-4 file:rounded-md file:border-0 file:bg-menta-claro file:px-2 file:py-1 file:text-sm file:font-medium file:text-menta-texto placeholder:text-muted-foreground hover:file:bg-menta-claro focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50"
                                    :class="{ 'border-destructive': form.errors.profile_picture }"
                                />
                                <p v-if="form.errors.profile_picture" class="text-xs text-destructive">
                                    {{ form.errors.profile_picture }}
                                </p>
                            </div>

                            <div class="flex flex-col gap-2 md:col-span-2">
                                <Label for="name">Nome Completo</Label>
                                <Input id="name" type="text" v-model="form.name" />
                                <div v-if="form.errors.name" class="text-sm text-destructive">
                                    {{ form.errors.name }}
                                </div>
                            </div>

                            <div class="flex flex-col gap-2">
                                <Label for="email">E-mail (Login)</Label>
                                <Input id="email" type="email" v-model="form.email" disabled class="cursor-not-allowed bg-fundo text-tinta-2" />
                            </div>

                            <div class="flex flex-col gap-2">
                                <Label for="mobile_number">Celular</Label>
                                <Input id="mobile_number" type="tel" placeholder="(00) 00000-0000" v-model="form.mobile_number" />
                                <div v-if="form.errors.mobile_number" class="text-sm text-destructive">
                                    {{ form.errors.mobile_number }}
                                </div>
                            </div>

                            <div class="flex flex-col gap-2">
                                <Label for="crn">CRN</Label>
                                <Input id="crn" type="text" placeholder="Digite seu registro" v-model="form.crn" />
                                <div v-if="form.errors.crn" class="text-sm text-destructive">
                                    {{ form.errors.crn }}
                                </div>
                            </div>

                            <div class="flex flex-col gap-2">
                                <Label for="specialty">Especialidade</Label>
                                <Select v-model="form.specialty">
                                    <SelectTrigger class="w-full" id="specialty" :class="{ 'border-destructive': form.errors.specialty }">
                                        <SelectValue placeholder="Selecione sua especialidade" />
                                    </SelectTrigger>

                                    <SelectContent>
                                        <SelectItem v-for="option in options" :key="option.value" :value="String(option.value)">
                                            {{ option.label }}
                                        </SelectItem>
                                    </SelectContent>
                                </Select>

                                <p v-if="form.errors.specialty" class="mt-1 text-xs text-destructive">
                                    {{ form.errors.specialty }}
                                </p>
                            </div>
                        </CardContent>
                        <CardFooter class="flex justify-end border-t bg-fundo px-6 py-4">
                            <Button type="submit" :disabled="form.processing" class="bg-floresta text-white hover:bg-floresta-2">
                                <span v-if="form.processing">Salvando...</span>
                                <span v-else>Salvar Alterações</span>
                            </Button>
                        </CardFooter>
                    </Card>
                </form>
            </div>

            <aside class="flex flex-col gap-6 lg:col-span-1">
                <div class="mb-6">
                    <ChangePassword />
                </div>
                <div class="mb-6">
                    <DeleteAccount />
                </div>
            </aside>
        </div>
    </div>
</template>
