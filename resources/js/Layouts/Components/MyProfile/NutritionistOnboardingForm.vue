<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Field, FieldDescription, FieldGroup, FieldLabel, FieldLegend, FieldSeparator, FieldSet } from '@/components/ui/field';
import { Input } from '@/components/ui/input';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import BusyLabel from '@/Layouts/Components/Shell/BusyLabel.vue';
import type { PageProps } from '@inertiajs/core';
import { useForm, usePage } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

interface SelectOption {
    value: string | number;
    label: string;
}

interface PageEnums extends PageProps {
    enums: {
        specialties: SelectOption[];
    };
}

const page = usePage<PageEnums>();

const options = page.props.enums || { specialties: [] };

const form = useForm({
    profile_picture: null as File | null,
    mobile_number: '',
    crn: '',
    specialty: null as string | number | null,
});

const handlePhoneMask = (e: Event) => {
    let value = (e.target as HTMLInputElement).value;

    value = value.replace(/\D/g, '');

    value = value.substring(0, 11);

    value = value.replace(/^(\d{2})(\d)/g, '($1) $2');

    value = value.replace(/(\d)(\d{4})$/, '$1-$2');

    form.mobile_number = value;
};

const handleCrnMask = (e: Event) => {
    let value = (e.target as HTMLInputElement).value;

    let numbers = value.replace(/\D/g, '');

    if (numbers.length === 0) {
        form.crn = '';
        return;
    }

    let region = numbers.substring(0, 1);
    let registration = numbers.substring(1);

    if (registration.length > 0) {
        form.crn = `CRN-${region} ${registration}`;
    } else {
        form.crn = `CRN-${region}`;
    }
};

const handleFileChange = (e: Event) => {
    const target = e.target as HTMLInputElement;
    if (target.files && target.files.length > 0) {
        form.profile_picture = target.files[0];
    }
};

const submit = () => {
    form.post(route('nutritionist.onboarding-form.post'), {
        preserveScroll: true,
        forceFormData: true,
    });
};
</script>

<template>
    <div class="w-full rounded-xl border border-linha bg-superficie p-8 shadow-sm">
        <div class="mb-8">
            <h2 class="text-2xl font-bold text-tinta">Perfil Profissional</h2>
            <p class="mt-1 text-tinta-2">Essas informações validam sua atuação e ajudam os pacientes a encontrarem sua especialidade.</p>
        </div>

        <form @submit.prevent="submit">
            <FieldGroup>
                <FieldSet>
                    <FieldLegend>Identificação</FieldLegend>
                    <FieldDescription> Como os pacientes visualizarão seu perfil. </FieldDescription>

                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <Field class="md:col-span-2">
                            <FieldLabel for="profile_picture">Foto Profissional</FieldLabel>
                            <div class="flex items-center gap-4">
                                <input
                                    id="profile_picture"
                                    name="profile_picture"
                                    type="file"
                                    accept="image/*"
                                    @change="handleFileChange"
                                    class="flex h-10 w-full cursor-pointer rounded-md border border-input bg-background px-3 py-2 text-sm ring-offset-background file:mr-4 file:rounded-md file:border-0 file:bg-menta-claro file:px-2 file:py-1 file:text-sm file:font-medium file:text-menta-texto placeholder:text-muted-foreground hover:file:bg-menta-claro focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 focus-visible:outline-none disabled:cursor-not-allowed disabled:opacity-50"
                                    :class="{ 'border-destructive': form.errors.profile_picture }"
                                />
                            </div>
                            <FieldDescription> Recomendado: Foto de rosto clara e iluminada. JPG ou PNG. Máximo 2MB. </FieldDescription>
                            <p v-if="form.errors.profile_picture" class="mt-1 text-xs text-destructive">
                                {{ form.errors.profile_picture }}
                            </p>
                        </Field>

                        <Field>
                            <FieldLabel for="mobile_number">Celular Profissional / WhatsApp</FieldLabel>
                            <Input
                                id="mobile_number"
                                type="tel"
                                placeholder="(00) 00000-0000"
                                v-model="form.mobile_number"
                                :class="{ 'border-destructive': form.errors.mobile_number }"
                                @input="handlePhoneMask"
                                maxlength="15"
                            />
                            <p v-if="form.errors.mobile_number" class="mt-1 text-xs text-destructive">
                                {{ form.errors.mobile_number }}
                            </p>
                        </Field>
                    </div>
                </FieldSet>

                <FieldSeparator />

                <FieldSet>
                    <FieldLegend>Dados Técnicos</FieldLegend>
                    <FieldDescription> Informações regulatórias e área de foco. </FieldDescription>

                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <Field>
                            <FieldLabel for="crn">Número do CRN</FieldLabel>
                            <Input
                                id="crn"
                                type="text"
                                placeholder="Ex: CRN-3 12345"
                                v-model="form.crn"
                                :class="{ 'border-destructive': form.errors.crn }"
                                @input="handleCrnMask"
                            />
                            <FieldDescription> Seu registro no Conselho Regional de Nutricionistas. </FieldDescription>
                            <p v-if="form.errors.crn" class="mt-1 text-xs text-destructive">
                                {{ form.errors.crn }}
                            </p>
                        </Field>

                        <Field>
                            <FieldLabel for="specialty">Especialidade Principal</FieldLabel>
                            <Select v-model="form.specialty">
                                <SelectTrigger class="w-full" id="specialty" :class="{ 'border-destructive': form.errors.specialty }">
                                    <SelectValue placeholder="Selecione sua área…" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem v-for="option in options.specialties" :key="String(option.value)" :value="String(option.value)">
                                        {{ option.label }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                            <p v-if="form.errors.specialty" class="mt-1 text-xs text-destructive">
                                {{ form.errors.specialty }}
                            </p>
                        </Field>
                    </div>
                </FieldSet>

                <div class="flex justify-end pt-4">
                    <Button type="submit" :disabled="form.processing" class="bg-floresta px-8 font-bold text-white hover:bg-floresta-2">
                        <BusyLabel :busy="form.processing" label="Concluir cadastro" />
                    </Button>
                </div>
            </FieldGroup>
        </form>
    </div>
</template>
