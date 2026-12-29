<script setup lang="ts">
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import UserLayout from '@/Layouts/UserLayout.vue';
import { Head } from '@inertiajs/vue3';

defineOptions({
    layout: UserLayout,
});

interface Macros {
    calories: number;
    proteins: number;
    carbos: number;
    fats: number;
}

interface MealView {
    id: number;
    title: string;
    time: string;
    foods: { id: number; name: string; quantity: number; unit: string; calories: number }[];
    totals: Macros;
}

defineProps<{
    protocol: null | {
        title: string;
        start_date: string | null;
        end_date: string | null;
        message: string | null;
        meals: MealView[];
        totals: Macros;
    };
}>();

const fmt = (value: number, digits = 0) => Number(value).toFixed(digits);
const fmtDate = (iso: string | null) => (iso ? iso.split('-').reverse().join('/') : '-');
</script>

<template>
    <Head title="Nutriflow - Minha Dieta" />

    <section class="mb-4 w-full space-y-6">
        <h1 class="text-3xl font-bold">Minha Dieta</h1>

        <Card v-if="!protocol">
            <CardContent class="p-8 text-center text-gray-600">
                Seu nutricionista ainda não publicou um protocolo de dieta para você. Assim que ele publicar, o plano aparece aqui.
            </CardContent>
        </Card>

        <template v-else>
            <Card>
                <CardHeader>
                    <CardTitle>{{ protocol.title }}</CardTitle>
                </CardHeader>
                <CardContent class="space-y-2 text-sm text-gray-700">
                    <p>Vigência: {{ fmtDate(protocol.start_date) }} a {{ fmtDate(protocol.end_date) }}</p>
                    <p v-if="protocol.message">{{ protocol.message }}</p>
                    <p class="font-semibold">
                        Total do dia: {{ fmt(protocol.totals.calories) }} kcal · P {{ fmt(protocol.totals.proteins, 1) }} g · C
                        {{ fmt(protocol.totals.carbos, 1) }} g · G {{ fmt(protocol.totals.fats, 1) }} g
                    </p>
                </CardContent>
            </Card>

            <Card v-for="meal in protocol.meals" :key="meal.id">
                <CardHeader>
                    <CardTitle class="flex items-baseline justify-between text-lg">
                        <span>{{ meal.title }}</span>
                        <span class="text-sm font-normal text-gray-500">{{ meal.time }}</span>
                    </CardTitle>
                </CardHeader>
                <CardContent class="space-y-2">
                    <ul class="divide-y">
                        <li v-for="food in meal.foods" :key="food.id" class="flex justify-between py-2 text-sm">
                            <span>{{ food.name }}</span>
                            <span class="text-gray-600">{{ fmt(food.quantity) }} {{ food.unit }} · {{ fmt(food.calories) }} kcal</span>
                        </li>
                    </ul>
                    <p class="pt-2 text-sm text-gray-700">
                        Total da refeição: <strong>{{ fmt(meal.totals.calories) }} kcal</strong> · P {{ fmt(meal.totals.proteins, 1) }} g · C
                        {{ fmt(meal.totals.carbos, 1) }} g · G {{ fmt(meal.totals.fats, 1) }} g
                    </p>
                </CardContent>
            </Card>
        </template>
    </section>
</template>
