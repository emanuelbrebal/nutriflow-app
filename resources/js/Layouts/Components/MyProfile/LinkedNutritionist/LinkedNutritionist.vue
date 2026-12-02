<script setup lang="ts">
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import UnlinkNutritionist from '../../modals/UnlinkNutritionist.vue';

const props = defineProps({
  nutritionist: {
    type: Object,
    required: true
  }
});
</script>

<template>
  <div class="mb-4 flex w-full flex-wrap items-center gap-4 rounded-xl bg-superficie p-5 shadow-card sm:p-6">
    <div>
      <Avatar class="w-18 h-18 justify-self-center ">
        <AvatarImage :src="props.nutritionist.user.profile_picture_path ? `/storage/${props.nutritionist.user.profile_picture_path}` : ''" :alt="nutritionist.user.name"
          class="object-cover border-menta border-3 rounded-full" />
        <AvatarFallback>
          {{ nutritionist.user.name.substring(0, 2).toUpperCase() }}
        </AvatarFallback>
      </Avatar>
    </div>
    <div class="flex-1">
      <p class="text-xs font-semibold text-menta-texto uppercase tracking-wide">Seu nutricionista</p>

      <h3 class="text-xl font-bold text-tinta">
        Dr(a). {{ nutritionist.user?.name }}
      </h3>

      <p class="text-sm text-tinta-2 mt-1">
        Especialidade: <span class="font-medium text-tinta">{{ nutritionist.specialty_label }}</span>
      </p>

      <p class="text-sm text-tinta-2">
        CRN: {{ nutritionist.crn }}
      </p>
    </div>

    <div class="flex w-full gap-2 sm:ml-auto sm:w-auto">
      <UnlinkNutritionist />
    </div>
  </div>
</template>