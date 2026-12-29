import { fmt } from '@/lib/format';

export interface Macros {
    calories: number;
    proteins: number;
    carbos: number;
    fats: number;
}

export interface FoodPer100g extends Macros {
    id: number;
    name: string;
}

export const emptyMacros = (): Macros => ({ calories: 0, proteins: 0, carbos: 0, fats: 0 });

/** Mesma regra do NutritionCalculator (PHP): quantidade_g / 100 * valor_por_100g. */
export const portionMacros = (food: Macros, grams: number): Macros => {
    const factor = (Number(grams) || 0) / 100;

    return {
        calories: Number(food.calories) * factor,
        proteins: Number(food.proteins) * factor,
        carbos: Number(food.carbos) * factor,
        fats: Number(food.fats) * factor,
    };
};

export const sumMacros = (items: Macros[]): Macros =>
    items.reduce(
        (total, item) => ({
            calories: total.calories + item.calories,
            proteins: total.proteins + item.proteins,
            carbos: total.carbos + item.carbos,
            fats: total.fats + item.fats,
        }),
        emptyMacros(),
    );

export const fmtMacro = (value: number, digits = 1): string => fmt.dec(value, digits);

/** Quanto cada macro pesa nas calorias: 4 kcal por grama de proteína e carboidrato, 9 de gordura. */
export const macroShare = (m: Macros) => {
    const partes = [
        { label: 'Proteínas', gramas: m.proteins, kcal: m.proteins * 4, cor: 'var(--nf-proteina)' },
        { label: 'Carboidratos', gramas: m.carbos, kcal: m.carbos * 4, cor: 'var(--nf-carbo)' },
        { label: 'Gorduras', gramas: m.fats, kcal: m.fats * 9, cor: 'var(--nf-gordura)' },
    ];
    const total = partes.reduce((soma, p) => soma + p.kcal, 0) || 1;
    return partes.map((p) => ({ ...p, parte: p.kcal / total }));
};
