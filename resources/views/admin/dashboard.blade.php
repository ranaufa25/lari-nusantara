@extends('layouts.admin')

@section('title', 'Dashboard')
@section('eyebrow', $event?->name ?? 'Panel panitia')
@section('heading', 'Ringkasan pendaftaran')

@section('actions')
    <a href="{{ route('admin.registrations.export') }}" class="inline-flex items-center gap-2 bg-white px-4 py-2.5 text-sm font-semibold text-ink border border-ink/15 hover:bg-slate-50">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
        Export CSV
    </a>
@endsection

@section('content')
    @php
        $cards = [
            ['Total pendaftar', number_format($stats['total'], 0, ',', '.'), 'aktif, tanpa yang batal', 'bg-white'],
            ['Peserta lunas', number_format($stats['paid'], 0, ',', '.'), 'sudah dapat BIB', 'bg-white'],
            ['Perlu verifikasi', number_format($stats['waiting'], 0, ',', '.'), 'bukti transfer masuk', $stats['waiting'] ? 'bg-flame text-white' : 'bg-white'],
            ['Pendapatan', 'Rp '.number_format($stats['revenue'], 0, ',', '.'), 'dari pembayaran disetujui', 'bg-ink text-white'],
        ];
        $max = max(1, $chart->max('total'));
        $jMax = max(1, $jerseyRecap->max());
    @endphp

    {{-- Kartu statistik --}}
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($cards as [$label, $value, $hint, $style])
            @php($dark = str_contains($style, 'text-white'))
            <div class=" p-6 ring-1 {{ $dark ? 'ring-transparent' : 'ring-slate-200' }} {{ $style }}">
                <p class="text-sm font-medium {{ $dark ? 'text-white/70' : 'text-slate-500' }}">{{ $label }}</p>
                <p class="mt-2 text-3xl font-extrabold tracking-tight {{ $dark ? '' : 'text-ink' }}">{{ $value }}</p>
                <p class="mt-1 text-xs {{ $dark ? 'text-white/60' : 'text-slate-400' }}">{{ $hint }}</p>
            </div>
        @endforeach
    </div>

    @if ($stats['waiting'])
        <a href="{{ route('admin.registrations.index', ['status' => 'waiting']) }}" class="mt-4 flex items-center justify-between bg-amber-50 px-5 py-4 text-sm ring-1 ring-amber-200 hover:bg-amber-100">
            <span class="font-semibold text-amber-800">{{ $stats['waiting'] }} bukti transfer menunggu dicek.</span>
            <span class="font-bold text-amber-900">Verifikasi sekarang</span>
        </a>
    @endif

    @if ($stats['overdue'])
        <div class="mt-4 flex flex-wrap items-center justify-between gap-3 bg-white px-5 py-4 text-sm border border-ink/15">
            <span class="text-slate-600"><b class="text-ink">{{ $stats['overdue'] }} pendaftar</b> belum bayar lebih dari {{ config('race.payment_hours') }} jam dan masih memegang slot kuota.</span>
            <form method="POST" action="{{ route('admin.registrations.release') }}" onsubmit="return confirm('Batalkan {{ $stats['overdue'] }} pendaftar yang tidak membayar? Slot akan dibuka kembali untuk umum.')">
                @csrf
                <button class=" bg-ink px-4 py-2 text-xs font-bold text-white hover:bg-ink-3">Lepas slot</button>
            </form>
        </div>
    @endif

    <div class="mt-6 grid gap-6 xl:grid-cols-[1.6fr_1fr]">
        {{-- Grafik harian --}}
        <div class=" bg-white p-6 border border-ink/15">
            <div class="flex items-center justify-between">
                <h2 class="font-bold text-ink">Pendaftar per hari</h2>
                <span class="text-xs text-slate-500">14 hari terakhir</span>
            </div>
            <div class="mt-6 flex h-48 items-end gap-2">
                @foreach ($chart as $day)
                    <div class="group flex h-full flex-1 flex-col items-center justify-end">
                        <span class="mb-1 text-[11px] font-bold text-ink opacity-0 transition group-hover:opacity-100">{{ $day['total'] }}</span>
                        <div class="w-full bg-ink transition group-hover:bg-flame" style="height: {{ max(3, $day['total'] / $max * 100) }}%"></div>
                    </div>
                @endforeach
            </div>
            <div class="mt-2 flex gap-2">
                @foreach ($chart as $i => $day)
                    <span class="flex-1 text-center text-[10px] text-slate-400">{{ $i % 2 === 0 ? $day['label'] : '' }}</span>
                @endforeach
            </div>
        </div>

        {{-- Kuota per kategori --}}
        <div class=" bg-white p-6 border border-ink/15">
            <h2 class="font-bold text-ink">Kuota per kategori</h2>
            <div class="mt-6 space-y-6">
                @foreach ($categories as $c)
                    @php($paidPct = $c->quota ? round($c->paid_count / $c->quota * 100) : 0)
                    <div>
                        <div class="flex items-baseline justify-between">
                            <span class="text-2xl font-extrabold tracking-tight text-ink">{{ $c->name }}</span>
                            <span class="text-sm text-slate-500"><b class="text-ink">{{ $c->takenCount() }}</b> / {{ $c->quota }}</span>
                        </div>
                        <div class="relative mt-2 h-3 overflow-hidden bg-slate-100">
                            <div class="absolute inset-y-0 left-0 {{ $c->accent()['bg'] }} opacity-40" style="width: {{ $c->fillPercent() }}%"></div>
                            <div class="absolute inset-y-0 left-0 {{ $c->accent()['bg'] }}" style="width: {{ $paidPct }}%"></div>
                        </div>
                        <div class="mt-1.5 flex justify-between text-xs text-slate-500">
                            <span>{{ $c->paid_count }} lunas · Rp {{ number_format($c->paid_count * $c->price, 0, ',', '.') }}</span>
                            <span>sisa {{ $c->remaining() }} slot</span>
                        </div>
                    </div>
                @endforeach
                <div class="flex gap-4 border-t border-slate-100 pt-4 text-xs text-slate-500">
                    <span class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 bg-slate-800"></span> Lunas</span>
                    <span class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 bg-slate-800/40"></span> Terdaftar</span>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-[1fr_1.6fr]">
        {{-- Rekap jersey --}}
        <div class=" bg-white p-6 border border-ink/15">
            <h2 class="font-bold text-ink">Rekap jersey</h2>
            <p class="text-xs text-slate-500">Peserta lunas, untuk pesanan produksi kaos</p>
            <div class="mt-5 space-y-2.5">
                @foreach ($jerseyRecap as $size => $total)
                    <div class="flex items-center gap-3">
                        <span class="w-10 font-mono text-sm font-bold text-ink">{{ $size }}</span>
                        <div class="h-6 flex-1 overflow-hidden bg-slate-100">
                            <div class="h-full bg-volt" style="width: {{ $total / $jMax * 100 }}%"></div>
                        </div>
                        <span class="w-8 text-right text-sm font-semibold text-ink">{{ $total }}</span>
                    </div>
                @endforeach
            </div>
            <div class="mt-5 flex gap-3 border-t border-slate-100 pt-4 text-sm">
                <span class="flex-1 bg-slate-50 px-3 py-2 text-slate-600">Putra <b class="float-right text-ink">{{ $gender['L'] ?? 0 }}</b></span>
                <span class="flex-1 bg-slate-50 px-3 py-2 text-slate-600">Putri <b class="float-right text-ink">{{ $gender['P'] ?? 0 }}</b></span>
            </div>
        </div>

        {{-- Pendaftar terbaru --}}
        <div class=" bg-white border border-ink/15">
            <div class="flex items-center justify-between p-6 pb-3">
                <h2 class="font-bold text-ink">Pendaftar terbaru</h2>
                <a href="{{ route('admin.registrations.index') }}" class="text-sm font-semibold text-slate-500 hover:text-ink">Lihat semua</a>
            </div>
            <ul class="divide-y divide-slate-100">
                @foreach ($latest as $r)
                    <li>
                        <a href="{{ route('admin.registrations.show', $r) }}" class="flex items-center gap-4 px-6 py-3 hover:bg-slate-50">
                            <span class="grid h-10 w-10 shrink-0 place-items-center text-xs font-extrabold text-ink {{ $r->category->accent()['bg'] }}">{{ $r->category->name }}</span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-semibold text-ink">{{ $r->full_name }}</p>
                                <p class="text-xs text-slate-500">{{ $r->code }} · {{ $r->created_at->diffForHumans() }}</p>
                            </div>
                            <span class="tag {{ $r->statusClasses() }}">{{ $r->statusLabel() }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
@endsection
