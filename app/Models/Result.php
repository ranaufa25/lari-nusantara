<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Result extends Model
{
    protected $fillable = ['registration_id', 'finish_seconds'];

    protected function casts(): array
    {
        return ['finish_seconds' => 'integer'];
    }

    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class);
    }

    /** "00:42:15" atau "42:15" menjadi detik. Null kalau format salah. */
    public static function parseTime(?string $value): ?int
    {
        $value = trim((string) $value);
        if (! preg_match('/^(?:(\d{1,2}):)?([0-5]?\d):([0-5]\d)$/', $value, $m)) {
            return null;
        }

        return ((int) ($m[1] ?: 0)) * 3600 + ((int) $m[2]) * 60 + (int) $m[3];
    }

    public static function formatSeconds(int $seconds): string
    {
        return sprintf('%02d:%02d:%02d', intdiv($seconds, 3600), intdiv($seconds % 3600, 60), $seconds % 60);
    }

    public function finishTime(): string
    {
        return self::formatSeconds($this->finish_seconds);
    }

    /** Pace rata-rata, contoh "5:32 /km". */
    public function pace(float $distanceKm): string
    {
        $perKm = (int) round($this->finish_seconds / max($distanceKm, 0.1));

        return sprintf('%d:%02d /km', intdiv($perKm, 60), $perKm % 60);
    }
}
