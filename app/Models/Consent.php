<?php

namespace App\Models;

use App\Enums\ConsentTypeEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consent extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'version',
        'accepted_at',
        'revoked_at',
    ];

    protected function casts(): array
    {
        return [
            'type' => ConsentTypeEnum::class,
            'accepted_at' => 'datetime',
            'revoked_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeActive($query)
    {
        return $query->whereNull('revoked_at');
    }
}
