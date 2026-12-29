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

export const fmtMacro = (value: number, digits = 1): string => value.toFixed(digits);
