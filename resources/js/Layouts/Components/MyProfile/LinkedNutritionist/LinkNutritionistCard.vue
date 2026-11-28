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
        <div class="flex items-start gap-3 rounded-lg border border-amber-200 bg-amber-50 p-4 shadow-sm">
            <div class="mt-0.5 rounded-full bg-amber-100 p-1 text-amber-600">
                <AlertCircle class="h-5 w-5" />
            </div>
            <div>
                <h3 class="text-sm font-bold text-amber-900">Você ainda não possui nenhum nutricionista vinculado!</h3>
                <p class="mt-1 text-sm leading-relaxed text-amber-800">Por favor, siga os passos abaixo para liberar seu acesso completo:</p>
            </div>
        </div>

        <div class="w-full overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <div class="flex min-h-[200px] flex-col md:flex-row">
                <div
                    class="group relative flex w-full flex-col items-center justify-center border-b border-gray-200 bg-gray-50 p-6 text-center md:w-1/3 md:border-r md:border-b-0"
                >
                    <div class="bg-grid-slate-100 dark:bg-grid-slate-700/25 absolute inset-0"></div>

                    <div class="relative z-10 flex flex-col items-center">
                        <div class="mb-3 rounded-full bg-white p-3 text-green-600 shadow-sm">
                            <Link2 :size="24" />
                        </div>
                        <h4 class="mb-2 text-xs font-semibold tracking-widest text-gray-400 uppercase">Seu Código de Acesso</h4>

                        <div class="rounded-lg border border-gray-200 bg-white px-6 py-2 shadow-sm">
                            <span class="font-mono text-3xl font-black tracking-widest text-gray-800 select-all">
                                {{ userCode }}
                            </span>
                        </div>

                        <p class="mt-4 max-w-[200px] px-2 text-xs text-gray-400">
                            Compartilhe este código com seu nutricionista para que ele te vincule.
                        </p>
                    </div>
                </div>

                <div class="flex w-full flex-col items-center justify-center gap-6 bg-white p-8 md:w-2/3 md:items-start">
                    <div>
                        <h3 class="text-xl font-bold text-gray-800">Vincular Nutricionista</h3>
                        <p class="mt-1 text-sm text-gray-500">Se você já tem o código do seu profissional, digite abaixo:</p>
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
                                    class="flex h-14 w-12 gap-3 rounded-md border-gray-300 bg-gray-50 text-xl focus:border-green-500"
                                />
                            </PinInputGroup>
                        </PinInput>
                    </div>

                    <div class="flex w-full items-start gap-3">
                        <Checkbox id="link-consent" :model-value="consent" @update:model-value="(v) => (consent = v === true)" class="mt-1" />
                        <label for="link-consent" class="text-xs leading-relaxed text-gray-600">
                            {{ consentText }}
                        </label>
                    </div>

                    <div class="flex w-full justify-center md:justify-end">
                        <Button
                            class="w-full min-w-[150px] bg-green-600 font-bold text-white transition-all hover:bg-green-700 md:w-auto"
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
