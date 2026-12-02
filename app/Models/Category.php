<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = [
        'event_id', 'name', 'title', 'distance_km', 'price', 'quota',
        'bib_start', 'start_time', 'theme', 'route', 'route_path',
    ];

    protected function casts(): array
    {
        return [
            'distance_km' => 'float',
            'price' => 'integer',
            'quota' => 'integer',
            'bib_start' => 'integer',
            'route' => 'array',
            'route_path' => 'array',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(RaceEvent::class, 'event_id');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    /** Tambahkan kolom "taken" = jumlah slot terpakai (selain yang dibatalkan). */
    public function scopeWithTaken(Builder $query): Builder
    {
        return $query->withCount([
            'registrations as taken' => fn ($q) => $q->where('status', '!=', 'cancelled'),
        ]);
    }

    public function takenCount(): int
    {
        return $this->taken ?? $this->registrations()->where('status', '!=', 'cancelled')->count();
    }

    public function remaining(): int
    {
        return max(0, $this->quota - $this->takenCount());
    }

    public function fillPercent(): int
    {
        return $this->quota ? min(100, (int) round($this->takenCount() / $this->quota * 100)) : 0;
    }

    public function priceLabel(): string
    {
        return 'Rp '.number_format($this->price, 0, ',', '.');
    }

    public function startTimeLabel(): string
    {
        return $this->start_time ? substr($this->start_time, 0, 5).' WIB' : '-';
    }

    public function hexColor(): string
    {
        return $this->theme === 'orange' ? '#FF6B2C' : '#D4FF3F';
    }

    public function distanceLabel(): string
    {
        return rtrim(rtrim(number_format($this->distance_km, 1, ',', '.'), '0'), ',').' km';
    }

    public function levelLabel(): string
    {
        return $this->distance_km > 15 ? 'Menengah' : 'Pemula';
    }

    public function cutoffLabel(): string
    {
        return $this->distance_km > 15 ? '3,5 jam' : '1,5 jam';
    }

    /** Kelas Tailwind untuk aksen warna kategori. */
    public function accent(): array
    {
        return $this->theme === 'orange'
            ? ['bg' => 'bg-flame', 'text' => 'text-flame', 'soft' => 'bg-flame/10', 'ring' => 'ring-flame/30']
            : ['bg' => 'bg-volt', 'text' => 'text-lime-700', 'soft' => 'bg-volt/20', 'ring' => 'ring-lime-400/40'];
    }
}
