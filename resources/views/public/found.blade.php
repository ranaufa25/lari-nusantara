@extends('layouts.app')

@section('title', 'Pendaftaran Ditemukan')

@section('content')
    <div class="mx-auto max-w-4xl px-5 pt-14">
        <p class="hand rotate-[-3deg] text-3xl">Ketemu!</p>
        <h1 class="display mt-4 text-5xl">Pendaftaranmu</h1>
        <p class="mt-3 text-white/50">Pilih pendaftaran untuk melihat status pembayaran dan nomor BIB.</p>

        <div class="mt-8 space-y-4">
            @foreach ($registrations as $r)
                <a href="{{ route('registration.status', $r->code) }}" class="glass flex flex-wrap items-center justify-between gap-4 p-5 transition hover:border-volt/50">
                    <div>
                        <p class="text-sm text-white/50">{{ $r->category->event->name }}</p>
                        <p class="mt-1 text-xl font-extrabold">{{ $r->category->name }} {{ $r->category->title }}</p>
                        <p class="mt-1 font-mono text-sm text-volt">{{ $r->code }}</p>
                    </div>
                    <div class="flex items-center gap-4">
                        @if ($r->bib_number)
                            <span class="font-mono text-2xl font-bold">BIB {{ $r->bib_number }}</span>
                        @endif
                        <span class="tag {{ $r->statusClasses() }}">{{ $r->statusLabel() }}</span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
@endsection