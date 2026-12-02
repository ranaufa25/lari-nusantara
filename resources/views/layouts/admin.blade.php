<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
    <title>@yield('title', 'Dashboard') | Panel Panitia</title>
    <style>
        /* Sudut membulat untuk panel admin (senada dengan situs peserta) */
        .admin main .bg-white, .admin main .bg-ink, .admin main .bg-flame, .admin main .bg-amber-50, .admin main .bg-emerald-50, .admin main .bg-rose-50 { border-radius: 1.25rem; }
        .admin main table .bg-white, .admin main tr { border-radius: 0; }
        .admin main a[class*="px-"], .admin main button { border-radius: 9999px; }
        .admin main input:not([type=checkbox]):not([type=radio]), .admin main select { border-radius: .85rem; }
        .admin main .h-3, .admin main .h-6, .admin main .bg-volt, .admin main [style*="height"] { border-radius: .5rem; }
        .admin aside a, .admin aside .grid { border-radius: .85rem; }
    </style>
</head>
<body class="admin min-h-screen bg-paper font-sans text-slate-800 antialiased">
    @php
        $nav = [
            ['admin.dashboard', 'Dashboard', 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6', []],
            ['admin.registrations.index', 'Peserta', 'M17 20h5v-2a3 3 0 00-5.36-1.86M17 20H7m10 0v-2c0-.66-.13-1.28-.36-1.86M7 20H2v-2a3 3 0 015.36-1.86M7 20v-2c0-.66.13-1.28.36-1.86m0 0a5 5 0 019.28 0M15 7a3 3 0 11-6 0 3 3 0 016 0z', []],
            ['admin.registrations.index', 'Verifikasi', 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', ['status' => 'waiting']],
            ['admin.results.index', 'Hasil lomba', 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', []],
        ];
        $waiting = \App\Models\Registration::forEvent()->where('status', 'waiting')->count();
    @endphp

    <div class="flex min-h-screen">
        {{-- Sidebar --}}
        <aside class="fixed inset-y-0 left-0 z-30 hidden w-64 flex-col bg-ink px-4 py-6 lg:flex">
            <a href="{{ route('admin.dashboard') }}" class="px-2">@include('partials.logo', ['dark' => true])</a>
            <p class="mt-8 px-3 text-[11px] font-bold uppercase tracking-widest text-slate-500">Menu</p>
            <nav class="mt-2 space-y-1">
                @foreach ($nav as [$route, $label, $icon, $params])
                    @php
                        $isActive = request()->routeIs($route) && (
                            $params ? request('status') === ($params['status'] ?? null)
                                    : ! ($route === 'admin.registrations.index' && request('status') === 'waiting')
                        );
                    @endphp
                    <a href="{{ route($route, $params) }}"
                       class="flex items-center gap-3 px-3 py-2.5 text-sm font-semibold transition {{ $isActive ? 'bg-white/10 text-white' : 'text-slate-400 hover:bg-white/5 hover:text-white' }}">
                        <svg class="h-5 w-5 {{ $isActive ? 'text-volt' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $icon }}"/></svg>
                        <span class="flex-1">{{ $label }}</span>
                        @if ($label === 'Verifikasi' && $waiting)
                            <span class=" bg-flame px-2 py-0.5 text-[11px] font-bold text-white">{{ $waiting }}</span>
                        @endif
                    </a>
                @endforeach
            </nav>

            <div class="mt-auto space-y-1 border-t border-white/10 pt-4">
                <a href="{{ route('home') }}" target="_blank" class="flex items-center gap-3 px-3 py-2.5 text-sm font-semibold text-slate-400 hover:bg-white/5 hover:text-white">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                    Lihat situs
                </a>
                <div class="flex items-center gap-3 px-3 py-3">
                    <span class="grid h-9 w-9 place-items-center bg-volt text-sm font-extrabold text-ink">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold text-white">{{ auth()->user()->name }}</p>
                        <p class="truncate text-xs text-slate-500">{{ auth()->user()->email }}</p>
                    </div>
                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button title="Keluar" class="text-slate-500 hover:text-white">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- Konten --}}
        <div class="flex-1 lg:pl-64">
            {{-- Topbar mobile --}}
            <div class="flex items-center justify-between bg-ink px-5 py-3 lg:hidden">
                @include('partials.logo', ['dark' => true])
                <div class="flex gap-3 text-xs font-semibold text-slate-300">
                    <a href="{{ route('admin.dashboard') }}">Dashboard</a>
                    <a href="{{ route('admin.registrations.index') }}">Peserta</a>
                    <a href="{{ route('admin.results.index') }}">Hasil</a>
                </div>
            </div>

            <main class="mx-auto max-w-6xl px-5 py-8 lg:px-10">
                <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="eyebrow">@yield('eyebrow', 'Panel panitia')</p>
                        <h1 class="display mt-1 text-4xl text-ink sm:text-5xl">@yield('heading')</h1>
                    </div>
                    @yield('actions')
                </div>
                @include('partials.flash', ['showErrors' => true])
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
