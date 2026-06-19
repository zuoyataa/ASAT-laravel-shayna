<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Location;
use App\Models\VehicleType;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_lokasi',
        'no_tiket',
        'no_polisi',
        'id_jenis',
        'masuk',
        'keluar',
        'perjam_pertama',
        'perjam_berikutnya',
        'max_perhari',
        'total_jam',
        'total_bayar',
    ];

    protected $casts = [
        'masuk' => 'datetime',
        'keluar' => 'datetime',
    ];

    public function location()
    {
        return $this->belongsTo(Location::class, 'id_lokasi');
    }

    public function type()
    {
        return $this->belongsTo(VehicleType::class, 'id_jenis');
    }
}
