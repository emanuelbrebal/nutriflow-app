<script setup lang="ts">
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import UnlinkNutritionist from '../../modals/UnlinkNutritionist.vue';

const props = defineProps({
    nutritionist: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <div class="mb-4 flex w-full flex-row items-center gap-4 rounded-xl border border-gray-100 bg-white p-6 shadow-sm">
        <div>
            <Avatar class="h-18 w-18 justify-self-center">
                <AvatarImage
                    :src="props.nutritionist.user.profile_picture_path ? `/storage/${props.nutritionist.user.profile_picture_path}` : ''"
                    :alt="nutritionist.user.name"
                    class="rounded-full border-3 border-[#1dd177] object-cover"
                />
                <AvatarFallback>
                    {{ nutritionist.user.name.substring(0, 2).toUpperCase() }}
                </AvatarFallback>
            </Avatar>
        </div>
        <div class="flex-1">
            <p class="text-xs font-semibold tracking-wide text-green-600 uppercase">Seu nutricionista</p>

            <h3 class="text-xl font-bold text-gray-800">Dr(a). {{ nutritionist.user?.name }}</h3>

            <p class="mt-1 text-sm text-gray-600">
                Especialidade: <span class="font-medium text-gray-900">{{ nutritionist.specialty_label }}</span>
            </p>

            <p class="text-sm text-gray-500">CRN: {{ nutritionist.crn }}</p>
        </div>

        <div class="flex gap-2">
            <UnlinkNutritionist />
        </div>
    </div>
</template>
