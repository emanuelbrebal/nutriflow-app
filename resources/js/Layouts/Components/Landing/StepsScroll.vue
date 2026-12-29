<script setup lang="ts">
const passos = [
    { t: 'Avaliação', d: 'Na consulta, a nutricionista registra peso, medidas e dobras.' },
    { t: 'Dieta', d: 'Monta as refeições e ajusta as quantidades até os totais baterem com a meta.' },
    { t: 'Registro', d: 'O paciente marca o que comeu e a água ao longo do dia.' },
    { t: 'Retorno', d: 'Na consulta seguinte, a nova avaliação aparece ao lado das anteriores.' },
];
</script>

<template>
    <div class="grid gap-12 lg:grid-cols-[0.9fr_1.1fr]">
        <div class="lg:sticky lg:top-24 lg:self-start">
            <h2 class="text-4xl font-bold sm:text-5xl">Como funciona</h2>
            <p class="mt-4 max-w-sm text-tinta-2">Da primeira consulta ao retorno, nutricionista e paciente olham para os mesmos dados.</p>
        </div>

        <ol class="relative flex flex-col gap-4 pl-12">
            <span class="absolute top-2 bottom-2 left-[11px] w-[3px] rounded-full bg-menta/50" aria-hidden="true" />
            <li v-for="s in passos" :key="s.t" class="relative">
                <span
                    class="absolute top-5 -left-12 flex size-6 items-center justify-center rounded-full border-[3px] border-menta bg-superficie"
                    aria-hidden="true"
                />
                <article class="pt-4 pb-6">
                    <h3 class="text-3xl font-bold">{{ s.t }}</h3>
                    <p class="mt-2 max-w-md text-lg leading-relaxed text-tinta-2">{{ s.d }}</p>
                </article>
            </li>
        </ol>
    </div>
</template>
