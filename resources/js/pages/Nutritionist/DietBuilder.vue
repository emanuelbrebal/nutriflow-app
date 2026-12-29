<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Separator } from '@/components/ui/separator';
import ProfessionalLayout from '@/Layouts/ProfessionalLayout.vue';
import { fmtMacro, portionMacros, sumMacros, type FoodPer100g } from '@/utils/nutrition';
import { useForm } from '@inertiajs/vue3';
import { PlusCircle, Trash2 } from 'lucide-vue-next';
import { computed, reactive } from 'vue';
import { route } from 'ziggy-js';

defineOptions({
    layout: ProfessionalLayout,
});

const props = defineProps<{
    patient: { id: number; name: string };
}>();

interface MealItem {
    food: FoodPer100g;
    quantity: number | string;
}

interface MealDraft {
    key: number;
    title: string;
    time: string;
    items: MealItem[];
    search: string;
    results: FoodPer100g[];
    searching: boolean;
}

let nextKey = 1;
const newMeal = (): MealDraft => ({ key: nextKey++, title: '', time: '08:00', items: [], search: '', results: [], searching: false });

const meals = reactive<MealDraft[]>([newMeal()]);

const form = useForm<Record<string, any>>({
    title: '',
    meals: [],
});

const mealTotals = (meal: MealDraft) => sumMacros(meal.items.map((item) => portionMacros(item.food, Number(item.quantity))));
const grandTotal = computed(() => sumMacros(meals.map(mealTotals)));

const addMeal = () => meals.push(newMeal());
const removeMeal = (index: number) => meals.splice(index, 1);
const removeItem = (meal: MealDraft, index: number) => meal.items.splice(index, 1);

let timers = new Map<number, ReturnType<typeof setTimeout>>();

const onSearch = (meal: MealDraft) => {
    clearTimeout(timers.get(meal.key));
    if (meal.search.trim().length < 2) {
        meal.results = [];
        return;
    }
    timers.set(
        meal.key,
        setTimeout(async () => {
            meal.searching = true;
            try {
                const response = await fetch(route('foods.search', { q: meal.search.trim() }), {
                    headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                    credentials: 'same-origin',
                });
                meal.results = response.ok ? await response.json() : [];
            } finally {
                meal.searching = false;
            }
        }, 250),
    );
};

const addFood = (meal: MealDraft, food: FoodPer100g) => {
    meal.items.push({ food, quantity: 100 });
    meal.search = '';
    meal.results = [];
};

const submit = () => {
    form.transform((data) => ({
        ...data,
        meals: meals.map((meal) => ({
            title: meal.title,
            time: meal.time,
            foods: meal.items.map((item) => ({ food_id: item.food.id, quantity: item.quantity })),
        })),
    })).post(route('nutritionist.protocols.store', { patient: props.patient.id }), { preserveScroll: true });
};

const errorFor = (path: string) => (form.errors as Record<string, string>)[path];
</script>

