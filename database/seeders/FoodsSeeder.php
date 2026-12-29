<?php

namespace Database\Seeders;

use App\Models\Foods;
use Illuminate\Database\Seeder;

/**
 * Alimentos básicos brasileiros, por 100 g de parte comestível.
 *
 * Fonte: TACO, Tabela Brasileira de Composição de Alimentos (NEPA/UNICAMP), Tabela 1.
 * Os valores abaixo foram conferidos na edição "versão 2, 2ª edição" (2006), disponível em
 * https://www.nescon.medicina.ufmg.br/biblioteca/imagem/1549.pdf. A 4ª edição (2011) revisou alguns
 * itens; confira antes de qualquer uso clínico. Os nomes seguem a grafia impressa na tabela.
 * "Tr" (traço) foi gravado como 0. Itens sem valor na fonte consultada (ex.: leite de vaca integral)
 * ficam de fora de propósito.
 *
 * Colunas: nome, kcal, proteínas (g), lipídeos (g), carboidratos (g).
 * Idempotente: usa updateOrCreate por (name, source).
 */
class FoodsSeeder extends Seeder
{
    public const SOURCE = 'TACO';

    /** @var list<array{0: string, 1: int|float, 2: int|float, 3: int|float, 4: int|float}> */
    private const FOODS = [
        ['Arroz, integral, cozido', 124, 2.6, 1.0, 25.8],
        ['Arroz, tipo 1, cozido', 128, 2.5, 0.2, 28.1],
        ['Pão, trigo, francês', 300, 8.0, 3.1, 58.6],
        ['Pão, trigo, forma, integral', 253, 9.4, 3.7, 49.9],
        ['Aveia, flocos, crua', 394, 13.9, 8.5, 66.6],
        ['Farinha, de mandioca, crua', 361, 1.6, 0.3, 87.9],
        ['Biscoito, salgado, cream cracker', 432, 10.1, 14.4, 68.7],
        ['Pão, de queijo, assado', 363, 5.1, 24.6, 34.2],
        ['Milho, verde, enlatado, drenado', 98, 3.2, 2.4, 17.1],
        ['Feijão, carioca, cozido', 76, 4.8, 0.5, 13.6],
        ['Feijão, preto, cozido', 77, 4.5, 0.5, 14.0],
        ['Lentilha, cozida', 93, 6.3, 0.5, 16.3],
        ['Alface, crespa, crua', 11, 1.3, 0.2, 1.7],
        ['Tomate, com semente, cru', 15, 1.1, 0.2, 3.1],
        ['Cenoura, cozida', 30, 0.8, 0.2, 6.7],
        ['Cenoura, crua', 34, 1.3, 0.2, 7.7],
        ['Brócolis, cozido', 25, 2.1, 0.5, 4.4],
        ['Abóbora, cabotian, cozida', 48, 1.4, 0.7, 10.8],
        ['Batata, inglesa, cozida', 52, 1.2, 0, 11.9],
        ['Batata, doce, cozida', 77, 0.6, 0.1, 18.4],
        ['Mandioca, cozida', 125, 0.6, 0.3, 30.1],
        ['Beterraba, cozida', 32, 1.3, 0.1, 7.2],
        ['Couve, manteiga, refogada', 90, 1.7, 6.6, 8.7],
        ['Chuchu, cozido', 19, 0.4, 0, 4.8],
        ['Pepino, cru', 10, 0.9, 0, 2.0],
        ['Abacate, cru', 96, 1.2, 8.4, 6.0],
        ['Abacaxi, cru', 48, 0.9, 0.1, 12.3],
        ['Banana, prata, crua', 98, 1.3, 0.1, 26.0],
        ['Banana, nanica, crua', 92, 1.4, 0.1, 23.8],
        ['Laranja, pêra, crua', 37, 1.0, 0.1, 8.9],
        ['Mamão, Papaia, cru', 40, 0.5, 0.1, 10.4],
        ['Mamão, Formosa, cru', 45, 0.8, 0.1, 11.6],
        ['Manga, Haden, crua', 64, 0.4, 0.3, 16.7],
        ['Maçã, Fuji, crua', 56, 0.3, 0, 15.2],
        ['Melancia, crua', 33, 0.9, 0, 8.1],
        ['Morango, cru', 30, 0.9, 0.3, 6.8],
        ['Uva, Itália, crua', 53, 0.7, 0.2, 13.6],
        ['Mexerica, Rio, crua', 37, 0.7, 0.1, 9.3],
        ['Pêra, Williams, crua', 53, 0.6, 0.1, 14.0],
        ['Castanha-do-Brasil, crua', 643, 14.5, 63.5, 15.1],
        ['Iogurte, natural', 51, 4.1, 3.0, 1.9],
        ['Iogurte, natural, desnatado', 41, 3.8, 0.3, 5.8],
        ['Queijo, minas, frescal', 264, 17.4, 20.2, 3.2],
        ['Queijo, requeijão, cremoso', 257, 9.6, 23.4, 2.4],
        ['Manteiga, com sal', 726, 0.4, 82.4, 0.1],
        ['Azeite, de oliva, extra virgem', 884, 0, 100.0, 0],
        ['Óleo, de soja', 884, 0, 100.0, 0],
        ['Frango, peito, sem pele, grelhado', 159, 32.0, 2.5, 0],
        ['Frango, coxa, sem pele, cozida', 167, 26.9, 5.8, 0],
        ['Carne, bovina, patinho, sem gordura, grelhado', 219, 35.9, 7.3, 0],
        ['Carne, bovina, miolo de alcatra, sem gordura, grelhado', 241, 31.9, 11.6, 0],
        ['Carne, bovina, acém, moída, cozido', 212, 26.7, 10.9, 0],
        ['Carne, bovina, contra-filé, sem gordura, grelhado', 194, 35.9, 4.5, 0],
        ['Ovo, de galinha, inteiro, cozido/10minutos', 146, 13.3, 9.5, 0.6],
        ['Sardinha, assada', 164, 32.2, 3.0, 0],
        ['Atum, fresco, cru', 118, 25.7, 0.9, 0],
        ['Pescada, filé, cru', 107, 16.7, 4.0, 0],
        ['Peru, congelado, assado', 163, 26.2, 5.7, 0],
        ['Açúcar, refinado', 387, 0, 0, 99.5],
    ];

    public function run(): void
    {
        foreach (self::FOODS as [$name, $calories, $proteins, $fats, $carbos]) {
            Foods::updateOrCreate(
                ['name' => $name, 'source' => self::SOURCE],
                ['calories' => $calories, 'proteins' => $proteins, 'fats' => $fats, 'carbos' => $carbos],
            );
        }
    }
}
