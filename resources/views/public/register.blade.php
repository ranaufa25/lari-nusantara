@extends('layouts.app')

@section('title', 'Daftar '.$category->name.' | '.$event->name)

@php
    $lime = $category->theme !== 'orange';
    $googleOn = \App\Models\Participant::googleEnabled();
@endphp

@section('content')
    <div class="mx-auto max-w-6xl px-5 pt-10">
        <a href="{{ route('home') }}#kategori" class="inline-flex items-center gap-2 text-sm font-semibold text-white/50 hover:text-white">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m6 6l-6-6 6-6"/></svg>
            Kembali
        </a>
        <div class="mt-5 flex flex-wrap items-end justify-between gap-4">
            <h1 class="display text-5xl sm:text-6xl">Daftar <span class="{{ $lime ? 'text-volt' : 'text-flame' }}">{{ $category->name }} {{ $category->title }}</span></h1>
            <p class="hand rotate-[-3deg] text-3xl">Tinggal sedikit lagi!</p>
        </div>
    </div>

    <div class="mx-auto mt-10 grid max-w-6xl gap-8 px-5 lg:grid-cols-[1fr_340px]">
        <form method="POST" action="{{ route('registration.store') }}" class="space-y-6">
            @csrf
            <input type="hidden" name="category_id" value="{{ $category->id }}">

            @error('category_id')
                <div class="rounded-2xl border border-rose-400/30 bg-rose-500/10 px-4 py-3 text-sm font-medium text-rose-300">{{ $message }}</div>
            @enderror

            @if ($me)
                <div class="glass flex items-center gap-3 p-4">
                    @if ($me->avatar)
                        <img src="{{ $me->avatar }}" alt="" referrerpolicy="no-referrer" class="h-10 w-10 rounded-full object-cover">
                    @endif
                    <p class="text-sm text-white/70">Masuk sebagai <b class="text-white">{{ $me->email }}</b>. Pendaftaran ini tersimpan di <a href="{{ route('my.registrations') }}" class="font-semibold text-volt underline">Pendaftaranku</a>.</p>
                </div>
            @elseif ($googleOn)
                <div class="glass flex flex-wrap items-center justify-between gap-3 p-4">
                    <p class="text-sm text-white/70">Punya akun Google? Masuk supaya nama dan email terisi otomatis.</p>
                    <a href="{{ route('auth.google') }}" class="inline-flex items-center gap-2 rounded-full bg-white px-4 py-2.5 text-sm font-bold text-ink hover:bg-white/90">
                        <svg class="h-4 w-4" viewBox="0 0 48 48"><path fill="#FFC107" d="M43.6 20.5H42V20H24v8h11.3C33.7 32.7 29.2 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.8 1.2 7.9 3.1l5.7-5.7C34 6.1 29.3 4 24 4 12.9 4 4 12.9 4 24s8.9 20 20 20 20-8.9 20-20c0-1.3-.1-2.4-.4-3.5z"/><path fill="#FF3D00" d="M6.3 14.7l6.6 4.8C14.7 15.1 19 12 24 12c3.1 0 5.8 1.2 7.9 3.1l5.7-5.7C34 6.1 29.3 4 24 4 16.3 4 9.7 8.3 6.3 14.7z"/><path fill="#4CAF50" d="M24 44c5.2 0 9.9-2 13.4-5.2l-6.2-5.2C29.2 35.1 26.7 36 24 36c-5.2 0-9.6-3.3-11.3-8l-6.5 5C9.5 39.6 16.2 44 24 44z"/><path fill="#1976D2" d="M43.6 20.5H42V20H24v8h11.3c-.8 2.2-2.2 4.2-4.1 5.6l6.2 5.2C37 39.2 44 34 44 24c0-1.3-.1-2.4-.4-3.5z"/></svg>
                        Masuk dengan Google
                    </a>
                </div>
            @endif

            {{-- Data diri --}}
            <section class="glass p-6 sm:p-8">
                <div class="flex items-center gap-3">
                    <span class="grid h-8 w-8 place-items-center rounded-full bg-volt text-sm font-extrabold text-ink">1</span>
                    <h2 class="text-lg font-bold">Data diri</h2>
                </div>
                <div class="mt-6 grid gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="label-d" for="full_name">Nama lengkap</label>
                        <input id="full_name" name="full_name" value="{{ old('full_name', $me?->name) }}" class="field-d" placeholder="Sesuai KTP" required>
                        @error('full_name')<p class="mt-1 text-xs text-rose-300">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="label-d" for="email">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email', $me?->email) }}" class="field-d" placeholder="nama@email.com" required>
                        @error('email')<p class="mt-1 text-xs text-rose-300">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="label-d" for="phone">Nomor HP / WhatsApp</label>
                        <input id="phone" name="phone" value="{{ old('phone') }}" class="field-d" placeholder="081234567890" required>
                        @error('phone')<p class="mt-1 text-xs text-rose-300">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="label-d" for="birth_date">Tanggal lahir</label>
                        <input id="birth_date" type="date" name="birth_date" value="{{ old('birth_date') }}" class="field-d [color-scheme:dark]" required>
                        @error('birth_date')<p class="mt-1 text-xs text-rose-300">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <span class="label-d">Jenis kelamin</span>
                        <div class="mt-1.5 grid grid-cols-2 gap-2">
                            @foreach (['L' => 'Laki-laki', 'P' => 'Perempuan'] as $val => $text)
                                <label class="cursor-pointer">
                                    <input type="radio" name="gender" value="{{ $val }}" class="peer sr-only" @checked(old('gender') === $val) required>
                                    <span class="block rounded-2xl border border-white/10 bg-white/5 px-4 py-3.5 text-center text-[15px] font-semibold text-white/70 transition peer-checked:border-volt peer-checked:bg-volt peer-checked:text-ink">{{ $text }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('gender')<p class="mt-1 text-xs text-rose-300">{{ $message }}</p>@enderror
                    </div>
                </div>
            </section>

            {{-- Jersey --}}
            <section class="glass p-6 sm:p-8">
                <div class="flex items-center gap-3">
                    <span class="grid h-8 w-8 place-items-center rounded-full bg-volt text-sm font-extrabold text-ink">2</span>
                    <h2 class="text-lg font-bold">Ukuran jersey</h2>
                </div>
                <p class="mt-2 text-sm text-white/50">Jersey unisex, bahan dry-fit. Ukuran tidak bisa diganti setelah lunas.</p>
                <div class="mt-5 flex flex-wrap gap-2">
                    @foreach ($sizes as $size)
                        <label class="cursor-pointer">
                            <input type="radio" name="jersey_size" value="{{ $size }}" class="peer sr-only" @checked(old('jersey_size', 'M') === $size) required>
                            <span class="block min-w-[64px] rounded-full border border-white/10 bg-white/5 px-5 py-2.5 text-center text-sm font-bold text-white/70 transition hover:border-white/30 peer-checked:border-volt peer-checked:bg-volt peer-checked:text-ink">{{ $size }}</span>
                        </label>
                    @endforeach
                </div>
                @error('jersey_size')<p class="mt-1 text-xs text-rose-300">{{ $message }}</p>@enderror
            </section>

            {{-- Kontak darurat --}}
            <section class="glass p-6 sm:p-8">
                <div class="flex items-center gap-3">
                    <span class="grid h-8 w-8 place-items-center rounded-full bg-volt text-sm font-extrabold text-ink">3</span>
                    <h2 class="text-lg font-bold">Kontak darurat</h2>
                </div>
                <div class="mt-6 grid gap-5 sm:grid-cols-2">
                    <div>
                        <label class="label-d" for="emergency_name">Nama</label>
                        <input id="emergency_name" name="emergency_name" value="{{ old('emergency_name') }}" class="field-d" placeholder="Orang tua / pasangan" required>
                        @error('emergency_name')<p class="mt-1 text-xs text-rose-300">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="label-d" for="emergency_phone">Nomor HP</label>
                        <input id="emergency_phone" name="emergency_phone" value="{{ old('emergency_phone') }}" class="field-d" placeholder="081234567890" required>
                        @error('emergency_phone')<p class="mt-1 text-xs text-rose-300">{{ $message }}</p>@enderror
                    </div>
                </div>
            </section>

            <section class="glass p-6 sm:p-8">
                <label class="flex cursor-pointer items-start gap-3 text-[15px] text-white/70">
                    <input type="checkbox" name="agree" value="1" class="mt-0.5 h-5 w-5 rounded-md border-white/30 bg-white/5 text-volt focus:ring-0 focus:ring-offset-0" @checked(old('agree'))>
                    <span>Saya dalam kondisi sehat untuk berlari {{ $category->name }} dan menyetujui syarat &amp; ketentuan panitia.</span>
                </label>
                @error('agree')<p class="mt-1 text-xs text-rose-300">{{ $message }}</p>@enderror
                <button class="btn-volt mt-6 w-full">
                    Lanjut ke pembayaran
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/></svg>
                </button>
            </section>
        </form>

        {{-- Ringkasan --}}
        <aside class="lg:sticky lg:top-24 lg:self-start">
            <div class="overflow-hidden rounded-[2rem] text-ink {{ $lime ? 'bg-volt' : 'bg-volt-soft' }}">
                <div class="p-6">
                    <p class="font-hand text-2xl font-bold {{ $lime ? 'text-ink/60' : 'text-flame' }}">Ringkasan</p>
                    <p class="display mt-1 text-7xl leading-[0.85]">{{ $category->name }}</p>
                    <p class="mt-2 text-xl font-extrabold">{{ $category->title }}</p>
                </div>
                <dl class="mx-6 divide-y divide-ink/10 border-y border-ink/10 text-sm">
                    <div class="flex justify-between py-3"><dt class="text-ink/60">Tanggal</dt><dd class="font-bold">{{ $event->event_date->translatedFormat('d M Y') }}</dd></div>
                    <div class="flex justify-between py-3"><dt class="text-ink/60">Flag-off</dt><dd class="font-bold">{{ $category->startTimeLabel() }}</dd></div>
                    <div class="flex justify-between py-3"><dt class="text-ink/60">Cut-off</dt><dd class="font-bold">{{ $category->cutoffLabel() }}</dd></div>
                    <div class="flex justify-between py-3"><dt class="text-ink/60">Sisa slot</dt><dd class="font-bold">{{ $category->remaining() }}</dd></div>
                </dl>
                <div class="flex items-end justify-between p-6">
                    <span class="text-sm text-ink/60">Biaya</span>
                    <span class="text-3xl font-extrabold">{{ $category->priceLabel() }}</span>
                </div>
            </div>
            <p class="mt-4 px-2 text-xs leading-relaxed text-white/40">Setelah mengirim formulir, kamu langsung masuk halaman pembayaran (QRIS atau transfer). Total bayar ditambah 3 digit kode unik.</p>
        </aside>
    </div>
@endsection
