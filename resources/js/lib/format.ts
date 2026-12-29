/** Números e datas em pt-BR. Valor ausente vira travessão. */
const num = (n: number | null | undefined, d: number) =>
    n === null || n === undefined ? '—' : Number(n).toLocaleString('pt-BR', { minimumFractionDigits: d, maximumFractionDigits: d });

export const fmt = {
    int: (n: number | null | undefined) => num(n, 0),
    dec: (n: number | null | undefined, d = 1) => num(n, d),
    data: (iso: string | null) =>
        iso ? new Date(`${iso}T12:00:00`).toLocaleDateString('pt-BR', { day: '2-digit', month: 'short', year: 'numeric' }).replace(/\./g, '') : '—',
    diaMes: (iso: string | null) =>
        iso
            ? new Date(`${iso}T12:00:00`)
                  .toLocaleDateString('pt-BR', { day: 'numeric', month: 'short' })
                  .replace(/ de |\./g, ' ')
                  .trim()
            : '—',
};

export const iniciais = (nome?: string | null) => {
    const partes = (nome ?? '').trim().split(/\s+/).filter(Boolean);
    return ((partes[0]?.[0] ?? '') + (partes.length > 1 ? partes[partes.length - 1][0] : '')).toUpperCase() || 'NF';
};
