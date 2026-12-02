/**
 * Dados fictícios fixos para o modo demonstração (projeto de portfólio).
 * Nada aqui vem do banco — troque por props do Inertia quando houver backend.
 */
export const hoje = {
  calorias: { atual: 1240, meta: 2000 },
  proteina: { atual: 82, meta: 140 },
  carbo: { atual: 118, meta: 200 },
  gordura: { atual: 38, meta: 67 },
  agua: { atual: 1.8, meta: 2.6, coposDe: 0.25 },
  sequenciaDias: 12,
};

export const meta = { pesoInicial: 82.4, pesoAtual: 79.2, pesoAlvo: 74.0 };

export const semana = [
  { dia: 'Seg', calorias: 1860, proteina: 128, carbo: 190, gordura: 58, agua: 2.4 },
  { dia: 'Ter', calorias: 2050, proteina: 135, carbo: 214, gordura: 66, agua: 2.1 },
  { dia: 'Qua', calorias: 1720, proteina: 120, carbo: 168, gordura: 61, agua: 2.6 },
  { dia: 'Qui', calorias: 1940, proteina: 142, carbo: 198, gordura: 55, agua: 2.2 },
  { dia: 'Sex', calorias: 2210, proteina: 118, carbo: 240, gordura: 74, agua: 1.7 },
  { dia: 'Sáb', calorias: 1980, proteina: 131, carbo: 205, gordura: 63, agua: 2.0 },
  { dia: 'Dom', calorias: 1240, proteina: 82, carbo: 118, gordura: 38, agua: 1.8 },
];

export const nutricionista = { nome: 'Dra. Helena Prado', iniciais: 'HP' };

export const recadoNutri =
  'Ótima constância na proteína esta semana. Tente distribuir melhor a água: metade até o almoço.';

export interface Avaliacao {
  data: string; // ISO
  peso: number;
  gordura: number; // %
  massaMagra: number; // kg
  imc: number;
  cintura: number; // cm
}

export const paciente = { nome: 'Ana Silva', altura: 1.68 };

export const avaliacoes: Avaliacao[] = [
  { data: '2026-06-02', peso: 82.4, gordura: 31.8, massaMagra: 56.2, imc: 29.2, cintura: 92.0 },
  { data: '2026-07-01', peso: 81.6, gordura: 31.0, massaMagra: 56.3, imc: 28.9, cintura: 90.5 },
  { data: '2026-08-04', peso: 80.9, gordura: 30.1, massaMagra: 56.5, imc: 28.7, cintura: 89.0 },
  { data: '2026-09-01', peso: 81.2, gordura: 30.4, massaMagra: 56.5, imc: 28.8, cintura: 89.4 },
  { data: '2026-10-06', peso: 80.1, gordura: 29.2, massaMagra: 56.7, imc: 28.4, cintura: 87.8 },
  { data: '2026-11-03', peso: 79.2, gordura: 28.3, massaMagra: 56.8, imc: 28.1, cintura: 86.5 },
];

export interface ItemRefeicao { nome: string; qtd: string; kcal: number; p: number; c: number; g: number }
export interface Refeicao { nome: string; hora: string; opcoes: { rotulo: string; itens: ItemRefeicao[] }[] }

export const protocolo = {
  nome: 'Reeducação alimentar — semanas 1 a 4',
  metas: { kcal: 2000, p: 140, c: 200, g: 67 },
  baseadoEm: '03/11/2026',
  refeicoes: [
    {
      nome: 'Café da manhã', hora: '07:30',
      opcoes: [
        { rotulo: 'Opção 1', itens: [
          { nome: 'Ovos mexidos', qtd: '2 unidades', kcal: 156, p: 13, c: 1, g: 11 },
          { nome: 'Pão integral', qtd: '2 fatias', kcal: 138, p: 6, c: 24, g: 2 },
          { nome: 'Mamão papaia', qtd: '½ unidade', kcal: 60, p: 1, c: 15, g: 0 },
        ] },
        { rotulo: 'Substituição', itens: [
          { nome: 'Iogurte natural + aveia', qtd: '170 g + 30 g', kcal: 215, p: 11, c: 27, g: 7 },
        ] },
      ],
    },
    {
      nome: 'Almoço', hora: '12:30',
      opcoes: [
        { rotulo: 'Opção única', itens: [
          { nome: 'Peito de frango grelhado', qtd: '150 g', kcal: 248, p: 46, c: 0, g: 5 },
          { nome: 'Arroz integral cozido', qtd: '120 g', kcal: 148, p: 3, c: 31, g: 1 },
          { nome: 'Feijão carioca cozido', qtd: '100 g', kcal: 76, p: 5, c: 14, g: 1 },
          { nome: 'Salada de folhas e tomate', qtd: 'à vontade', kcal: 25, p: 1, c: 5, g: 0 },
          { nome: 'Azeite de oliva', qtd: '1 col. sopa', kcal: 108, p: 0, c: 0, g: 12 },
        ] },
      ],
    },
    {
      nome: 'Lanche da tarde', hora: '16:00',
      opcoes: [
        { rotulo: 'Opção única', itens: [
          { nome: 'Banana prata', qtd: '1 unidade', kcal: 98, p: 1, c: 26, g: 0 },
          { nome: 'Pasta de amendoim', qtd: '15 g', kcal: 90, p: 4, c: 3, g: 7 },
          { nome: 'Whey protein', qtd: '30 g', kcal: 120, p: 24, c: 3, g: 2 },
        ] },
      ],
    },
    {
      nome: 'Jantar', hora: '20:00',
      opcoes: [
        { rotulo: 'Opção única', itens: [
          { nome: 'Tilápia assada', qtd: '150 g', kcal: 192, p: 39, c: 0, g: 4 },
          { nome: 'Batata-doce cozida', qtd: '150 g', kcal: 116, p: 2, c: 27, g: 0 },
          { nome: 'Legumes no vapor', qtd: '150 g', kcal: 60, p: 3, c: 11, g: 1 },
          { nome: 'Azeite de oliva', qtd: '1 col. chá', kcal: 36, p: 0, c: 0, g: 4 },
        ] },
      ],
    },
  ] as Refeicao[],
};

export const fmt = {
  int: (n: number) => n.toLocaleString('pt-BR', { maximumFractionDigits: 0 }),
  dec: (n: number, d = 1) => n.toLocaleString('pt-BR', { minimumFractionDigits: d, maximumFractionDigits: d }),
  data: (iso: string) => new Date(`${iso}T12:00:00`).toLocaleDateString('pt-BR', { day: '2-digit', month: 'short', year: 'numeric' }).replace('.', ''),
};
