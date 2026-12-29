/**
 * Lê as cores direto dos tokens CSS (resources/css/app.css), para bibliotecas
 * que precisam do valor resolvido (Unovis/SVG não entendem var() em atributos).
 */
export type TokenName =
    | 'floresta'
    | 'floresta-2'
    | 'menta'
    | 'menta-claro'
    | 'menta-texto'
    | 'amarelo'
    | 'neblina'
    | 'fundo'
    | 'superficie'
    | 'tinta'
    | 'tinta-2'
    | 'linha'
    | 'proteina'
    | 'carbo'
    | 'gordura'
    | 'agua';

export function token(name: TokenName): string {
    if (typeof window === 'undefined') return `var(--nf-${name})`;
    const v = getComputedStyle(document.documentElement).getPropertyValue(`--nf-${name}`).trim();
    return v || `var(--nf-${name})`;
}
