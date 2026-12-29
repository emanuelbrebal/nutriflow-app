<script setup lang="ts">
import emblaCarouselVue from 'embla-carousel-vue';
import { ArrowLeft, ArrowRight } from 'lucide-vue-next';
import { onMounted, ref, watch } from 'vue';

const telas = [
    { img: '/images/landing/painel-paciente.webp', titulo: 'Painel do paciente', texto: 'Calorias, macros e água do dia, e a semana em gráfico.' },
    {
        img: '/images/landing/historico-avaliacoes.webp',
        titulo: 'Histórico de avaliações',
        texto: 'Cada consulta com a variação em relação à anterior.',
    },
    { img: '/images/landing/montador-dieta.webp', titulo: 'Montador de dieta', texto: 'Refeições com substituições e os totais contra a meta.' },
    { img: '/images/landing/meus-pacientes.webp', titulo: 'Meus pacientes', texto: 'Pacientes vinculados, com atalho para dieta e avaliação.' },
];

const [emblaRef, emblaApi] = emblaCarouselVue({ align: 'start', loop: false, containScroll: 'trimSnaps' });
const atual = ref(0);
const podeVoltar = ref(false);
const podeAvancar = ref(true);

function sync() {
    const api = emblaApi.value;
    if (!api) return;
    atual.value = api.selectedScrollSnap();
    podeVoltar.value = api.canScrollPrev();
    podeAvancar.value = api.canScrollNext();
}
onMounted(() => watch(emblaApi, (api) => api?.on('select', sync).on('reInit', sync) && sync(), { immediate: true }));
</script>

<template>
    <section aria-roledescription="carrossel" aria-label="Telas do NutriFlow">
        <div ref="emblaRef" class="overflow-hidden">
            <div class="-ml-5 flex touch-pan-y">
                <div
                    v-for="(t, i) in telas"
                    :key="t.titulo"
                    class="min-w-0 shrink-0 grow-0 basis-[88%] pl-5 md:basis-[72%] lg:basis-[64%]"
                    role="group"
                    aria-roledescription="slide"
                    :aria-label="`${i + 1} de ${telas.length}: ${t.titulo}`"
                >
                    <figure
                        class="overflow-hidden rounded-3xl bg-floresta p-3 transition-transform duration-500 sm:p-4"
                        :class="i === atual ? 'scale-100' : 'scale-[0.97]'"
                    >
                        <img
                            :src="t.img"
                            :alt="`Tela: ${t.titulo}`"
                            width="2049"
                            height="1230"
                            loading="lazy"
                            class="w-full rounded-2xl transition-opacity duration-500"
                            :class="i === atual ? 'opacity-100' : 'opacity-50'"
                        />
                        <figcaption class="flex flex-wrap items-baseline justify-between gap-2 px-2 pt-4 pb-1 text-white">
                            <span class="font-display text-lg font-bold">{{ t.titulo }}</span>
                            <span class="text-sm text-neblina">{{ t.texto }}</span>
                        </figcaption>
                    </figure>
                </div>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-between gap-4">
            <div class="flex">
                <button
                    v-for="(t, i) in telas"
                    :key="t.titulo"
                    type="button"
                    class="group flex h-11 min-w-11 items-center justify-center"
                    :aria-label="`Ir para ${t.titulo}`"
                    :aria-current="i === atual ? 'true' : undefined"
                    @click="emblaApi?.scrollTo(i)"
                >
                    <span
                        class="block h-2.5 rounded-full transition-colors"
                        :class="i === atual ? 'w-8 bg-floresta' : 'w-2.5 bg-input group-hover:bg-tinta-2'"
                    />
                </button>
            </div>
            <div class="flex gap-2">
                <button
                    type="button"
                    class="flex size-11 press items-center justify-center rounded-lg border border-input bg-superficie disabled:opacity-40"
                    :disabled="!podeVoltar"
                    aria-label="Tela anterior"
                    @click="emblaApi?.scrollPrev()"
                >
                    <ArrowLeft class="size-5" aria-hidden="true" />
                </button>
                <button
                    type="button"
                    class="flex size-11 press items-center justify-center rounded-lg bg-floresta text-white disabled:opacity-40"
                    :disabled="!podeAvancar"
                    aria-label="Próxima tela"
                    @click="emblaApi?.scrollNext()"
                >
                    <ArrowRight class="size-5" aria-hidden="true" />
                </button>
            </div>
        </div>
    </section>
</template>
