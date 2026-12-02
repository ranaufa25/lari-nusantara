@extends('layouts.app')

@section('title', 'Riwayat Hasil '.$event->year().' | Semarang City Run')

@section('content')
    <div class="mx-auto max-w-6xl px-5 pt-12">
        <div class="flex flex-wrap items-end justify-between gap-6">
            <div>
                <p class="hand rotate-[-3deg] text-3xl">Selamat untuk para finisher!</p>
                <h1 class="display mt-4 text-5xl sm:text-7xl">Riwayat hasil <span class="text-volt">{{ $event->year() }}</span></h1>
                <p class="mt-3 text-white/50">{{ $event->name }} &middot; {{ $event->event_date->translatedFormat('d F Y') }} &middot; {{ $event->location }}</p>
            </div>
            @if ($events->count() > 1)
                <div class="inline-flex rounded-full border border-white/10 bg-white/5 p-1">
                    @foreach ($events as $e)
                        <a href="{{ route('results', ['tahun' => $e->year()]) }}"
                           class="rounded-full px-4 py-2 text-sm font-bold {{ $e->id === $event->id ? 'bg-white text-ink' : 'text-white/60 hover:text-white' }}">{{ $e->year() }}</a>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="mt-8 flex flex-wrap gap-3">
            <div class="inline-flex rounded-full border border-white/10 bg-white/5 p-1">
                @foreach ($categories as $c)
                    <a href="{{ route('results', ['tahun' => $event->year(), 'kategori' => $c->id, 'gender' => $gender]) }}"
                       class="rounded-full px-4 py-2 text-sm font-bold {{ $active?->id === $c->id ? 'bg-volt text-ink' : 'text-white/60 hover:text-white' }}">{{ $c->name }} {{ $c->title }}</a>
                @endforeach
            </div>
            <div class="inline-flex rounded-full border border-white/10 bg-white/5 p-1">
                @foreach (['' => 'Semua', 'L' => 'Putra', 'P' => 'Putri'] as $g => $label)
                    <a href="{{ route('results', ['tahun' => $event->year(), 'kategori' => $active?->id, 'gender' => $g ?: null]) }}"
                       class="rounded-full px-4 py-2 text-sm font-bold {{ ($gender ?? '') === $g ? 'bg-white text-ink' : 'text-white/60 hover:text-white' }}">{{ $label }}</a>
                @endforeach
            </div>
        </div>

        @if ($results->isEmpty())
            <div class="glass mt-8 p-14 text-center">
                <p class="text-2xl font-bold">Belum ada hasil</p>
                <p class="mt-2 text-white/50">Hasil tampil di sini setelah panitia mengisi waktu finish.</p>
            </div>
        @else
            {{-- Podium --}}
            <div class="mt-8 grid gap-4 sm:grid-cols-3">
                @foreach ($results->take(3) as $i => $r)
                    <div class="{{ $i === 0 ? 'rounded-[2rem] bg-volt text-ink' : 'glass' }} p-6">
                        <div class="flex items-center justify-between">
                            <span class="grid h-11 w-11 place-items-center rounded-full text-lg font-extrabold {{ $i === 0 ? 'bg-ink text-volt' : 'bg-white/10' }}">{{ $i + 1 }}</span>
                            <span class="font-mono text-xs {{ $i === 0 ? 'text-ink/60' : 'text-white/40' }}">BIB {{ $r->registration->bib_number }}</span>
                        </div>
                        <p class="mt-5 truncate text-xl font-extrabold">{{ $r->registration->full_name }}</p>
                        <p class="mt-1 font-mono text-3xl font-bold {{ $i === 0 ? '' : 'text-volt' }}">{{ $r->finishTime() }}</p>
                        <p class="mt-1 text-sm {{ $i === 0 ? 'text-ink/60' : 'text-white/50' }}">Pace {{ $r->pace($active->distance_km) }}</p>
                    </div>
                @endforeach
            </div>

            <div class="glass mt-6 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="border-b border-white/10 text-xs uppercase tracking-wider text-white/40">
                            <tr>
                                <th class="px-6 py-4">#</th>
                                <th class="px-6 py-4">BIB</th>
                                <th class="px-6 py-4">Nama</th>
                                <th class="px-6 py-4">Gender</th>
                                <th class="px-6 py-4 text-right">Waktu</th>
                                <th class="px-6 py-4 text-right">Pace</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @foreach ($results as $i => $r)
                                <tr class="hover:bg-white/[0.03]">
                                    <td class="px-6 py-3.5 font-mono text-white/40">{{ $i + 1 }}</td>
                                    <td class="px-6 py-3.5 font-mono font-bold">{{ $r->registration->bib_number }}</td>
                                    <td class="px-6 py-3.5 font-semibold">{{ $r->registration->full_name }}</td>
                                    <td class="px-6 py-3.5 text-white/50">{{ $r->registration->gender === 'P' ? 'Putri' : 'Putra' }}</td>
                                    <td class="px-6 py-3.5 text-right font-mono font-bold text-volt">{{ $r->finishTime() }}</td>
                                    <td class="px-6 py-3.5 text-right font-mono text-white/50">{{ $r->pace($active->distance_km) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
@endsection
