<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kolam extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode', 'nama', 'device_id',
        'ph', 'suhu', 'cahaya', 'kekeruhan', 'tds', 'biomassa',
        'prediksi_panen', 'prediksi_biomassa',
    ];

    protected $casts = [
        'ph' => 'float',
        'suhu' => 'float',
        'cahaya' => 'float',
        'kekeruhan' => 'float',
        'tds' => 'float',
        'biomassa' => 'float',
        'prediksi_biomassa' => 'array',
    ];

    /** Rentang ideal parameter utama (dipakai untuk menentukan status) */
    public const RANGES = [
        'ph' => [8, 11],
        'suhu' => [20, 30],
        'cahaya' => [1000, 3500],
        'kekeruhan' => [0, 20],
        'tds' => [1000, 1600],
    ];

    /** Parameter inti yang menentukan status Optimal/Perhatian sebuah kolam */
    public const CORE_PARAMETERS = ['ph', 'suhu', 'cahaya', 'kekeruhan', 'tds'];

    public function sensorReadings()
    {
        return $this->hasMany(SensorReading::class);
    }

    public function telegramSubscribers()
    {
        return $this->hasMany(TelegramSubscriber::class);
    }

    public function alertAcknowledgement()
    {
        return $this->hasOne(KolamAlertAcknowledgement::class);
    }

    /** Status satu parameter: OPTIMAL / PERHATIAN / STABIL (tanpa rentang acuan) */
    public function statusParameter(string $key): string
    {
        if (!isset(self::RANGES[$key])) {
            return 'STABIL';
        }

        [$min, $max] = self::RANGES[$key];
        $value = $this->{$key};

        return ($value >= $min && $value <= $max) ? 'OPTIMAL' : 'PERHATIAN';
    }

    /** Parameter utama yang sedang menyimpang dari rentang ideal */
    public function problems(): array
    {
        $problems = [];
        foreach (self::CORE_PARAMETERS as $key) {
            if ($this->statusParameter($key) === 'PERHATIAN') {
                $problems[] = $key;
            }
        }
        return $problems;
    }

    /** Status keseluruhan kolam: Optimal / Perhatian */
    public function status(): string
    {
        return count($this->problems()) ? 'Perhatian' : 'Optimal';
    }

    public function isOptimal(): bool
    {
        return $this->status() === 'Optimal';
    }
}
