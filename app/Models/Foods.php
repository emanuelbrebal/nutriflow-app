<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Foods extends Model
{
    use HasFactory;

    protected $table = 'foods';

    protected $fillable = [
        'name',
        'photo_path',
        'calories',
        'carbos',
        'fats',
        'proteins',
        'source',
    ];

    public function meals()
    {
        return $this->belongsToMany(Meals::class, 'meals_foods', 'food_id', 'meal_id')
            ->using(MealFoods::class)
            ->withPivot(['quantity', 'unit'])
            ->withTimestamps();
    }
}
