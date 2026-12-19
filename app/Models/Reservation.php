<?php

namespace App\Models;
use App\Enums\ReservationStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Reservation extends Model
{
    protected $casts = [
        'user_id' => 'integer',
        'product_id' => 'integer',
        'status' => ReservationStatus::class,
        'expires_at' => 'immutable_datetime',
    ];
    protected $fillable = [
        'user_id',
        'quantity',
        'expires_at',
        'status',
    ];
    public function scopeActive(Builder $query): void
    {
        $query->where('status', ReservationStatus::Pending)->where('expires_at', '>', now());
    }
}
