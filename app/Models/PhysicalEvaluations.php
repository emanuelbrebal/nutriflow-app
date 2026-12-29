<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PhysicalEvaluations extends Model
{
    use HasFactory;

    protected $table = 'physical_evaluations';

    protected $fillable = [
        'patient_id',
        'nutritionist_id',
        'is_previous',
        'evaluation_date',
        'weight_kg',
        'height_cm',
        'observations',
    ];

    protected $casts = [
        'is_previous' => 'boolean',
        'evaluation_date' => 'date',
        'weight_kg' => 'float',
        'height_cm' => 'float',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function nutritionist()
    {
        return $this->belongsTo(Nutritionist::class);
    }

    public function result()
    {
        return $this->hasOne(Results::class, 'physical_evaluation_id');
    }

    public function circumferences()
    {
        return $this->hasOne(Circumferences::class, 'physical_evaluation_id');
    }

    public function skinFolds()
    {
        return $this->hasOne(SkinFolds::class, 'physical_evaluation_id');
    }
}
