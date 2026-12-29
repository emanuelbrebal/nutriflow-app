<script setup>
import FlashMessages from '@/Layouts/Components/FlashMessages.vue';
import { useForm } from '@inertiajs/vue3';

defineEmits(['register', 'list']);
const form = useForm();
</script>

<template>
    <div class="flex min-h-screen w-screen items-center justify-center bg-gray-100">
        <div class="absolute top-5 right-5 z-50 w-full max-w-sm">
            <FlashMessages />
        </div>

        <div class="grid w-full max-w-5xl grid-cols-1 overflow-hidden rounded-xl bg-white shadow-lg md:grid-cols-2">
            <div class="relative hidden items-center justify-center bg-linear-to-br from-green-500 to-emerald-600 md:flex">
                <div class="relative z-10 max-w-md p-6 text-white">
                    <h1 class="text-3xl font-bold">Nutriflow</h1>
                    <p class="mt-2">Organize sua nutrição de forma prática e inteligente.</p>
                </div>
            </div>

            <div class="flex flex-col justify-center p-10">
                <slot />
            </div>
        </div>
    </div>
</template>
