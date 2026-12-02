<script setup lang="ts">
import { Avatar, AvatarFallback } from '@/components/ui/avatar';
import { nutricionista, recadoNutri } from '@/lib/demo';
import { Quote } from 'lucide-vue-next';
</script>

<template>
  <article class="relative flex flex-col gap-4 overflow-hidden rounded-2xl bg-menta-claro p-5 sm:p-6">
    <Quote class="absolute top-4 right-4 size-10 text-menta" aria-hidden="true" />
    <h2 class="text-lg font-semibold text-floresta">Recado da nutri</h2>
    <p class="relative text-base leading-relaxed text-floresta">{{ recadoNutri }}</p>
    <footer class="mt-auto flex items-center gap-3">
      <Avatar class="size-9">
        <AvatarFallback class="bg-floresta text-xs font-bold text-white">{{ nutricionista.iniciais }}</AvatarFallback>
      </Avatar>
      <div class="text-sm">
        <p class="font-semibold text-floresta">{{ nutricionista.nome }}</p>
        <p class="text-floresta/80">Protocolo: perda de peso</p>
      </div>
    </footer>
  </article>
</template>
