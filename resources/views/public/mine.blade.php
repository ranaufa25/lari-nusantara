@extends('layouts.app')

@section('title', 'Pendaftaranku')

@section('content')
    <div class="mx-auto max-w-6xl px-5 pt-12">
        <div class="flex flex-wrap items-end justify-between gap-6">
            <div class="flex items-center gap-5">
                @if ($me->avatar)
                    <img src="{{ $me->avatar }}" alt="" referrerpolicy="no-referrer" class="h-16 w-16 rounded-full object-cover ring-4 ring-white/10">
                @endif
                <div>
                    <p class="hand rotate-[-2deg] text-2xl">Halo, {{ \Illuminate\Support\Str::of($me->name)->before(' ') }}!</p>
                    <h1 class="display mt-1 text-5xl">Pendaftaranku</h1>
                    <p class="mt-1 text-sm text-white/50">{{ $me->email }}</p>
                </div>
            </div>
            <a href="{{ route('home') }}#kategori" class="btn-glass">Daftar kategori lain</a>
        </div>

        @if ($registrations->isEmpty())
            <div class="glass mt-10 p-14 text-center">
                <p class="text-2xl font-bold">Belum ada pendaftaran</p>
                <p class="mt-2 text-white/50">Pendaftaran dengan email {{ $me->email }} akan otomatis muncul di sini.</p>
                <a href="{{ route('home') }}#kategori" class="btn-volt mt-6">Pilih kategori</a>
            </div>
        @else
            <div class="mt-10 grid gap-6 md:grid-cols-2">
                @foreach ($registrations as $r)
                    @php($cat = $r->category)
                    <div class="glass p-6">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-sm text-white/50">{{ $cat->event->name }}</p>
                                <p class="display mt-2 text-5xl">{{ $cat->name }} <span class="text-2xl {{ $cat->theme === 'orange' ? 'text-flame' : 'text-volt' }}">{{ $cat->title }}</span></p>
                            </div>
                            <span class="tag {{ $r->statusClasses() }}">{{ $r->statusLabel() }}</span>
                        </div>
                        <dl class="mt-6 grid grid-cols-3 divide-x divide-white/10 rounded-2xl bg-white/5 py-4 text-center">
                            <div>
                                <dt class="text-xs text-white/50">Kode</dt>
                                <dd class="mt-1 font-mono text-sm font-bold">{{ $r->code }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-white/50">BIB</dt>
                                <dd class="mt-1 font-mono text-lg font-bold">{{ $r->bib_number ?? '-' }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-white/50">Finish</dt>
                                <dd class="mt-1 font-mono text-sm font-bold">{{ $r->result?->finishTime() ?? '-' }}</dd>
                            </div>
                        </dl>
                        <div class="mt-5 flex gap-3">
                            @if ($r->canUploadProof())
                                <a href="{{ route('registration.payment', $r->code) }}" class="btn-volt flex-1">Bayar {{ $r->totalLabel() }}</a>
                            @endif
                            <a href="{{ route('registration.status', $r->code) }}" class="btn-glass flex-1">Lihat detail</a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
