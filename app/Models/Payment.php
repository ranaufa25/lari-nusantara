<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'registration_id', 'amount', 'method', 'bank_name', 'account_name',
        'proof_name', 'proof_mime', 'proof_data', 'status', 'verified_by', 'verified_at', 'note',
    ];

    /** Kolom tanpa isi file, supaya daftar pembayaran tetap ringan. */
    public const LIGHT_COLUMNS = [
        'id', 'registration_id', 'amount', 'method', 'bank_name', 'account_name', 'proof_name',
        'proof_mime', 'status', 'verified_by', 'verified_at', 'note', 'created_at', 'updated_at',
    ];

    protected $hidden = ['proof_data'];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'verified_at' => 'datetime',
        ];
    }

    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function methodLabel(): string
    {
        return $this->method === 'transfer' ? 'Transfer bank' : 'QRIS';
    }

    public function isPdf(): bool
    {
        return $this->proof_mime === 'application/pdf';
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            default => 'Menunggu',
        };
    }

    public function statusClasses(): string
    {
        return match ($this->status) {
            'approved' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
            'rejected' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
            default => 'bg-amber-50 text-amber-700 ring-amber-600/20',
        };
    }
}
