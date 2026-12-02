<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Participant extends Model
{
    protected $fillable = ['google_id', 'name', 'email', 'avatar'];

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class)->latest();
    }

    /** Peserta yang sedang login (disimpan di session), atau null. */
    public static function current(): ?self
    {
        $request = request();
        if ($request->attributes->has('participant')) {
            return $request->attributes->get('participant');
        }

        $id = $request->hasSession() ? $request->session()->get('participant_id') : null;
        $participant = $id ? static::find($id) : null;
        $request->attributes->set('participant', $participant);

        return $participant;
    }

    public static function googleEnabled(): bool
    {
        return filled(config('services.google.client_id')) && filled(config('services.google.client_secret'));
    }

    public function initials(): string
    {
        return strtoupper(mb_substr($this->name, 0, 1));
    }
}
