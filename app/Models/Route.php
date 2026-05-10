<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Route extends Model
{
    protected $fillable = [
    'kota_asal',
    'kota_tujuan',
    'jarak_km',
    'harga'
];
    public function schedules()
{
    return $this->hasMany(Schedule::class);
}
}
