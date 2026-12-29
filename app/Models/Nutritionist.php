<?php

namespace App\Models;

use App\Enums\NutritionistSpecialtyEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Nutritionist extends Model
{
    use HasFactory;

    protected $table = 'nutritionists';

    protected $fillable = [
        'user_id',
        'crn',
        'specialty',
    ];

    protected function casts(): array
    {
        return [
            'specialty' => NutritionistSpecialtyEnum::class,
        ];
    }

    protected $appends = [
        'specialty_label',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function patients()
    {
        return $this->hasMany(Patient::class, 'linked_nutritionist');
    }

    public function physicalEvaluations()
    {
        return $this->hasMany(PhysicalEvaluations::class);
    }

    public function linkRequests()
    {
        return $this->hasMany(LinkRequest::class);
    }

    public function protocols()
    {
        return $this->hasMany(Protocols::class);
    }

    public function getSpecialtyLabelAttribute()
    {
        return $this->specialty->getLabel();
    }
}
