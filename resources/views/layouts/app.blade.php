<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
    <title>@yield('title', 'Semarang City Run 2027')</title>
    @stack('head')
</head>
<body class="min-h-screen bg-ink font-sans text-white antialiased selection:bg-volt selection:text-ink">
    <header class="sticky top-0 z-40 border-b border-white/5 bg-ink/75 backdrop-blur-xl">
        <nav class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-5 py-3">
            <a href="{{ route('home') }}">@include('partials.logo', ['dark' => true])</a>

            <div class="flex items-center gap-1 text-sm font-semibold">
                <a href="{{ route('home') }}#kategori" class="hidden rounded-full px-3.5 py-2 text-white/60 hover:text-white md:block">Kategori</a>
                <a href="{{ route('home') }}#rute" class="hidden rounded-full px-3.5 py-2 text-white/60 hover:text-white md:block">Rute</a>
                <a href="{{ route('results') }}" class="hidden rounded-full px-3.5 py-2 sm:block {{ request()->routeIs('results') ? 'bg-white/10 text-white' : 'text-white/60 hover:text-white' }}">Hasil</a>
                <a href="{{ route('registration.check') }}" class="hidden rounded-full px-3.5 py-2 sm:block {{ request()->routeIs('registration.check', 'registration.status') ? 'bg-white/10 text-white' : 'text-white/60 hover:text-white' }}">Cek status</a>

                @if ($participant)
                    <details class="relative ml-1">
                        <summary class="flex cursor-pointer list-none items-center rounded-full ring-2 ring-white/15 hover:ring-volt">
                            @if ($participant->avatar)
                                <img src="{{ $participant->avatar }}" alt="" referrerpolicy="no-referrer" class="h-9 w-9 rounded-full object-cover">
                            @else
                                <span class="grid h-9 w-9 place-items-center rounded-full bg-white/10 font-bold">{{ $participant->initials() }}</span>
                            @endif
                        </summary>
                        <div class="absolute right-0 mt-3 w-64 overflow-hidden rounded-2xl border border-white/10 bg-ink-2 text-sm shadow-2xl">
                            <div class="border-b border-white/10 px-4 py-3">
                                <p class="truncate font-semibold">{{ $participant->name }}</p>
                                <p class="truncate text-xs text-white/50">{{ $participant->email }}</p>
                            </div>
                            <a href="{{ route('my.registrations') }}" class="block px-4 py-2.5 text-white/80 hover:bg-white/5">Pendaftaranku</a>
                            <form method="POST" action="{{ route('participant.logout') }}">
                                @csrf
                                <button class="block w-full px-4 py-2.5 text-left text-rose-300 hover:bg-white/5">Keluar</button>
                            </form>
                        </div>
                    </details>
                @elseif ($googleEnabled)
                    <a href="{{ route('auth.google') }}" class="hidden rounded-full px-3.5 py-2 text-white/60 hover:text-white sm:block">Masuk</a>
                @endif

                {{-- Menu HP --}}
                <details class="relative md:hidden">
                    <summary class="grid h-10 w-10 cursor-pointer list-none place-items-center rounded-full border border-white/15 text-white">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
                    </summary>
                    <div class="absolute right-0 mt-3 w-56 overflow-hidden rounded-2xl border border-white/10 bg-ink-2 py-2 text-[15px] shadow-2xl">
                        <a href="{{ route('home') }}#kategori" class="block px-4 py-2.5 text-white/80 hover:bg-white/5">Kategori</a>
                        <a href="{{ route('home') }}#rute" class="block px-4 py-2.5 text-white/80 hover:bg-white/5">Rute</a>
                        <a href="{{ route('results') }}" class="block px-4 py-2.5 text-white/80 hover:bg-white/5">Hasil</a>
                        <a href="{{ route('registration.check') }}" class="block px-4 py-2.5 font-bold text-volt hover:bg-white/5">Cek status &amp; BIB</a>
                        @if (! $participant && $googleEnabled)
                            <a href="{{ route('auth.google') }}" class="block px-4 py-2.5 text-white/80 hover:bg-white/5">Masuk</a>
                        @endif
                    </div>
                </details>

                <a href="{{ route('home') }}#kategori" class="ml-2 inline-flex items-center gap-1.5 rounded-full bg-volt px-4 py-2 font-bold text-ink hover:brightness-95">
                    Daftar
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/></svg>
                </a>
            </div>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="mt-28 border-t border-white/5">
        <div class="mx-auto max-w-6xl px-5 py-14">
            <div class="flex flex-wrap items-end justify-between gap-6">
                <p class="display max-w-xl text-4xl sm:text-5xl">Sampai jumpa di <span class="text-volt">garis start.</span></p>
                <p class="hand -rotate-3 text-3xl">Semarang, {{ $currentEvent?->event_date->translatedFormat('d F Y') }}</p>
            </div>
            <div class="mt-12 grid gap-8 border-t border-white/10 pt-8 text-sm text-white/60 sm:grid-cols-3">
                <div>
                    @include('partials.logo', ['dark' => true])
                    <p class="mt-3">Platform pendaftaran lari berbasis cloud.</p>
                </div>
                <div>
                    <p class="eyebrow text-white/40">Kontak</p>
                    <p class="mt-2">WhatsApp {{ config('race.contact.whatsapp') }}</p>
                    <p>{{ config('race.contact.email') }}</p>
                </div>
                <div>
                    <p class="eyebrow text-white/40">Lainnya</p>
                    <a href="{{ route('results') }}" class="mt-2 block hover:text-white">Riwayat hasil</a>
                    <a href="{{ route('registration.check') }}" class="block hover:text-white">Cek status pendaftaran</a>
                    <a href="{{ route('login') }}" class="block hover:text-white">Masuk panitia</a>
                </div>
            </div>
        </div>
    </footer>

    {{-- Notifikasi singkat (untuk halaman yang tidak menampilkan pesan di kontennya) --}}
    @sectionMissing('inline-flash')
        @if (session('success') || session('error'))
            <div id="toast" class="fixed bottom-5 right-5 z-50 max-w-sm rounded-2xl px-5 py-4 text-sm font-semibold shadow-2xl {{ session('error') ? 'bg-rose-500 text-white' : 'bg-volt text-ink' }}">
                {{ session('error') ?? session('success') }}
            </div>
            <script>setTimeout(() => document.getElementById('toast')?.remove(), 5000);</script>
        @endif
    @endif
</body>
</html>