<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bin15Min extends Model
{
    use HasFactory;

    protected $table = 'bins_15min';
    protected $primaryKey = 'bin_15min_id';
    protected $fillable = ['start_ts', 'end_ts'];

    public function detections()
    {
        return $this->hasMany(Detection::class, 'bin_15min_id');
    }

    public function counts()
    {
        return $this->hasMany(Count::class, 'bin_15min_id');
    }
}
