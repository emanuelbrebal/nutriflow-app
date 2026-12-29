<script setup lang="ts">
import { ref } from 'vue';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import {
    PinInput,
    PinInputGroup,
    PinInputSlot,
} from '@/components/ui/pin-input';
import { router, usePage } from '@inertiajs/vue3';
import { Link2, AlertCircle } from 'lucide-vue-next'; 
import { route } from 'ziggy-js';

const props = defineProps({
    userCode: {
        type: String,
        required: true
    }
});

const page = usePage();
const consentText = (page.props.consentTexts as { nutritionist_access?: string } | undefined)?.nutritionist_access;
const consent = ref(false);
const nutriCode = ref<string[]>([])

const handleLink = () => {
    const codeString = nutriCode.value.join('');

    router.post(route('user.link-nutritionist.post'), {
        code: codeString,
        consent: consent.value
    }, {
        preserveScroll: true,
        onSuccess: () => {
            nutriCode.value = [];
        },
        onError: (errors) => {
            console.error(errors);
        }
    });
};

</script>

<template>
    <div class="flex flex-col gap-6 w-full mb-4">

        <div class="bg-gordura/15 border border-gordura/60 rounded-lg p-4 flex items-start gap-3 shadow-sm">
            <div class="mt-0.5 p-1 bg-gordura/25 rounded-full text-tinta">
                <AlertCircle class="w-5 h-5" />
            </div>
            <div>
                <h3 class="font-bold text-tinta text-sm">
                    Você ainda não possui nenhum nutricionista vinculado!
                </h3>
                <p class="text-tinta text-sm mt-1 leading-relaxed">
                    Por favor, siga os passos abaixo para liberar seu acesso completo:
                </p>
            </div>
        </div>

        <div class="w-full bg-superficie rounded-xl shadow-sm border border-linha overflow-hidden">
            <div class="flex flex-col md:flex-row min-h-[200px]">
                <div
                    class="w-full md:w-1/3 bg-fundo p-6 flex flex-col justify-center items-center text-center border-b md:border-b-0 md:border-r border-linha relative group">

                    <div class="relative z-10 flex flex-col items-center">
                        <div class="p-3 bg-superficie shadow-sm rounded-full mb-3 text-menta-texto">
                            <Link2 :size="24" />
                        </div>
                        <h4 class="text-xs font-semibold text-tinta-2 uppercase tracking-widest mb-2">
                            Seu Código de Acesso
                        </h4>

                        <div class="bg-superficie border border-linha px-6 py-2 rounded-lg shadow-sm">
                            <span class="text-3xl font-black text-tinta tracking-widest font-mono select-all">
                                {{ userCode }}
                            </span>
                        </div>

                        <p class="text-xs text-tinta-2 mt-4 px-2 max-w-[200px]">
                            Compartilhe este código com seu nutricionista para que ele te vincule.
                        </p>

                    </div>
                </div>

                <div
                    class="w-full md:w-2/3 p-8 flex flex-col justify-center items-center md:items-start gap-6 bg-superficie">
                    <div>
                        <h3 class="text-xl font-bold text-tinta">Vincular Nutricionista</h3>
                        <p class="text-sm text-tinta-2 mt-1">
                            Se você já tem o código do seu profissional, digite abaixo:
                        </p>
                    </div>

                    <div class="w-full flex justify-center gap-1">
                        <PinInput id="pin-input" v-model="nutriCode" placeholder="○" class="flex gap-2 items-center"
                            @complete="consent && handleLink()">
                            <PinInputGroup>
                                <PinInputSlot v-for="(id, index) in 6" :key="id" :index="index"
                                    class="flex gap-3 w-12 h-14 text-xl border-input focus:border-ring rounded-md bg-fundo" />
                            </PinInputGroup>
                        </PinInput>
                    </div>

                    <div class="flex w-full items-start gap-3">
                        <Checkbox id="link-consent" :model-value="consent" @update:model-value="(v) => (consent = v === true)" class="mt-1" />
                        <label for="link-consent" class="text-xs leading-relaxed text-tinta-2">
                            {{ consentText }}
                        </label>
                    </div>

                    <div class="w-full flex md:justify-end justify-center">
                        <Button
                            class="w-full md:w-auto min-w-[150px] bg-floresta hover:bg-floresta-2 text-white font-bold"
                            @click="handleLink" :disabled="nutriCode.length < 6 || !consent">
                            Vincular Agora
                        </Button>
                    </div>
                </div>

            </div>
        </div>
    </div>
</template>