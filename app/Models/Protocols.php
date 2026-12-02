<?php

namespace App\Models;

use App\Enums\ObjectivesEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Protocols extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'nutritionist_id',
        'title',
        'start_date',
        'end_date',
        'objective',
        'message',
        'is_active',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'objective' => ObjectivesEnum::class,
        'is_active' => 'boolean',
    ];

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function nutritionist()
    {
        return $this->belongsTo(Nutritionist::class);
    }

    public function meals()
    {
        return $this->hasMany(Meals::class, 'protocol_id')->orderBy('order');
    }
}
