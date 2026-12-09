<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SensorReading extends Model
{
    use HasFactory;

    protected $fillable = [
        'kolam_id', 'ph', 'suhu', 'cahaya', 'kekeruhan', 'tds', 'biomassa', 'sumber', 'recorded_at',
    ];

    protected $casts = [
        'ph' => 'float',
        'suhu' => 'float',
        'cahaya' => 'float',
        'kekeruhan' => 'float',
        'tds' => 'float',
        'biomassa' => 'float',
        'recorded_at' => 'datetime',
    ];

    public function kolam()
    {
        return $this->belongsTo(Kolam::class);
    }
}
