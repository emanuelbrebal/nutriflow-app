<?php

namespace App\Http\Controllers;

use App\Models\Foods;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FoodController extends Controller
{
    private const LIMIT = 15;

    /** Busca por nome (autenticado). Devolve só os campos necessários, no máximo 15. */
    public function search(Request $request): JsonResponse
    {
        $term = trim((string) $request->query('q', ''));

        $query = Foods::query()->select(['id', 'name', 'calories', 'carbos', 'fats', 'proteins'])->orderBy('name')->limit(self::LIMIT);

        if ($term !== '') {
            $escaped = addcslashes(mb_strtolower($term), '\\%_');
            $query->whereRaw("LOWER(name) LIKE ? ESCAPE '\\'", ["%{$escaped}%"]);
        }

        return response()->json($query->get());
    }
}
