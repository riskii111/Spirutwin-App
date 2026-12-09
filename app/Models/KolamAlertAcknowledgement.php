<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KolamAlertAcknowledgement extends Model
{
    protected $fillable = ['kolam_id', 'acknowledged_by', 'acknowledged_at'];

    protected $casts = [
        'acknowledged_at' => 'datetime',
    ];

    public function kolam()
    {
        return $this->belongsTo(Kolam::class);
    }
}
