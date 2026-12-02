@extends('layouts.admin')

@section('title', 'Peserta')
@section('heading', request('status') === 'waiting' ? 'Verifikasi pembayaran' : 'Data peserta')

@section('actions')
    <a href="{{ route('admin.registrations.export', request()->query()) }}" class="inline-flex items-center gap-2 bg-ink px-4 py-2.5 text-sm font-semibold text-white hover:bg-ink-3">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/></svg>
        Export hasil filter
    </a>
@endsection

@section('content')
    {{-- Tab status --}}
    <div class="flex flex-wrap gap-2">
        <a href="{{ route('admin.registrations.index', request()->except('status', 'page')) }}"
           class=" px-4 py-2 text-sm font-semibold ring-1 {{ ! request('status') ? 'bg-ink text-white ring-ink' : 'bg-white text-slate-600 ring-slate-200 hover:text-ink' }}">
            Semua <span class="ml-1 opacity-60">{{ $counts->sum() }}</span>
        </a>
        @foreach ($statuses as $key => $label)
            <a href="{{ route('admin.registrations.index', array_merge(request()->except('page'), ['status' => $key])) }}"
               class=" px-4 py-2 text-sm font-semibold ring-1 {{ request('status') === $key ? 'bg-ink text-white ring-ink' : 'bg-white text-slate-600 ring-slate-200 hover:text-ink' }}">
                {{ $label }} <span class="ml-1 opacity-60">{{ $counts[$key] ?? 0 }}</span>
            </a>
        @endforeach
    </div>

    {{-- Filter --}}
    <form method="GET" class="mt-4 flex flex-wrap gap-3 bg-white p-3 border border-ink/15">
        <input type="hidden" name="status" value="{{ request('status') }}">
        <div class="relative min-w-[220px] flex-1">
            <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/></svg>
            <input name="q" value="{{ request('q') }}" placeholder="Cari nama, email, kode, atau BIB"
                   class="w-full border-0 bg-slate-50 py-2.5 pl-10 pr-3 text-sm ring-0 focus:ring-2 focus:ring-ink">
        </div>
        <select name="tahun" onchange="this.form.kategori.value=''; this.form.submit()" class="border-0 bg-slate-50 py-2.5 pl-3 pr-9 text-sm font-semibold focus:ring-2 focus:ring-ink">
            @foreach ($events as $e)
                <option value="{{ $e->year() }}" @selected($e->id === $event?->id)>{{ $e->year() }}</option>
            @endforeach
        </select>
        <select name="kategori" class=" border-0 bg-slate-50 py-2.5 pl-3 pr-9 text-sm focus:ring-2 focus:ring-ink">
            <option value="">Semua kategori</option>
            @foreach ($categories as $c)
                <option value="{{ $c->id }}" @selected(request('kategori') == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
        <button class=" bg-ink px-5 py-2.5 text-sm font-semibold text-white">Terapkan</button>
        @if (request()->hasAny(['q', 'kategori']))
            <a href="{{ route('admin.registrations.index', ['status' => request('status'), 'tahun' => request('tahun')]) }}" class=" px-4 py-2.5 text-sm font-semibold text-slate-500 hover:text-ink">Reset</a>
        @endif
    </form>

    {{-- Tabel --}}
    <div class="mt-4 overflow-hidden bg-white border border-ink/15">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Peserta</th>
                        <th class="px-5 py-3">Kategori</th>
                        <th class="px-5 py-3">BIB</th>
                        <th class="px-5 py-3">Jersey</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3">Daftar</th>
                        <th class="px-5 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($registrations as $r)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3">
                                <p class="font-semibold text-ink">{{ $r->full_name }}</p>
                                <p class="text-xs text-slate-500">{{ $r->code }} · {{ $r->email }}</p>
                            </td>
                            <td class="px-5 py-3"><span class=" px-2.5 py-1 text-xs font-bold text-ink {{ $r->category->accent()['bg'] }}">{{ $r->category->name }}</span></td>
                            <td class="px-5 py-3 font-mono font-bold text-ink">{{ $r->bib_number ?? '-' }}</td>
                            <td class="px-5 py-3 font-mono text-slate-600">{{ $r->jersey_size }}</td>
                            <td class="px-5 py-3"><span class="tag {{ $r->statusClasses() }}">{{ $r->statusLabel() }}</span></td>
                            <td class="whitespace-nowrap px-5 py-3 text-xs text-slate-500">{{ $r->created_at->format('d M Y, H:i') }}</td>
                            <td class="px-5 py-3 text-right">
                                <a href="{{ route('admin.registrations.show', $r) }}" class="whitespace-nowrap px-3 py-1.5 text-xs font-bold {{ $r->status === 'waiting' ? 'bg-flame text-white' : 'bg-slate-100 text-ink hover:bg-slate-200' }}">
                                    {{ $r->status === 'waiting' ? 'Cek bukti' : 'Detail' }}
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-12 text-center text-slate-500">Tidak ada data yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($registrations->hasPages())
            <div class="border-t border-slate-100 px-5 py-3">{{ $registrations->links() }}</div>
        @endif
    </div>
@endsection
