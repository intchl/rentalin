<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    use HasFactory;

    protected $fillable = [
        'brand',
        'model',
        'license_plate',
        'rental_rate_per_day',
        'status',
        'image',
    ];

    public function getImageAttribute($value)
    {
        // 1. Jika di database ada nama file foto tersimpan, gunakan itu
        if (!empty($value)) {
            return $value;
        }

        // 2. Fallback mapping default sesuai model mobil
        $map = [
            'Brio'        => 'brio.png',
            'Ayla'        => 'ayla.png',
            'Agya'        => 'agya.png',
            'Calya'       => 'calya.png',
            'Sigra'       => 'sigra.png',
            'Avanza Old'  => 'avanza-old.png',
            'Avanza New'  => 'avanza-new.png',
            'Xpander'     => 'xpander.png',
            'Innova'      => 'innova.png',
            'Fortuner'    => 'fortuner.png',
            'Pajero'      => 'pajero.png',
            'HiAce'       => 'hiace.png',
        ];

        return $map[$this->model] ?? 'hero-car.png';
    }

    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }
}
