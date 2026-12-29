export interface Evaluation {
    id: number;
    evaluation_date: string | null;
    weight_kg: number | null;
    imc: number | null;
    body_fat_percentage: number | null;
    lean_mass: number | null;
    basal_metabolic_rate: number | null;
    waist_cm: number | null;
    observations: string | null;
}

type Campo = 'body_fat_percentage' | 'weight_kg' | 'lean_mass' | 'waist_cm';

/** Medidas acompanhadas, na ordem em que aparecem. `melhor`: direção que conta como melhora. */
export const MEDIDAS: { campo: Campo; label: string; unidade: string; delta: string; melhor: 'cai' | 'sobe' | null }[] = [
    { campo: 'body_fat_percentage', label: '% de gordura', unidade: '%', delta: ' p.p.', melhor: 'cai' },
    { campo: 'weight_kg', label: 'Peso', unidade: 'kg', delta: ' kg', melhor: null },
    { campo: 'lean_mass', label: 'Massa magra', unidade: 'kg', delta: ' kg', melhor: 'sobe' },
    { campo: 'waist_cm', label: 'Cintura', unidade: 'cm', delta: ' cm', melhor: null },
];

export const diferenca = (a: number | null | undefined, b: number | null | undefined) =>
    a === null || a === undefined || b === null || b === undefined ? null : a - b;

/** Pontos de uma medida, do mais antigo para o mais novo, sem os vazios. `lista` chega da mais nova para a mais antiga. */
export const serie = (lista: Evaluation[], campo: Campo) =>
    [...lista]
        .reverse()
        .filter((e) => e[campo] !== null && e.evaluation_date)
        .map((e) => ({ data: e.evaluation_date as string, valor: e[campo] as number }));

/** Medidas com algum registro: valor atual e variação desde o primeiro. */
export const resumo = (lista: Evaluation[]) =>
    MEDIDAS.map((m) => {
        const pontos = serie(lista, m.campo);
        const atual = pontos[pontos.length - 1]?.valor ?? null;
        return { ...m, pontos, atual, variacao: pontos.length > 1 ? diferenca(atual, pontos[0].valor) : null };
    }).filter((m) => m.pontos.length > 0);
