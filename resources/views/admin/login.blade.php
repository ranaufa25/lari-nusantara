<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
    <title>Masuk Panitia</title>
</head>
<body class="min-h-screen bg-ink font-sans text-white antialiased">
    <div class="grid min-h-screen lg:grid-cols-2">
        <div class="relative hidden overflow-hidden p-12 lg:flex lg:flex-col lg:justify-between">
            <svg viewBox="0 0 600 700" class="pointer-events-none absolute -right-24 top-10 h-[90%] opacity-90" aria-hidden="true">
                <path d="M -40 160 C 180 40, 360 200, 300 340 S 120 600, 420 640" fill="none" stroke="#D4FF3F" stroke-width="80" stroke-linecap="round"/>
            </svg>
            <a href="{{ route('home') }}" class="relative">@include('partials.logo', ['dark' => true])</a>
            <div class="relative">
                <p class="hand rotate-[-3deg] text-3xl">Panel panitia</p>
                <h1 class="display mt-4 text-6xl">Kelola event<br><span class="text-volt">dari mana saja.</span></h1>
                <p class="mt-5 max-w-md text-white/60">Verifikasi pembayaran, pantau kuota, rekap jersey, dan input hasil lomba dalam satu panel berbasis cloud.</p>
            </div>
            <p class="relative text-xs text-white/40">{{ config('race.organizer') }}</p>
        </div>

        <div class="flex items-center justify-center bg-paper px-5 py-12 text-ink lg:rounded-l-[2.5rem]">
            <form method="POST" action="{{ route('login.attempt') }}" class="w-full max-w-sm">
                @csrf
                <div class="lg:hidden">@include('partials.logo')</div>
                <h2 class="display mt-8 text-4xl lg:mt-0">Masuk panitia</h2>
                <p class="mt-2 text-slate-500">Gunakan akun yang diberikan koordinator.</p>

                <div class="mt-8 space-y-4">
                    <div>
                        <label for="email" class="label">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email', 'admin@lari.test') }}" required autofocus class="field">
                        @error('email')<p class="mt-1 text-xs text-rose-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="password" class="label">Password</label>
                        <input id="password" type="password" name="password" required class="field">
                    </div>
                    <label class="flex items-center gap-2 text-sm text-slate-600">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-ink focus:ring-0"> Ingat saya
                    </label>
                </div>
                <button class="btn-ink mt-6 w-full py-3.5">Masuk</button>
                <p class="mt-6 rounded-xl border border-slate-200 bg-white p-3 text-center text-xs text-slate-500">Akun demo: admin@lari.test / password</p>
            </form>
        </div>
    </div>
</body>
</html>
