import type { Component } from 'vue';
import { route } from 'ziggy-js';

export interface NavLink {
    to: string;
    label: string;
    /** Rótulo da aba no celular, quando o normal não cabe. */
    curto?: string;
    icon: Component;
    /** Outras rotas que pertencem a este item. */
    inclui?: string[];
}

export const estaAtivo = (item: Pick<NavLink, 'to' | 'inclui'>) => {
    try {
        return [item.to, ...(item.inclui ?? [])].some((nome) => route().current(nome));
    } catch {
        return false;
    }
};
