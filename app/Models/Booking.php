<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = [
    'user_id',
    'schedule_id',
    'nomor_kursi',
    'total_harga',
    'status',
    'bukti_bayar'
];
    public function user()
{
    return $this->belongsTo(User::class);
}

public function schedule()
{
    return $this->belongsTo(Schedule::class);
}
}
