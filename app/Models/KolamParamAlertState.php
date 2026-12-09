<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KolamParamAlertState extends Model
{
    protected $fillable = [
        'kolam_id', 'param_key', 'detected_at', 'last_notified_at',
    ];

    protected $casts = [
        'detected_at' => 'datetime',
        'last_notified_at' => 'datetime',
    ];

    public function kolam()
    {
        return $this->belongsTo(Kolam::class);
    }
}
