<script setup lang="ts">
import { Avatar, AvatarFallback, AvatarImage } from '@/components/ui/avatar';
import { Card, CardContent, CardDescription, CardFooter, CardTitle } from '@/components/ui/card';
</script>

<template>
    <div class="h-full w-full justify-evenly gap-4 rounded border-1 p-6 shadow-xl">
        <div class="mb-6 flex flex-row items-center justify-between">
            <h3 class="font-medium text-gray-700">Objetivo do protocolo atual: Perda de peso</h3>
            <div class="flex items-center gap-2">
                <h3 class="font-medium text-gray-700">Nutricionista responsável: Nome</h3>
                <Avatar class="h-8 w-8 justify-self-center">
                    <AvatarImage src="https://github.com/unovue.png" alt="@unovue" />
                    <AvatarFallback>CN</AvatarFallback>
                </Avatar>
            </div>
        </div>

        <div class="flex flex-row justify-around">
            <Card class="flex h-[160px] w-[160px] flex-col justify-center border-t-8 border-t-fuchsia-600 bg-white p-4 text-center">
                <div>
                    <CardTitle class="text-3xl font-bold text-gray-800">1850</CardTitle>
                    <CardDescription class="text-sm">Calorias Hoje</CardDescription>
                    <p class="mt-1 text-xs text-gray-500">Meta: 2200 kcal</p>
                </div>
                <CardFooter class="mt-2 flex flex-col items-center p-0">
                    <span class="text-xs font-medium text-green-600">+5% vs ontem</span>
                    <span class="text-xs font-medium text-red-600">-10% vs meta</span>
                </CardFooter>
            </Card>

            <Card class="flex h-[160px] w-[160px] flex-col justify-center bg-green-400 p-4 text-center text-white">
                <CardTitle class="text-4xl font-bold">80%</CardTitle>
                <CardDescription class="text-white/90">Meta Atingida</CardDescription>
                <CardFooter class="mt-2 justify-center p-0 text-xs text-white/70"> Nesta semana </CardFooter>
            </Card>

            <Card class="flex h-[160px] w-[160px] flex-col justify-center bg-green-400 p-4 text-center text-white">
                <CardTitle class="text-4xl font-bold"> 12 </CardTitle>
                <CardDescription class="text-white/90"> Sequência </CardDescription>
            </Card>

            <Card class="flex h-[160px] w-[160px] flex-col justify-center bg-green-400 p-4 text-center text-white">
                <CardTitle class="text-4xl font-bold"> -2.5kg </CardTitle>
                <CardDescription class="text-white/90"> Progresso </CardDescription>
                <CardFooter class="mt-2 justify-center p-0 text-xs text-white/70"> Neste mês </CardFooter>
            </Card>

            <Card class="h-[160px] w-[280px] bg-[#F6FF74] p-4">
                <CardTitle class="mb-2 text-sm font-bold text-gray-800"> Comentários do Nutricionista </CardTitle>
                <CardContent class="flex flex-col gap-1 p-0 text-sm text-gray-700">
                    <p>Bom trabalho!</p>
                    <p>Continue assim!</p>
                    <p>Melhore nisso...</p>
                </CardContent>
            </Card>
        </div>
    </div>
</template>
