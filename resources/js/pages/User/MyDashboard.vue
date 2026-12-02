<script setup>
import UserLayout from '@/Layouts/UserLayout.vue';

import { Button } from '@/components/ui/button';
import { Head } from '@inertiajs/vue3';

defineOptions({
    layout: UserLayout,
});

import Achievements from '@/Layouts/Components/UserDashboard/Achievements.vue';
import CaloriesLineChart from '@/Layouts/Components/UserDashboard/CaloriesLineChart.vue';
import MacroLineChart from '@/Layouts/Components/UserDashboard/MacroLineChart.vue';
import UserProgress from '@/Layouts/Components/UserDashboard/UserProgress.vue';
import WaterLineChart from '@/Layouts/Components/UserDashboard/WaterLineChart.vue';
import { Tabs, TabsContent, TabsList, TabsTrigger } from '@/components/ui/tabs';
</script>

<template>
    <Head title="Nutriflow - Seu Dashboard">
        <link rel="preconnect" href="https://rsms.me/" />
        <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
    </Head>

    <section id="main" class="mb-4 flex min-h-full w-full gap-6">
        <article id="dashboard" class="w-full flex-col justify-between rounded border bg-white p-8 shadow">
            <h2 class="text-xl font-bold">Bem-vindo ao seu Painel!</h2>
            <div class="flex w-full justify-between gap-4 p-4">
                <Button class="w-[400px] bg-green-500 text-white"> Registrar Refeições</Button>
                <Button class="w-[400px] bg-blue-400 text-white"> Registrar Água</Button>
            </div>

            <!-- upper-dashboard -->
            <section id="upper-dashboard" class="mt-8 flex w-full flex-row justify-between gap-10">
                <!-- dividir gráficos e progressos em tabs -->
                <Tabs default-value="macros" class="w-4/6">
                    <TabsList>
                        <TabsTrigger value="cals"> Calorias </TabsTrigger>
                        <TabsTrigger value="macros"> Macronutrientes </TabsTrigger>
                        <TabsTrigger value="water"> Água </TabsTrigger>
                    </TabsList>

                    <TabsContent value="cals">
                        <article id="line-chart">
                            <CaloriesLineChart />
                        </article>
                    </TabsContent>
                    <TabsContent value="macros">
                        <article id="line-chart">
                            <MacroLineChart />
                        </article>
                    </TabsContent>
                    <TabsContent value="water">
                        <article id="line-chart">
                            <WaterLineChart />
                        </article>
                    </TabsContent>
                </Tabs>
                <aside id="metrics" class="w-2/6">
                    <UserProgress />
                </aside>
            </section>

            <!-- lower-dashboard -->
            <section id="lower-dashboard" class="mt-12 flex items-center justify-center">
                <Achievements />
            </section>
        </article>
    </section>
</template>
