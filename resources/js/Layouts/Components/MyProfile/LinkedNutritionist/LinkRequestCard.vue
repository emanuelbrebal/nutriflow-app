<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { router } from '@inertiajs/vue3';
import { MailCheck } from 'lucide-vue-next';
import { route } from 'ziggy-js';

export interface LinkRequestItem {
    id: number;
    nutritionist_name: string;
    nutritionist_crn: string;
    expires_at: string;
}

defineProps<{
    requests: LinkRequestItem[];
    consentText: string;
}>();

const respond = (id: number, action: 'accept' | 'decline') => {
    router.post(
        route(action === 'accept' ? 'user.link-request.accept' : 'user.link-request.decline', { linkRequest: id }),
        {},
        { preserveScroll: true },
    );
};
</script>

<template>
    <div v-if="requests.length" class="mb-4 flex w-full flex-col gap-4">
        <div v-for="request in requests" :key="request.id" class="rounded-xl border border-green-200 bg-green-50 p-5 shadow-sm">
            <div class="flex items-start gap-3">
                <div class="mt-0.5 rounded-full bg-green-100 p-1 text-green-700">
                    <MailCheck class="h-5 w-5" />
                </div>
                <div class="flex-1">
                    <h3 class="text-sm font-bold text-green-900">Pedido de vínculo recebido</h3>
                    <p class="mt-1 text-sm text-green-900">
                        Dr(a). {{ request.nutritionist_name }} ({{ request.nutritionist_crn }}) quer acompanhar você.
                    </p>
                    <p class="mt-2 text-xs leading-relaxed text-green-800">{{ consentText }}</p>

                    <div class="mt-4 flex gap-2">
                        <Button class="bg-green-600 font-bold text-white hover:bg-green-700" @click="respond(request.id, 'accept')">
                            Aceitar e autorizar
                        </Button>
                        <Button variant="outline" @click="respond(request.id, 'decline')">Recusar</Button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
