<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Count extends Model
{
    use HasFactory;

    protected $fillable = [
        'bin_15min_id', 'camera_id',
        'motorcycle_tuk_tuk', 'sedan_pickup_suv', 'van',
        'minibus_bus', 'truck6_truck10_trailer'
    ];

    public function camera()
    {
        return $this->belongsTo(Camera::class, 'camera_id');
    }

    public function bin15min()
    {
        return $this->belongsTo(Bin15Min::class, 'bin_15min_id');
    }
}
