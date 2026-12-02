<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Registration extends Model
{
    public const STATUSES = [
        'pending' => 'Belum bayar',
        'waiting' => 'Menunggu verifikasi',
        'paid' => 'Lunas',
        'rejected' => 'Bukti ditolak',
        'cancelled' => 'Dibatalkan',
    ];

    public const JERSEY_SIZES = ['XS', 'S', 'M', 'L', 'XL', 'XXL'];

    protected $fillable = [
        'code', 'category_id', 'participant_id', 'full_name', 'email', 'phone', 'gender',
        'birth_date', 'jersey_size', 'emergency_name', 'emergency_phone',
        'unique_code', 'status', 'bib_number', 'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'paid_at' => 'datetime',
            'bib_number' => 'integer',
            'unique_code' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function participant(): BelongsTo
    {
        return $this->belongsTo(Participant::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class)->select(Payment::LIGHT_COLUMNS)->latest();
    }

    public function result(): HasOne
    {
        return $this->hasOne(Result::class);
    }

    /** Kode unik tanpa huruf/angka yang mirip (O/0, I/1). */
    public static function generateCode(): string
    {
        $alphabet = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

        do {
            $code = 'SCR-';
            for ($i = 0; $i < 6; $i++) {
                $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
            }
        } while (static::where('code', $code)->exists());

        return $code;
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function statusClasses(): string
    {
        return match ($this->status) {
            'paid' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
            'waiting' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
            'rejected' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
            'cancelled' => 'bg-slate-100 text-slate-500 ring-slate-500/20',
            default => 'bg-sky-50 text-sky-700 ring-sky-600/20',
        };
    }

    /** Total bayar = harga kategori + kode unik, supaya mudah dicocokkan dengan mutasi. */
    public function totalAmount(): int
    {
        return $this->category->price + $this->unique_code;
    }

    public function totalLabel(): string
    {
        return 'Rp '.number_format($this->totalAmount(), 0, ',', '.');
    }

    public function paymentDeadline(): \Illuminate\Support\Carbon
    {
        return $this->created_at->copy()->addHours(config('race.payment_hours'));
    }

    /** Batasi ke event tertentu (default: event yang sedang berjalan). */
    public function scopeForEvent($query, ?RaceEvent $event = null)
    {
        $event ??= RaceEvent::current();

        return $query->whereIn('category_id', $event?->categoryIds() ?? []);
    }

    /** Pendaftar belum bayar yang sudah lewat batas waktu. */
    public function scopeOverdue($query)
    {
        return $query->forEvent()->where('status', 'pending')
            ->where('created_at', '<', now()->subHours(config('race.payment_hours')));
    }

        /** Samakan format nomor HP: 0812.. / +62812.. / 62812.. menjadi 62812.. */
    public static function normalizePhone(?string $phone): string
    {
        $digits = preg_replace('/\D/', '', (string) $phone);

        return str_starts_with($digits, '0') ? '62'.substr($digits, 1) : $digits;
    }

    /** Link WhatsApp untuk mengirim kode + link status ke nomor peserta sendiri. */
    public function whatsappLink(): string
    {
        $text = "Pendaftaran {$this->category->event->name}\n"
            ."Kode: {$this->code}\n"
            ."Kategori: {$this->category->name} {$this->category->title}\n"
            .'Cek status & nomor BIB: '.route('registration.status', $this->code);

        return 'https://wa.me/'.self::normalizePhone($this->phone).'?text='.rawurlencode($text);
    }
    
    public function canUploadProof(): bool
    {
        return in_array($this->status, ['pending', 'rejected'], true);
    }

    public function genderLabel(): string
    {
        return $this->gender === 'P' ? 'Perempuan' : 'Laki-laki';
    }
}
