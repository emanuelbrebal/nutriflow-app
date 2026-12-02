<script setup lang="ts">
import FlashMessages from '@/Layouts/Components/FlashMessages.vue';
import Wordmark from '@/Layouts/Components/Shell/Wordmark.vue';
import { Link } from '@inertiajs/vue3';
</script>

<template>
  <div class="min-h-screen bg-fundo px-4 py-6 sm:py-10">
    <div class="fixed top-5 left-1/2 z-50 w-full max-w-sm -translate-x-1/2 px-4">
      <FlashMessages />
    </div>

    <div class="mx-auto grid min-h-[calc(100vh-3rem)] w-full max-w-5xl grid-cols-1 overflow-hidden rounded-2xl bg-superficie shadow-card sm:min-h-[calc(100vh-5rem)] md:grid-cols-2">
      <section class="on-dark relative hidden flex-col justify-between overflow-hidden bg-floresta p-10 text-white md:flex">
        <Link href="/" class="w-fit rounded-full"><Wordmark tone="light" /></Link>

        <div class="relative z-10">
          <h1 class="font-display text-4xl leading-[1.05] font-bold">
            Dieta, avaliação e evolução no mesmo fluxo.
          </h1>
          <p class="mt-4 max-w-sm text-neblina">
            Nutricionista monta o protocolo, paciente registra o dia, e os dois acompanham os números.
          </p>
        </div>

        <dl class="relative z-10 grid grid-cols-3 gap-3">
          <div class="rounded-xl bg-floresta-2 p-3">
            <dt class="text-xs text-neblina">Calorias</dt>
            <dd class="num text-2xl font-bold">1.240</dd>
          </div>
          <div class="rounded-xl bg-floresta-2 p-3">
            <dt class="text-xs text-neblina">Água</dt>
            <dd class="num text-2xl font-bold">1,8 L</dd>
          </div>
          <div class="rounded-xl bg-menta p-3 text-floresta">
            <dt class="text-xs font-semibold">Meta</dt>
            <dd class="num text-2xl font-bold">62%</dd>
          </div>
        </dl>

        <svg class="pointer-events-none absolute -right-24 -bottom-24 size-96 text-floresta-2" viewBox="0 0 200 200" aria-hidden="true">
          <circle cx="100" cy="100" r="98" fill="none" stroke="currentColor" stroke-width="1" />
          <circle cx="100" cy="100" r="74" fill="none" stroke="currentColor" stroke-width="1" />
          <circle cx="100" cy="100" r="50" fill="none" stroke="currentColor" stroke-width="1" />
        </svg>
      </section>

      <section class="flex flex-col justify-center p-6 sm:p-10">
        <div class="mb-8 md:hidden"><Link href="/" class="w-fit rounded-full"><Wordmark /></Link></div>
        <slot />
      </section>
    </div>
  </div>
</template>