<template>
    <form class="p-4 md:p-6" @submit.prevent="submit">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-2">
            <div>
                <h1 class="text-3xl font-bold">Criar Protocolo de Dieta</h1>
                <p class="text-lg text-gray-600">
                    para: <span class="font-medium">{{ patient.name }}</span>
                </p>
            </div>
            <Button size="lg" type="submit" :disabled="form.processing">
                <PlusCircle class="mr-2 h-4 w-4" />
                Salvar e Publicar Protocolo
            </Button>
        </div>

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
            <main class="space-y-6 lg:col-span-2">
                <Card>
                    <CardContent class="p-4">
                        <Label for="protocol_name" class="text-base font-medium">Nome do Protocolo</Label>
                        <Input id="protocol_name" name="title" type="text" v-model="form.title" class="mt-2 text-base" />
                        <p v-if="form.errors.title" class="mt-1 text-xs text-red-500">{{ form.errors.title }}</p>
                        <p v-if="errorFor('meals')" class="mt-1 text-xs text-red-500">{{ errorFor('meals') }}</p>
                    </CardContent>
                </Card>

                <Card v-for="(meal, index) in meals" :key="meal.key">
                    <CardHeader class="flex flex-row items-center justify-between gap-2">
                        <CardTitle class="text-lg">Refeição {{ index + 1 }}</CardTitle>
                        <Button
                            type="button"
                            variant="ghost"
                            size="icon"
                            :disabled="meals.length === 1"
                            @click="removeMeal(index)"
                            aria-label="Remover refeição"
                        >
                            <Trash2 class="h-4 w-4 text-red-500" />
                        </Button>
                    </CardHeader>
                    <CardContent class="space-y-4">
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                            <div class="space-y-1 md:col-span-2">
                                <Label :for="`meal-title-${meal.key}`">Nome</Label>
                                <Input :id="`meal-title-${meal.key}`" v-model="meal.title" placeholder="Ex.: Café da manhã" />
                                <p v-if="errorFor(`meals.${index}.title`)" class="text-xs text-red-500">{{ errorFor(`meals.${index}.title`) }}</p>
                            </div>
                            <div class="space-y-1">
                                <Label :for="`meal-time-${meal.key}`">Horário</Label>
                                <Input :id="`meal-time-${meal.key}`" type="time" v-model="meal.time" />
                                <p v-if="errorFor(`meals.${index}.time`)" class="text-xs text-red-500">{{ errorFor(`meals.${index}.time`) }}</p>
                            </div>
                        </div>

                        <Separator />

                        <p v-if="errorFor(`meals.${index}.foods`)" class="text-xs text-red-500">{{ errorFor(`meals.${index}.foods`) }}</p>

                        <div v-for="(item, itemIndex) in meal.items" :key="item.food.id + '-' + itemIndex" class="flex flex-wrap items-center gap-3">
                            <span class="min-w-0 flex-1 truncate text-sm font-medium">{{ item.food.name }}</span>
                            <div class="flex items-center gap-1">
                                <Input
                                    type="number"
                                    min="1"
                                    step="1"
                                    v-model="item.quantity"
                                    class="w-24"
                                    :aria-label="`Quantidade em gramas de ${item.food.name}`"
                                />
                                <span class="text-sm text-gray-500">g</span>
                            </div>
                            <span class="w-24 text-right text-sm text-gray-600">
                                {{ fmtMacro(portionMacros(item.food, Number(item.quantity)).calories, 0) }} kcal
                            </span>
                            <Button type="button" variant="ghost" size="icon" @click="removeItem(meal, itemIndex)" aria-label="Remover alimento">
                                <Trash2 class="h-4 w-4 text-red-500" />
                            </Button>
                            <p v-if="errorFor(`meals.${index}.foods.${itemIndex}.quantity`)" class="w-full text-xs text-red-500">
                                {{ errorFor(`meals.${index}.foods.${itemIndex}.quantity`) }}
                            </p>
                        </div>

                        <div class="relative">
                            <Label :for="`meal-search-${meal.key}`">Adicionar alimento</Label>
                            <Input
                                :id="`meal-search-${meal.key}`"
                                v-model="meal.search"
                                placeholder="Buscar na base de alimentos (ex.: arroz)"
                                autocomplete="off"
                                @input="onSearch(meal)"
                            />
                            <ul
                                v-if="meal.results.length"
                                class="absolute z-10 mt-1 max-h-64 w-full overflow-auto rounded-md border bg-white shadow-lg"
                            >
                                <li v-for="food in meal.results" :key="food.id">
                                    <button type="button" class="w-full px-3 py-2 text-left text-sm hover:bg-gray-100" @click="addFood(meal, food)">
                                        {{ food.name }}
                                        <span class="text-xs text-gray-500">({{ food.calories }} kcal/100 g)</span>
                                    </button>
                                </li>
                            </ul>
                            <p v-else-if="meal.searching" class="mt-1 text-xs text-gray-500">Buscando...</p>
                        </div>

                        <p class="text-sm text-gray-600">
                            Total da refeição: <strong>{{ fmtMacro(mealTotals(meal).calories, 0) }} kcal</strong> · P
                            {{ fmtMacro(mealTotals(meal).proteins) }} g · C {{ fmtMacro(mealTotals(meal).carbos) }} g · G
                            {{ fmtMacro(mealTotals(meal).fats) }} g
                        </p>
                    </CardContent>
                </Card>

                <Button type="button" variant="outline" class="w-full" @click="addMeal">
                    <PlusCircle class="mr-2 h-4 w-4" />
                    Adicionar refeição
                </Button>
            </main>

            <aside class="lg:col-span-1">
                <Card class="sticky top-6">
                    <CardHeader>
                        <CardTitle>Totais do dia</CardTitle>
                    </CardHeader>
                    <CardContent class="space-y-3">
                        <div class="flex items-baseline justify-between">
                            <span class="text-gray-600">Calorias</span>
                            <span class="text-2xl font-bold">{{ fmtMacro(grandTotal.calories, 0) }} kcal</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Proteínas</span><span>{{ fmtMacro(grandTotal.proteins) }} g</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Carboidratos</span><span>{{ fmtMacro(grandTotal.carbos) }} g</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">Gorduras</span><span>{{ fmtMacro(grandTotal.fats) }} g</span>
                        </div>
                    </CardContent>
                </Card>
            </aside>
        </div>
    </form>
</template>
