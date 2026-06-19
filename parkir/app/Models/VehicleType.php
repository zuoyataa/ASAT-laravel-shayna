<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Transaction;

class VehicleType extends Model
{
    use HasFactory;

    protected $fillable = [
        'jenis',
        'perjam_pertama',
        'perjam_berikutnya',
        'max_perhari',
    ];

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'id_jenis');
    }
}
