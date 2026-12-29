<script setup lang="ts">
import UserLayout from '@/Layouts/UserLayout.vue';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardFooter, CardHeader, CardTitle } from '@/components/ui/card';
import Input from '@/components/ui/input/Input.vue';
import Label from '@/components/ui/label/Label.vue';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { User } from '@/types';
import type { PageProps } from '@inertiajs/core';
import { useForm, usePage } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

import LinkNutritionistCard from '@/Layouts/Components/MyProfile/LinkedNutritionist/LinkNutritionistCard.vue';
import LinkRequestCard, { type LinkRequestItem } from '@/Layouts/Components/MyProfile/LinkedNutritionist/LinkRequestCard.vue';
import LinkedNutritionist from '@/Layouts/Components/MyProfile/LinkedNutritionist/LinkedNutritionist.vue';
import ChangePassword from '@/Layouts/Components/modals/ChangePassword.vue';
import DeleteAccount from '@/Layouts/Components/modals/DeleteAccount.vue';

const props = defineProps<{
    user: User;
}>();

defineOptions({
    layout: UserLayout,
});

interface SelectOption {
    value: string | number;
    label: string;
}

interface PageEnums extends PageProps {
    linkRequests: LinkRequestItem[];
    consentTexts: { nutritionist_access: string };
    enums: {
        objectives: SelectOption[];
        activity_levels: SelectOption[];
        biological_sex: SelectOption[];
    };
}

const page = usePage<PageEnums>();
const options = page.props.enums || { objectives: [], activity_levels: [], biological_sex: [] };

const formatDate = (isoString?: string) => {
    if (!isoString) return '';
    return isoString.split('T')[0];
};

const form = useForm({
    name: props.user.name,
    email: props.user.email,
    mobile_number: props.user.mobile_number || '',
    profile_picture: null as File | null,
    birth_date: formatDate(props.user.patient?.birth_date),

    biological_sex: props.user.patient?.biological_sex ? String(props.user.patient.biological_sex) : '',

    height: props.user.patient?.height ?? '',
    weight: props.user.patient?.weight ?? '',

    main_objective: props.user.patient?.main_objective ? String(props.user.patient.main_objective) : '',
    activity_level: props.user.patient?.activity_level ? String(props.user.patient.activity_level) : '',
});

const handleFileChange = (e: Event) => {
    const target = e.target as HTMLInputElement;
    if (target.files && target.files.length > 0) {
        form.profile_picture = target.files[0];
    }
};

const submitProfileUpdate = () => {
    form.post(route('user.update.post'), {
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
                    <LinkedNutritionist v-if="user.patient?.nutritionist" :nutritionist="user.patient.nutritionist" />
                    <template v-else>
                        <LinkRequestCard
                            :requests="page.props.linkRequests ?? []"
                            :consent-text="page.props.consentTexts?.nutritionist_access ?? ''"
                        />
                        <LinkNutritionistCard :user-code="user.user_code" />
                    </template>
                </div>

                <form @submit.prevent="submitProfileUpdate">
                    <Card>
                        <CardHeader>
                            <CardTitle>Minhas Informações Pessoais</CardTitle>
                            <CardDescription> Estes são os dados que seu nutricionista usará como base. </CardDescription>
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

                            <div class="flex flex-col gap-2">
                                <Label for="name">Nome Completo</Label>
                                <Input id="name" type="text" v-model="form.name" />
                                <div v-if="form.errors.name" class="text-sm text-destructive">
                                    {{ form.errors.name }}
                                </div>
                            </div>

                            <div class="flex flex-col gap-2">
                                <Label for="email">E-mail (Login)</Label>
                                <Input id="email" type="email" v-model="form.email" disabled class="cursor-not-allowed bg-fundo text-tinta-2" />
                                <p class="text-xs text-tinta-2">O e-mail não pode ser alterado.</p>
                            </div>

                            <div class="flex flex-col gap-2">
                                <Label for="mobile_number">Celular</Label>
                                <Input id="mobile_number" type="tel" placeholder="(00) 00000-0000" v-model="form.mobile_number" />
                                <div v-if="form.errors.mobile_number" class="text-sm text-destructive">
                                    {{ form.errors.mobile_number }}
                                </div>
                            </div>

                            <div class="flex flex-col gap-2">
                                <Label for="birth_date">Data de Nascimento</Label>
                                <Input id="birth_date" type="date" v-model="form.birth_date" />
                                <div v-if="form.errors.birth_date" class="text-sm text-destructive">
                                    {{ form.errors.birth_date }}
                                </div>
                            </div>

                            <div class="flex flex-col gap-2">
                                <Label for="biological_sex">Sexo Biológico</Label>
                                <Select v-model="form.biological_sex">
                                    <SelectTrigger class="w-full" id="biological_sex" :class="{ 'border-destructive': form.errors.biological_sex }">
                                        <SelectValue placeholder="Selecione…" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem
                                            v-for="option in options.biological_sex"
                                            :key="String(option.value)"
                                            :value="String(option.value)"
                                        >
                                            {{ option.label }}
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                                <p v-if="form.errors.biological_sex" class="mt-1 text-xs text-destructive">
                                    {{ form.errors.biological_sex }}
                                </p>
                            </div>

                            <div class="flex flex-col gap-2">
                                <Label for="height">Altura (cm)</Label>
                                <Input id="height" type="number" placeholder="Ex: 175" v-model="form.height" />
                            </div>

                            <div class="flex flex-col gap-2">
                                <Label for="weight">Peso Atual (kg)</Label>
                                <Input id="weight" type="number" placeholder="Ex: 70.5" step="0.1" v-model="form.weight" />
                            </div>

                            <div class="flex flex-col gap-2 md:col-span-2">
                                <Label for="main_objective">Objetivo Principal</Label>
                                <Select v-model="form.main_objective">
                                    <SelectTrigger class="w-full" id="main_objective">
                                        <SelectValue placeholder="Selecione seu objetivo" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem v-for="option in options.objectives" :key="String(option.value)" :value="String(option.value)">
                                            {{ option.label }}
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
                            </div>

                            <div class="flex flex-col gap-2 md:col-span-2">
                                <Label for="activity_level">Nível de Atividade Física</Label>
                                <Select v-model="form.activity_level">
                                    <SelectTrigger class="w-full" id="activity_level" :class="{ 'border-destructive': form.errors.activity_level }">
                                        <SelectValue placeholder="Selecione seu nível" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem
                                            v-for="option in options.activity_levels"
                                            :key="String(option.value)"
                                            :value="String(option.value)"
                                        >
                                            {{ option.label }}
                                        </SelectItem>
                                    </SelectContent>
                                </Select>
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
