@extends('layouts.app')

@section('title', 'Cek Status Pendaftaran')

@section('content')
    <div class="mx-auto grid max-w-6xl gap-10 px-5 pt-16 lg:grid-cols-2 lg:items-center">
        <div>
            <p class="hand rotate-[-3deg] text-3xl">Sudah daftar?</p>
            <h1 class="display mt-4 text-5xl sm:text-7xl">Cek status<br><span class="text-volt">pendaftaranmu.</span></h1>
            <p class="mt-5 max-w-md text-lg text-white/60">Masukkan kode yang kamu dapat setelah mendaftar untuk melihat status pembayaran dan nomor BIB.</p>
        </div>

        <div class="space-y-6">
        <form method="POST" action="{{ route('registration.lookup') }}" class="glass p-6 sm:p-8">
            @csrf
            <label for="code" class="label-d">Kode pendaftaran</label>
            <div class="mt-2 flex overflow-hidden rounded-2xl border border-white/10 bg-white/5 focus-within:border-volt">
                <span class="grid place-items-center bg-white/5 px-4 font-mono text-lg font-bold text-white/40">SCR-</span>
                <input id="code" name="code" value="{{ old('code') }}" maxlength="10" placeholder="7KQ2MX" autofocus
                       class="w-full border-0 bg-transparent px-4 py-4 font-mono text-2xl font-bold uppercase tracking-[0.3em] text-white placeholder:text-white/20 focus:ring-0">
            </div>
            @error('code')<p class="mt-2 text-sm text-rose-300">{{ $message }}</p>@enderror
            <button class="btn-volt mt-6 w-full">Cek sekarang</button>
            <p class="mt-5 text-sm text-white/50">
                Lupa kode? Hubungi panitia di WhatsApp {{ config('race.contact.whatsapp') }}
                @if (\App\Models\Participant::googleEnabled())
                    atau <a href="{{ route('my.registrations') }}" class="font-semibold text-volt underline">masuk dengan Google</a> untuk melihat semua pendaftaranmu.
                @endif
            </p>
               </form>

        {{-- Lupa kode: cari dengan email + nomor HP --}}
        <form method="POST" action="{{ route('registration.lookup.contact') }}" class="glass p-6 sm:p-8">
            @csrf
            <p class="font-bold">Lupa kode pendaftaran?</p>
            <p class="mt-1 text-sm text-white/50">Masukkan email dan nomor HP yang kamu pakai saat mendaftar.</p>
            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="label-d" for="lookup_email">Email</label>
                    <input id="lookup_email" type="email" name="email" value="{{ old('email') }}" class="field-d" placeholder="nama@email.com" required>
                </div>
                <div>
                    <label class="label-d" for="lookup_phone">Nomor HP</label>
                    <input id="lookup_phone" name="phone" value="{{ old('phone') }}" class="field-d" placeholder="081234567890" required>
                </div>
            </div>
            @error('contact')<p class="mt-2 text-sm text-rose-300">{{ $message }}</p>@enderror
            @error('email')<p class="mt-2 text-sm text-rose-300">{{ $message }}</p>@enderror
            <button class="btn-glass mt-5 w-full">Cari pendaftaranku</button>
        </form>
        </div>
    </div>
@endsection