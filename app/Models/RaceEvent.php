<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RaceEvent extends Model
{
    protected $table = 'events';

    protected $fillable = [
        'name', 'slug', 'location', 'event_date',
        'registration_open', 'registration_close', 'description',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'registration_open' => 'datetime',
            'registration_close' => 'datetime',
        ];
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class, 'event_id')->orderBy('distance_km');
    }

    public function categoryIds(): array
    {
        return $this->categories()->pluck('id')->all();
    }

    public function year(): string
    {
        return $this->event_date->format('Y');
    }

    public static function current(): ?self
    {
        return static::orderByDesc('event_date')->first();
    }

    public function isRegistrationOpen(): bool
    {
        $now = now();

        return (! $this->registration_open || $now->gte($this->registration_open))
            && (! $this->registration_close || $now->lte($this->registration_close));
    }
}
