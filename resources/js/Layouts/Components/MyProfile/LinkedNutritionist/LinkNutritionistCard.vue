<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { PinInput, PinInputGroup, PinInputSlot } from '@/components/ui/pin-input';
import { router, usePage } from '@inertiajs/vue3';
import { AlertCircle, Link2 } from 'lucide-vue-next';
import { ref } from 'vue';
import { route } from 'ziggy-js';

const props = defineProps({
    userCode: {
        type: String,
        required: true,
    },
});

const page = usePage();
const consentText = (page.props.consentTexts as { nutritionist_access?: string } | undefined)?.nutritionist_access;
const consent = ref(false);
const nutriCode = ref<string[]>([]);

const handleLink = () => {
    const codeString = nutriCode.value.join('');

    router.post(
        route('user.link-nutritionist.post'),
        {
            code: codeString,
            consent: consent.value,
        },
        {
            preserveScroll: true,
            onSuccess: () => {
                nutriCode.value = [];
            },
            onError: (errors) => {
                console.error(errors);
            },
        },
    );
};
</script>

<template>
    <div class="mb-4 flex w-full flex-col gap-6">
        <div class="flex items-start gap-3 rounded-lg border border-gordura/60 bg-gordura/15 p-4 shadow-sm">
            <div class="mt-0.5 rounded-full bg-gordura/25 p-1 text-tinta">
                <AlertCircle class="h-5 w-5" />
            </div>
            <div>
                <h3 class="text-sm font-bold text-tinta">Você ainda não possui nenhum nutricionista vinculado!</h3>
                <p class="mt-1 text-sm leading-relaxed text-tinta">Por favor, siga os passos abaixo para liberar seu acesso completo:</p>
            </div>
        </div>

        <div class="w-full overflow-hidden rounded-xl border border-linha bg-superficie shadow-sm">
            <div class="flex min-h-[200px] flex-col md:flex-row">
                <div
                    class="group relative flex w-full flex-col items-center justify-center border-b border-linha bg-fundo p-6 text-center md:w-1/3 md:border-r md:border-b-0"
                >
                    <div class="relative z-10 flex flex-col items-center">
                        <div class="mb-3 rounded-full bg-superficie p-3 text-menta-texto shadow-sm">
                            <Link2 :size="24" />
                        </div>
                        <h4 class="mb-2 text-xs font-semibold tracking-widest text-tinta-2 uppercase">Seu Código de Acesso</h4>

                        <div class="rounded-lg border border-linha bg-superficie px-6 py-2 shadow-sm">
                            <span class="font-mono text-3xl font-black tracking-widest text-tinta select-all">
                                {{ userCode }}
                            </span>
                        </div>

                        <p class="mt-4 max-w-[200px] px-2 text-xs text-tinta-2">
                            Compartilhe este código com seu nutricionista para que ele te vincule.
                        </p>
                    </div>
                </div>

                <div class="flex w-full flex-col items-center justify-center gap-6 bg-superficie p-8 md:w-2/3 md:items-start">
                    <div>
                        <h3 class="text-xl font-bold text-tinta">Vincular Nutricionista</h3>
                        <p class="mt-1 text-sm text-tinta-2">Se você já tem o código do seu profissional, digite abaixo:</p>
                    </div>

                    <div class="flex w-full justify-center gap-1">
                        <PinInput
                            id="pin-input"
                            v-model="nutriCode"
                            placeholder="○"
                            class="flex items-center gap-2"
                            @complete="consent && handleLink()"
                        >
                            <PinInputGroup>
                                <PinInputSlot
                                    v-for="(id, index) in 6"
                                    :key="id"
                                    :index="index"
                                    class="flex h-14 w-12 gap-3 rounded-md border-input bg-fundo text-xl focus:border-ring"
                                />
                            </PinInputGroup>
                        </PinInput>
                    </div>

                    <div class="flex w-full items-start gap-3">
                        <Checkbox id="link-consent" :model-value="consent" @update:model-value="(v) => (consent = v === true)" class="mt-1" />
                        <label for="link-consent" class="text-xs leading-relaxed text-tinta-2">
                            {{ consentText }}
                        </label>
                    </div>

                    <div class="flex w-full justify-center md:justify-end">
                        <Button
                            class="w-full min-w-[150px] bg-floresta font-bold text-white hover:bg-floresta-2 md:w-auto"
                            @click="handleLink"
                            :disabled="nutriCode.length < 6 || !consent"
                        >
                            Vincular Agora
                        </Button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
