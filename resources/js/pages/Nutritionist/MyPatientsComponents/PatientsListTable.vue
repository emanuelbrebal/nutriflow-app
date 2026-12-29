<script setup lang="ts">
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { Table, TableBody, TableCaption, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import LinkPatientsCard from '@/Layouts/Components/MyProfile/LinkedNutritionist/LinkPatientsCard.vue';
import { Link, usePage } from '@inertiajs/vue3';
import { Activity, FileText } from 'lucide-vue-next';
import { route } from 'ziggy-js';

const props = defineProps<{
    patients: any[];
}>();

const page = usePage();

const currentUser = page.props.auth?.user;

const getInitials = (name: string) => {
    return name ? name.substring(0, 2).toUpperCase() : 'UN';
};
</script>

<template>
    <div
        v-if="patients.length === 0"
        class="flex flex-col items-center justify-center rounded-lg border border-dashed border-input bg-superficie px-4 py-16"
    >
        <div class="mb-6">
            <LinkPatientsCard :user-code="currentUser.user_code" />
        </div>
    </div>

    <div v-else class="overflow-hidden rounded-2xl bg-superficie p-2 shadow-card sm:p-4">
        <Table>
            <TableCaption>Uma lista com todos os seus pacientes ativos.</TableCaption>
            <TableHeader>
                <TableRow>
                    <TableHead class="w-20">Perfil</TableHead>
                    <TableHead>Paciente</TableHead>
                    <TableHead class="hidden md:table-cell">Contato</TableHead>
                    <TableHead class="text-center">Protocolo</TableHead>
                    <TableHead class="text-center">Avaliação</TableHead>
                    <TableHead class="text-center">Status</TableHead>
                </TableRow>
            </TableHeader>
            <TableBody>
                <TableRow v-for="patient in patients" :key="patient.id">
                    <TableCell>
                        <Avatar>
                            <AvatarImage
                                :src="patient.user?.profile_picture_path ? `/storage/${patient.user.profile_picture_path}` : ''"
                                :alt="patient.user?.name"
                            />
                            <AvatarFallback>{{ getInitials(patient.user?.name) }}</AvatarFallback>
                        </Avatar>
                    </TableCell>

                    <TableCell class="font-medium">
                        <div class="flex flex-col">
                            <span class="font-semibold text-tinta">{{ patient.user?.name }}</span>
                            <span class="text-xs text-tinta-2 uppercase">{{ patient.user?.user_code }}</span>
                        </div>
                    </TableCell>

                    <TableCell class="hidden text-tinta-2 md:table-cell">
                        {{ patient.user?.email }}
                    </TableCell>

                    <TableCell class="text-center">
                        <div class="flex flex-col items-center gap-1">
                            <Button as-child size="sm" variant="outline" class="w-full max-w-[120px]">
                                <Link :href="route('nutritionist.redirect.diet_builder', { patient: patient.id })">
                                    <FileText aria-hidden="true" />
                                    Dietas
                                </Link>
                            </Button>
                            <span class="text-[10px] text-tinta-2" v-if="patient.active_protocol">
                                Vence em: {{ patient.active_protocol.end_date }}
                            </span>
                        </div>
                    </TableCell>

                    <TableCell class="text-center">
                        <div class="flex flex-col items-center gap-1">
                            <Button as-child size="sm" variant="secondary" class="w-full max-w-[120px]">
                                <Link :href="route('nutritionist.evaluations.create', { patient: patient.id })">
                                    <Activity aria-hidden="true" />
                                    Avaliar
                                </Link>
                            </Button>
                        </div>
                    </TableCell>

                    <TableCell class="text-center">
                        <Badge
                            variant="outline"
                            :class="
                                patient.user?.account_status === 2
                                    ? 'border-transparent bg-menta-claro text-floresta'
                                    : 'border-transparent bg-destructive/10 text-destructive'
                            "
                        >
                            {{ patient.user?.account_status === 2 ? 'Ativo' : 'Inativo' }}
                        </Badge>
                    </TableCell>
                </TableRow>
            </TableBody>
        </Table>
    </div>
</template>
