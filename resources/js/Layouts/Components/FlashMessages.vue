<script setup lang="ts">
import { Toaster } from '@/components/ui/sonner';
import { usePage } from '@inertiajs/vue3';
import { CheckCircle2, Info, XCircle } from 'lucide-vue-next';
import { h, watch, type Component } from 'vue';
import { toast } from 'vue-sonner';

interface FlashData {
    success: string | null;
    error: string | null;
    message?: string | null;
}

const page = usePage();

const renderIcon = (icon: Component, iconColor: string, bgColor: string) => {
    return h(
        'div',
        {
            class: `w-7 h-7 rounded-full flex items-center justify-center ${bgColor}`,
        },
        [h(icon, { class: `w-4 h-4 ${iconColor}` })],
    );
};

watch(
    () => page.props.flash as FlashData,
    (flash) => {
        if (!flash) return;

        if (flash.success) {
            toast.success(flash.success, {
                icon: renderIcon(CheckCircle2, 'text-white', 'bg-floresta'),
                class: 'border border-menta bg-menta-claro text-floresta font-medium shadow-card rounded-xl px-4 py-3 flex gap-3',
                duration: 3800,
            });
        }

        if (flash.error) {
            toast.error(flash.error, {
                icon: renderIcon(XCircle, 'text-white', 'bg-destructive'),
                class: 'border border-destructive bg-superficie text-destructive font-medium shadow-card rounded-xl px-4 py-3 flex gap-3',
                duration: 5000,
            });
        }

        if (flash.message) {
            toast.message(flash.message, {
                icon: renderIcon(Info, 'text-floresta', 'bg-menta-claro'),
                class: 'border border-linha bg-superficie text-tinta font-medium shadow-card rounded-xl px-4 py-3 flex gap-3',
                duration: 4000,
            });
        }
    },
    { deep: true, immediate: true },
);
</script>

<template>
    <Toaster
        position="top-center"
        closeButton
        :toast-options="{
            class: 'rounded-xl border p-4 shadow-sm flex items-center gap-3 backdrop-blur-md',
            style: { fontSize: '0.95rem' },
        }"
    />
</template>
