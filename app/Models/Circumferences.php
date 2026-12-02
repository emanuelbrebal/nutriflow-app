<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Circumferences extends Model
{
    use HasFactory;

    protected $table = 'circumferences';

    protected $fillable = [
        'physical_evaluation_id',
        'circ_neck_cm',
        'circ_chest_cm',
        'circ_waist_cm',
        'circ_abdomen_cm',
        'circ_hip_cm',
        'circ_arm_cm',
        'circ_thigh_cm',
        'circ_calf_cm',
    ];

    public function physicalEvaluation()
    {
        return $this->belongsTo(PhysicalEvaluations::class, 'physical_evaluation_id');
    }
}
