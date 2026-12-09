<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TelegramSubscriber extends Model
{
    protected $fillable = [
        'chat_id', 'username', 'first_name', 'is_active', 'kolam_id',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /** Kolam yang dipegang petani ini (sekarang 1 petani = 1 kolam) */
    public function kolam()
    {
        return $this->belongsTo(Kolam::class);
    }

    /** @deprecated peninggalan skema lama (many-to-many), dibiarkan untuk kompatibilitas migration lama */
    public function kolams()
    {
        return $this->belongsToMany(Kolam::class, 'kolam_telegram_subscriber');
    }
}
