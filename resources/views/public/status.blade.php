@extends('layouts.app')

@section('title', 'Status '.$registration->code)

@section('inline-flash', '1')

@php
    $cat = $registration->category;
    $event = $cat->event;
    $last = $registration->payments->first();
    $lime = $cat->theme !== 'orange';
    $step = match ($registration->status) {
        'pending', 'rejected' => 2,
        'waiting' => 3,
        'paid' => 4,
        default => 1,
    };
@endphp

@section('content')
    <div class="mx-auto max-w-6xl px-5 pt-10">
        <p class="text-sm font-semibold text-white/50">Kode pendaftaran</p>
        <div class="mt-2 flex flex-wrap items-center gap-4">
            <h1 class="font-mono text-4xl font-bold tracking-wider sm:text-5xl">{{ $registration->code }}</h1>
            <span class="tag {{ $registration->statusClasses() }}">{{ $registration->statusLabel() }}</span>
        </div>
        <div class="mt-4 flex flex-wrap items-center gap-3">
            <a href="{{ $registration->whatsappLink() }}" target="_blank" rel="noopener" class="btn-glass">
                <svg class="h-4 w-4 text-[#25D366]" viewBox="0 0 24 24" fill="currentColor"><path d="M17.5 14.4c-.3-.1-1.8-.9-2-1-.3-.1-.5-.1-.7.1-.2.3-.8 1-.9 1.2-.2.2-.3.2-.6.1-.3-.1-1.3-.5-2.4-1.5-.9-.8-1.5-1.8-1.7-2.1-.2-.3 0-.5.1-.6l.4-.5c.1-.2.2-.3.3-.5.1-.2 0-.4 0-.5l-.9-2.2c-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.5.1-.8.4-.3.3-1 1-1 2.5s1.1 2.9 1.2 3.1c.1.2 2.1 3.2 5.1 4.5.7.3 1.3.5 1.7.6.7.2 1.4.2 1.9.1.6-.1 1.8-.7 2-1.4.2-.7.2-1.3.2-1.4-.1-.1-.3-.2-.6-.3zM12 2a10 10 0 00-8.6 15.1L2 22l5-1.3A10 10 0 1012 2z"/></svg>
                Simpan ke WhatsApp
            </a>
            <p class="text-sm text-white/40">Kirim kode dan link halaman ini ke WhatsApp-mu supaya tidak hilang.</p>
        </div>

        @if ($registration->status !== 'cancelled')
            <ol class="mt-8 grid grid-cols-4 gap-2">
                @foreach (['Daftar', 'Bayar', 'Verifikasi', 'BIB terbit'] as $i => $label)
                    <li>
                        <div class="h-1.5 rounded-full {{ $i + 1 <= $step ? 'bg-volt' : 'bg-white/10' }}"></div>
                        <p class="mt-2 text-xs font-semibold {{ $i + 1 <= $step ? 'text-white' : 'text-white/40' }}">{{ $label }}</p>
                    </li>
                @endforeach
            </ol>
        @endif
    </div>

    <div class="mx-auto mt-10 max-w-6xl px-5">
        @include('partials.flash', ['dark' => true])

        <div class="grid gap-8 lg:grid-cols-2">
            <div class="space-y-6">
                @if ($registration->status === 'paid')
                    <div class="relative pt-4">
                        <p class="hand absolute -top-2 right-4 z-10 rotate-6 text-3xl">Siap lari!</p>
                        <div class="bib-holes relative rotate-[-1.5deg] rounded-[2rem] bg-white p-7 pt-9 text-ink shadow-2xl">
                            <div class="flex items-center justify-between text-xs font-bold uppercase tracking-wider text-slate-500">
                                <span>{{ $event->name }}</span>
                                <span class="rounded-full px-2.5 py-1 text-ink {{ $lime ? 'bg-volt' : 'bg-flame text-white' }}">{{ $cat->name }} {{ $cat->title }}</span>
                            </div>
                            <p class="mt-4 text-center font-mono text-[6rem] font-bold leading-none tracking-tight">{{ $registration->bib_number }}</p>
                            <p class="mt-3 text-center text-2xl font-extrabold uppercase">{{ $registration->full_name }}</p>
                            <div class="mt-6 grid grid-cols-2 divide-x divide-slate-200 rounded-2xl bg-slate-100 py-3 text-center">
                                <div>
                                    <p class="text-xs text-slate-500">Jersey</p>
                                    <p class="font-extrabold">{{ $registration->jersey_size }}</p>
                                </div>
                                <div>
                                    <p class="text-xs text-slate-500">Finish</p>
                                    <p class="font-mono font-bold">{{ $registration->result?->finishTime() ?? '--:--:--' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="glass p-6 sm:p-8">
                    <h2 class="text-lg font-bold">Data pendaftaran</h2>
                    <dl class="mt-4 divide-y divide-white/10 text-[15px]">
                        @foreach ([
                            'Nama' => $registration->full_name,
                            'Kategori' => $cat->name.' '.$cat->title,
                            'Total bayar' => $registration->totalLabel(),
                            'Email' => $registration->email,
                            'Ukuran jersey' => $registration->jersey_size,
                            'Tanggal daftar' => $registration->created_at->translatedFormat('d M Y, H:i'),
                        ] as $k => $v)
                            <div class="flex justify-between gap-4 py-3">
                                <dt class="text-white/50">{{ $k }}</dt>
                                <dd class="text-right font-semibold">{{ $v }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
            </div>

            <div class="space-y-6">
                @if ($registration->status === 'cancelled')
                    <div class="glass p-8">
                        <h2 class="text-2xl font-bold">Pendaftaran dibatalkan</h2>
                        <p class="mt-2 text-white/60">Hubungi panitia jika menurutmu ini keliru.</p>
                    </div>
                @elseif ($registration->status === 'paid')
                    <div class="rounded-[2rem] bg-volt p-8 text-ink">
                        <p class="font-hand text-3xl font-bold text-ink/60">Yeay!</p>
                        <h2 class="display mt-1 text-4xl">Kamu resmi terdaftar.</h2>
                        <p class="mt-3 leading-relaxed text-ink/70">Ambil race pack (jersey, BIB, timing chip) H-2 di lokasi yang diumumkan lewat email. Bawa kartu identitas dan tunjukkan halaman ini.</p>
                    </div>
                @elseif ($registration->status === 'waiting')
                    <div class="glass p-8">
                        <div class="grid h-12 w-12 place-items-center rounded-full bg-amber-400/15 text-amber-300">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <h2 class="mt-4 text-2xl font-bold">Bukti sedang dicek</h2>
                        <p class="mt-2 text-white/60">Panitia memverifikasi maksimal 1x24 jam. Muat ulang halaman ini untuk melihat status terbaru.</p>
                    </div>
                @endif

                @if ($registration->canUploadProof())
                    <div class="glass p-8">
                        @if ($registration->status === 'rejected' && $last?->note)
                            <div class="mb-5 rounded-2xl border border-rose-400/30 bg-rose-500/10 p-4 text-sm text-rose-200">
                                <p class="font-semibold">Bukti sebelumnya ditolak</p>
                                <p class="mt-0.5">{{ $last->note }}</p>
                            </div>
                        @endif
                        <p class="text-sm text-white/50">{{ $registration->status === 'rejected' ? 'Unggah ulang bukti pembayaran' : 'Menunggu pembayaran' }}</p>
                        <p class="display mt-2 text-5xl">{{ $registration->totalLabel() }}</p>
                        <p class="mt-1 text-sm text-white/50">{{ $cat->priceLabel() }} + kode unik {{ $registration->unique_code }}</p>
                        @if ($registration->status === 'pending')
                            <p class="mt-4 rounded-xl bg-amber-400/10 px-4 py-2.5 text-sm font-medium text-amber-200">Batas bayar {{ $registration->paymentDeadline()->translatedFormat('d M Y, H:i') }} WIB</p>
                        @endif
                        <a href="{{ route('registration.payment', $registration->code) }}" class="btn-volt mt-6 w-full">Bayar dengan QRIS / transfer</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection