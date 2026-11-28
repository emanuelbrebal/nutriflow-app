<script setup lang="ts">
import heroImage from '@/assets/images/landing-hero.png';
import { Button, Card, CardContent, CardHeader, CardTitle } from '@/components/ui/index';

import { Link } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

import PlansCards from '@/Layouts/Components/Plans/PlansCards.vue';
</script>
<template>
    <div class="bg-white font-sans text-gray-900">
        <section class="bg-gradient-to-r from-[#5AD598] to-green-400 text-white">
            <div class="container mx-auto flex flex-col items-center px-6 py-20 md:flex-row">
                <div class="mb-10 md:mb-0 md:w-1/2">
                    <h1 class="mb-4 text-4xl font-bold text-nowrap md:text-5xl">Nutriflow: Dietas Inteligentes com IA</h1>
                    <p class="mb-6 text-lg md:text-xl">Transforme seus protocolos de dietas em insights práticos.</p>
                    <h2 class="mb-4 text-2xl font-bold text-nowrap md:text-3xl">Ideal para nutricionistas e pacientes!</h2>
                    <ul>
                        <li>
                            <p class="mb-6 text-lg md:text-xl">
                                Nutricionistas: Crie protocolos de dieta personalizados e transforme seu acompanhamento em recomendações inteligentes
                                com base nos registros de seus pacientes.
                            </p>
                        </li>
                        <li>
                            <p class="mb-6 text-lg md:text-xl">
                                Pacientes: Acompanhe seu progresso diário e gere relatórios semanalmente incluindo pontos de melhoria e pequenas
                                vitórias!
                            </p>
                        </li>
                    </ul>
                    <div class="flex gap-4">
                        <Button variant="default" size="lg" as-child>
                            <Link :href="route('login.redirect')"> Começar Gratuitamente </Link>
                        </Button>
                        <Button variant="outline" size="lg" class="text-black" as-child>
                            <a href="#planos"> Ver nossos planos </a>
                        </Button>
                    </div>
                </div>
                <div class="mx-auto max-w-2xl space-y-6">
                    <Card>
                        <CardContent class="flex justify-center">
                            <img :src="heroImage" alt="Nutriflow IA" class="w-full max-w-md rounded-lg shadow-lg" />
                        </CardContent>
                    </Card>
                </div>
            </div>
        </section>

        <section class="bg-gray-50 py-20">
            <div class="container mx-auto px-6 text-center">
                <h2 class="mb-6 text-3xl font-bold">Por que escolher o Nutriflow?</h2>
                <p class="mx-auto mb-10 max-w-3xl text-gray-700">
                    Nutriflow combina tecnologia de inteligência artificial e ciência da nutrição para oferecer soluções precisas e personalizadas.
                    Analise o histórico de dietas, obtenha insights sobre consumo de macronutrientes e acompanhe a hidratação diária de forma simples
                    e eficiente.
                </p>
                <div class="grid gap-10 md:grid-cols-3">
                    <Card>
                        <CardHeader>
                            <CardTitle class="text-[#5AD598]">IA Avançada</CardTitle>
                        </CardHeader>
                        <CardContent>
                            Receba recomendações automáticas com base nos dados que você registra e otimize suas dietas sem esforço.
                        </CardContent>
                    </Card>
                    <Card>
                        <CardHeader>
                            <CardTitle class="text-[#5AD598]">Protocolos Personalizados</CardTitle>
                        </CardHeader>
                        <CardContent>
                            Crie dietas adaptadas ao seu perfil, ajustando macronutrientes, calorias e hidratação conforme suas metas.
                        </CardContent>
                    </Card>
                    <Card>
                        <CardHeader>
                            <CardTitle class="text-[#5AD598]">Gráficos e Insights</CardTitle>
                        </CardHeader>
                        <CardContent>
                            Visualize dados detalhados, acompanhe sua evolução e identifique padrões para melhorar resultados.
                        </CardContent>
                    </Card>
                </div>
            </div>
        </section>

        <section class="bg-white py-20">
            <div class="container mx-auto px-6">
                <h2 class="mb-12 text-center text-3xl font-bold">Exemplo de Registro Diário</h2>

                <div class="hidden items-center justify-between space-x-6 md:flex">
                    <div class="flex-1 rounded-lg bg-white p-6 text-center shadow">
                        <h3 class="mb-2 text-lg font-bold">Crie a dieta</h3>
                        <p class="text-gray-600">Defina seus objetivos e monte seu plano alimentar.</p>
                    </div>
                    <div class="h-1 w-10 rounded bg-green-500"></div>
                    <div class="flex-1 rounded-lg bg-white p-6 text-center shadow">
                        <h3 class="mb-2 text-lg font-bold">Anote suas refeições</h3>
                        <p class="text-gray-600">Registre tudo que você consome diariamente.</p>
                    </div>
                    <div class="h-1 w-10 rounded bg-green-500"></div>
                    <div class="flex-1 rounded-lg bg-white p-6 text-center shadow">
                        <h3 class="mb-2 text-lg font-bold">Sistema analisa os dados</h3>
                        <p class="text-gray-600">O sistema calcula seus macros e calorias.</p>
                    </div>
                    <div class="h-1 w-10 rounded bg-green-500"></div>
                    <div class="flex-1 rounded-lg bg-white p-6 text-center shadow">
                        <h3 class="mb-2 text-lg font-bold">Acompanhe os resultados</h3>
                        <p class="text-gray-600">Veja gráficos e métricas do seu progresso.</p>
                    </div>
                    <div class="h-1 w-10 rounded bg-green-500"></div>
                    <div class="flex-1 rounded-lg bg-white p-6 text-center shadow">
                        <h3 class="mb-2 text-lg font-bold">Gere insights</h3>
                        <p class="text-gray-600">Receba recomendações personalizadas.</p>
                    </div>
                </div>
            </div>
        </section>
        <PlansCards />
        <section class="bg-[#5AD598] py-20 text-white">
            <div class="container mx-auto px-6 text-center">
                <h2 class="mb-6 text-3xl font-bold md:text-4xl">Pronto para otimizar suas dietas com inteligência?</h2>
                <p class="mx-auto mb-8 max-w-2xl">
                    Comece hoje mesmo e transforme seus registros em resultados reais. Nutriflow simplifica a criação de protocolos e análise de
                    dados.
                </p>
                <Button variant="default" size="lg" as-child>
                    <Link :href="route('login.redirect')"> Começar Gratuitamente </Link>
                </Button>
            </div>
        </section>

        <footer class="bg-gray-100 py-10 text-center text-gray-700">
            &copy; 2025 Nutriflow. Todos os direitos reservados. ·
            <a href="/privacidade" class="underline">Privacidade</a>
        </footer>
    </div>
</template>
