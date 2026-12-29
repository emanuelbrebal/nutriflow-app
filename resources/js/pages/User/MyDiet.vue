<script setup lang="ts">
import MacroBars from '@/Layouts/Components/Diet/MacroBars.vue';
import UserLayout from '@/Layouts/UserLayout.vue';
import { fmt } from '@/lib/format';
import type { DietProtocol } from '@/types';
import { Head } from '@inertiajs/vue3';
import { Clock } from 'lucide-vue-next';
import { computed } from 'vue';

defineOptions({ layout: UserLayout });

const props = defineProps<{ protocol: DietProtocol | null }>();

const hora = new Date().toTimeString().slice(0, 5);
const proxima = computed(() => props.protocol?.meals.find((m) => m.time >= hora)?.id);
</script>

<template>
    <Head title="Minha dieta" />

    <div class="mx-auto flex max-w-6xl flex-col gap-5">
        <header>
            <p v-if="protocol" class="text-sm font-semibold text-tinta-2">{{ fmt.data(protocol.start_date) }} a {{ fmt.data(protocol.end_date) }}</p>
            <h1 class="mt-1 text-3xl font-bold break-words sm:text-4xl">{{ protocol?.title ?? 'Minha dieta' }}</h1>
        </header>

        <p v-if="!protocol" class="rounded-2xl bg-superficie p-5 text-tinta-2 shadow-card">
            Sua dieta aparece aqui assim que o nutricionista publicar.
        </p>

        <div v-else class="grid grid-cols-1 items-start gap-5 lg:grid-cols-12">
            <aside class="flex flex-col gap-5 lg:sticky lg:top-6 lg:order-2 lg:col-span-4">
                <section aria-labelledby="total" class="on-dark flex flex-col gap-5 rounded-2xl bg-floresta p-5 text-white sm:p-6">
                    <h2 id="total" class="text-lg font-semibold">Total do dia</h2>
                    <p class="num text-5xl leading-none font-bold">
                        {{ fmt.int(protocol.totals.calories) }} <span class="text-base text-neblina">kcal</span>
                    </p>
                    <MacroBars :totals="protocol.totals" />
                </section>
                <p v-if="protocol.message" class="rounded-2xl bg-menta-claro p-5 leading-relaxed text-floresta">{{ protocol.message }}</p>
            </aside>

            <ol class="flex min-w-0 flex-col gap-4 lg:col-span-8">
                <li
                    v-for="meal in protocol.meals"
                    :key="meal.id"
                    class="rounded-2xl bg-superficie p-5 shadow-card"
                    :class="meal.id === proxima ? 'ring-2 ring-menta' : ''"
                >
                    <header class="flex flex-wrap items-center gap-x-3 gap-y-1">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-menta-claro px-2.5 py-1 num text-sm font-bold text-floresta">
                            <Clock class="size-3.5" aria-hidden="true" />{{ meal.time }}
                        </span>
                        <h2 class="text-lg font-semibold">{{ meal.title }}</h2>
                        <span v-if="meal.id === proxima" class="text-sm font-semibold text-menta-texto">a seguir</span>
                        <p class="ml-auto num text-lg font-bold">
                            {{ fmt.int(meal.totals.calories) }} <span class="text-sm font-semibold text-tinta-2">kcal</span>
                        </p>
                    </header>
                    <ul class="mt-3 divide-y divide-linha">
                        <li v-for="food in meal.foods" :key="food.id" class="flex flex-wrap items-baseline justify-between gap-x-4 py-2.5">
                            <span class="min-w-0 flex-[1_1_10rem]">{{ food.name }}</span>
                            <span class="text-sm whitespace-nowrap text-tinta-2 tabular-nums">
                                <strong class="font-semibold text-tinta">{{ fmt.int(food.quantity) }} {{ food.unit }}</strong> ·
                                {{ fmt.int(food.calories) }} kcal
                            </span>
                        </li>
                    </ul>
                </li>
            </ol>
        </div>
    </div>
</template>
