<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import ProfessionalLayout from '@/Layouts/ProfessionalLayout.vue';
import { fmtMacro, portionMacros, sumMacros, type FoodPer100g } from '@/utils/nutrition';
import { Head, useForm } from '@inertiajs/vue3';
import { Plus, Send, Trash2 } from 'lucide-vue-next';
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
    <Head title="Montador de dieta" />

    <form class="mx-auto flex max-w-6xl flex-col gap-6 pb-28 lg:pb-0" @submit.prevent="submit">
        <header class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-sm font-semibold text-tinta-2">Protocolo para {{ patient.name }}</p>
                <h1 class="mt-1 text-3xl font-bold sm:text-4xl">Montador de dieta</h1>
            </div>
            <Button type="submit" :disabled="form.processing"><Send aria-hidden="true" /> Salvar e publicar</Button>
        </header>

        <div class="grid grid-cols-1 gap-5 lg:grid-cols-12">
            <main class="flex flex-col gap-5 lg:col-span-8">
                <div class="rounded-2xl bg-superficie p-5 shadow-card">
                    <Label for="protocol_name" class="text-sm font-semibold">Nome do protocolo</Label>
                    <Input id="protocol_name" name="title" type="text" v-model="form.title" class="mt-2" />
                    <p v-if="form.errors.title" class="mt-1 text-xs text-destructive">{{ form.errors.title }}</p>
                    <p v-if="errorFor('meals')" class="mt-1 text-xs text-destructive">{{ errorFor('meals') }}</p>
                </div>

                <article v-for="(meal, index) in meals" :key="meal.key" class="flex flex-col gap-4 rounded-2xl bg-superficie p-5 shadow-card">
                    <header class="flex items-center justify-between gap-3">
                        <h2 class="text-lg font-semibold">Refeição {{ index + 1 }}</h2>
                        <p class="ml-auto num text-lg font-bold">
                            {{ fmtMacro(mealTotals(meal).calories, 0) }} <span class="text-sm font-semibold text-tinta-2">kcal</span>
                        </p>
                        <Button
                            type="button"
                            variant="ghost"
                            size="icon"
                            class="text-destructive hover:bg-destructive/10 hover:text-destructive"
                            :disabled="meals.length === 1"
                            @click="removeMeal(index)"
                        >
                            <Trash2 aria-hidden="true" /><span class="sr-only">Remover refeição {{ index + 1 }}</span>
                        </Button>
                    </header>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <div class="space-y-1 sm:col-span-2">
                            <Label :for="`meal-title-${meal.key}`">Nome</Label>
                            <Input :id="`meal-title-${meal.key}`" v-model="meal.title" placeholder="Ex.: Café da manhã" />
                            <p v-if="errorFor(`meals.${index}.title`)" class="text-xs text-destructive">{{ errorFor(`meals.${index}.title`) }}</p>
                        </div>
                        <div class="space-y-1">
                            <Label :for="`meal-time-${meal.key}`">Horário</Label>
                            <Input :id="`meal-time-${meal.key}`" type="time" v-model="meal.time" />
                            <p v-if="errorFor(`meals.${index}.time`)" class="text-xs text-destructive">{{ errorFor(`meals.${index}.time`) }}</p>
                        </div>
                    </div>

                    <p v-if="errorFor(`meals.${index}.foods`)" class="text-xs text-destructive">{{ errorFor(`meals.${index}.foods`) }}</p>

                    <ul v-if="meal.items.length" class="divide-y divide-linha rounded-xl border border-linha">
                        <li
                            v-for="(item, itemIndex) in meal.items"
                            :key="item.food.id + '-' + itemIndex"
                            class="flex flex-wrap items-center gap-3 px-4 py-2.5"
                        >
                            <span class="min-w-0 flex-1 truncate font-medium">{{ item.food.name }}</span>
                            <div class="flex items-center gap-1">
                                <Input
                                    type="number"
                                    min="1"
                                    step="1"
                                    v-model="item.quantity"
                                    class="w-24"
                                    :aria-label="`Quantidade em gramas de ${item.food.name}`"
                                />
                                <span class="text-sm text-tinta-2">g</span>
                            </div>
                            <span class="w-24 text-right text-sm font-semibold tabular-nums">
                                {{ fmtMacro(portionMacros(item.food, Number(item.quantity)).calories, 0) }} kcal
                            </span>
                            <Button
                                type="button"
                                variant="ghost"
                                size="icon"
                                class="text-destructive hover:bg-destructive/10 hover:text-destructive"
                                @click="removeItem(meal, itemIndex)"
                            >
                                <Trash2 aria-hidden="true" /><span class="sr-only">Remover {{ item.food.name }}</span>
                            </Button>
                            <p v-if="errorFor(`meals.${index}.foods.${itemIndex}.quantity`)" class="w-full text-xs text-destructive">
                                {{ errorFor(`meals.${index}.foods.${itemIndex}.quantity`) }}
                            </p>
                        </li>
                    </ul>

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
                            class="absolute z-10 mt-1 max-h-64 w-full overflow-auto rounded-xl border border-linha bg-superficie shadow-float"
                        >
                            <li v-for="food in meal.results" :key="food.id">
                                <button type="button" class="w-full px-3 py-2 text-left text-sm hover:bg-fundo" @click="addFood(meal, food)">
                                    {{ food.name }}
                                    <span class="text-xs text-tinta-2">({{ food.calories }} kcal/100 g)</span>
                                </button>
                            </li>
                        </ul>
                        <p v-else-if="meal.searching" class="mt-1 text-xs text-tinta-2">Buscando...</p>
                    </div>

                    <p class="text-sm text-tinta-2 tabular-nums">
                        P {{ fmtMacro(mealTotals(meal).proteins) }} g · C {{ fmtMacro(mealTotals(meal).carbos) }} g · G
                        {{ fmtMacro(mealTotals(meal).fats) }} g
                    </p>
                </article>

                <button
                    type="button"
                    class="flex press items-center justify-center gap-2 rounded-2xl border-2 border-dashed border-input bg-transparent p-5 font-semibold text-tinta-2 hover:border-menta-texto hover:text-menta-texto"
                    @click="addMeal"
                >
                    <Plus class="size-4" aria-hidden="true" /> Adicionar refeição
                </button>
            </main>

            <!-- totais: coluna fixa no desktop -->
            <aside class="hidden lg:col-span-4 lg:block">
                <section aria-labelledby="totais-titulo" class="on-dark sticky top-6 flex flex-col gap-5 rounded-2xl bg-floresta p-6 text-white">
                    <h2 id="totais-titulo" class="text-lg font-semibold">Totais do protocolo</h2>
                    <p class="num text-6xl leading-none font-bold">
                        {{ fmtMacro(grandTotal.calories, 0) }} <span class="text-base text-neblina">kcal</span>
                    </p>
                    <dl class="flex flex-col gap-2 border-t border-floresta-2 pt-5 tabular-nums">
                        <div class="flex justify-between">
                            <dt class="text-neblina">Proteínas</dt>
                            <dd>{{ fmtMacro(grandTotal.proteins) }} g</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-neblina">Carboidratos</dt>
                            <dd>{{ fmtMacro(grandTotal.carbos) }} g</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-neblina">Gorduras</dt>
                            <dd>{{ fmtMacro(grandTotal.fats) }} g</dd>
                        </div>
                    </dl>
                </section>
            </aside>
        </div>

        <!-- totais: barra fixa no celular/tablet -->
        <section
            aria-label="Totais do protocolo"
            class="on-dark fixed inset-x-3 bottom-[max(0.75rem,env(safe-area-inset-bottom))] z-30 rounded-2xl bg-floresta p-4 text-white shadow-float lg:hidden"
        >
            <p class="num text-2xl font-bold">{{ fmtMacro(grandTotal.calories, 0) }} <span class="text-sm font-semibold text-neblina">kcal</span></p>
            <p class="text-sm text-neblina tabular-nums">
                P {{ fmtMacro(grandTotal.proteins) }} g · C {{ fmtMacro(grandTotal.carbos) }} g · G {{ fmtMacro(grandTotal.fats) }} g
            </p>
        </section>
    </form>
</template>
