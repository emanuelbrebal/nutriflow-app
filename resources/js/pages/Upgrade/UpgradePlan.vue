<script setup lang="ts">
import PlansCards from '@/Layouts/Components/Plans/PlansCards.vue';
import PlansLayout from '@/Layouts/PlansLayout.vue';
defineOptions({
    layout: PlansLayout,
});
</script>

<template>
    <section class="w-full">
        <PlansCards />
    </section>
</template>
