<?php

namespace App\Models;

use App\Enums\LinkRequestStatusEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LinkRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'nutritionist_id',
        'patient_id',
        'status',
        'expires_at',
        'responded_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => LinkRequestStatusEnum::class,
            'expires_at' => 'datetime',
            'responded_at' => 'datetime',
        ];
    }

    public function nutritionist()
    {
        return $this->belongsTo(Nutritionist::class);
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    /** Pendente e ainda dentro da validade. */
    public function scopeOpen($query)
    {
        return $query->where('status', LinkRequestStatusEnum::Pending->value)->where('expires_at', '>', now());
    }

    public function isOpen(): bool
    {
        return $this->status === LinkRequestStatusEnum::Pending && $this->expires_at->isFuture();
    }
}
