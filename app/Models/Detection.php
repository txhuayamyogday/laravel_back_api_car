<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Detection extends Model
{
    use HasFactory;

    protected $fillable = [
        'ts', 'camera_id', 'bin_15min_id', 'track_id', 'vehicle_class',
        'conf', 'x1', 'y1', 'x2', 'y2', 'direction', 'lane', 'snapshot_path'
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
