<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    protected $table = 'patients';

    protected $fillable = [
        'user_id',
        'linked_nutritionist',
        'birth_date',
        'height',
        'weight',
        'biological_sex',
        'activity_level',
        'main_objective',
    ];

    protected $casts = [
        'birth_date' => 'date',
    ];

    /** Pacientes vinculados ao nutricionista informado. */
    public function scopeLinkedTo($query, Nutritionist $nutritionist)
    {
        return $query->where('linked_nutritionist', $nutritionist->id);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function nutritionist()
    {
        return $this->belongsTo(Nutritionist::class, 'linked_nutritionist');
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

    public function activeProtocol()
    {
        return $this->hasOne(Protocols::class)->where('is_active', true);
    }
}
