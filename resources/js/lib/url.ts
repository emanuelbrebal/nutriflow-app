/**
 * Guarda estado de interface (aba, filtro) na query string sem nova navegação,
 * para o link poder ser compartilhado e o voltar/avançar funcionar.
 * Preserva o history.state do Inertia.
 */
export function guardarNaUrl(chave: string, valor: string | null) {
    if (typeof window === 'undefined') return;
    const url = new URL(window.location.href);
    if (valor === null) url.searchParams.delete(chave);
    else url.searchParams.set(chave, valor);
    window.history.replaceState(window.history.state, '', url);
}

export function lerDaUrl<T extends string>(chave: string, permitidos: readonly T[], padrao: T): T {
    if (typeof window === 'undefined') return padrao;
    const v = new URLSearchParams(window.location.search).get(chave);
    return (permitidos as readonly string[]).includes(v ?? '') ? (v as T) : padrao;
}
