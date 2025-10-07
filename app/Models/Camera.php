<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Camera extends Model
{
    use HasFactory;

    protected $primaryKey = 'camera_id';
    protected $fillable = ['name', 'source_path', 'roi_json'];
    protected $casts = ['roi_json' => 'array'];

    public function detections()
    {
        return $this->hasMany(Detection::class, 'camera_id');
    }

    public function counts()
    {
        return $this->hasMany(Count::class, 'camera_id');
    }
}

