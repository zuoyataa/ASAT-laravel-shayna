<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Transaction;

class Location extends Model
{
    use HasFactory;

    protected $fillable = [
        'location_name',
        'max_motorcycle',
        'max_car',
        'max_other',
        'available_motorcycle',
        'available_car',
        'available_other',
    ];

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'id_lokasi');
    }

    public function getOccupiedMotorcycleAttribute(): int
    {
        return $this->max_motorcycle - $this->available_motorcycle;
    }

    public function getOccupiedCarAttribute(): int
    {
        return $this->max_car - $this->available_car;
    }

    public function getOccupiedOtherAttribute(): int
    {
        return $this->max_other - $this->available_other;
    }
}
