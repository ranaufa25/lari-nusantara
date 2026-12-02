@extends('layouts.admin')

@section('title', 'Hasil lomba')
@section('heading', 'Input hasil lomba')

@section('actions')
    <a href="{{ route('results', ['kategori' => $active?->id]) }}" target="_blank" class=" bg-white px-4 py-2.5 text-sm font-semibold text-ink border border-ink/15 hover:bg-slate-50">Lihat leaderboard publik</a>
@endsection

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="inline-flex bg-white p-1 border border-ink/15">
            @foreach ($categories as $c)
                <a href="{{ route('admin.results.index', ['kategori' => $c->id]) }}"
                   class=" px-5 py-2 text-sm font-bold {{ $active?->id === $c->id ? 'bg-ink text-white' : 'text-slate-500 hover:text-ink' }}">{{ $c->name }}</a>
            @endforeach
        </div>
        <p class="text-sm text-slate-500">Format waktu <span class="font-mono font-bold text-ink">JJ:MM:DD</span>, contoh 00:42:15. Kosongkan untuk menghapus.</p>
    </div>

    <form method="POST" action="{{ route('admin.results.store') }}" class="mt-4">
        @csrf
        <div class="overflow-hidden bg-white border border-ink/15">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-3">BIB</th>
                            <th class="px-5 py-3">Nama</th>
                            <th class="px-5 py-3">Gender</th>
                            <th class="px-5 py-3">Waktu finish</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($runners as $r)
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-2.5 font-mono font-bold text-ink">{{ $r->bib_number }}</td>
                                <td class="px-5 py-2.5 font-semibold text-ink">{{ $r->full_name }}</td>
                                <td class="px-5 py-2.5 text-slate-500">{{ $r->gender === 'P' ? 'Putri' : 'Putra' }}</td>
                                <td class="px-5 py-2.5">
                                    <input name="times[{{ $r->id }}]" value="{{ old('times.'.$r->id, $r->result?->finishTime()) }}" placeholder="--:--:--"
                                           class="w-32 border-0 bg-slate-50 px-3 py-2 font-mono text-sm font-bold text-ink border border-ink/15 focus:ring-2 focus:ring-ink">
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-5 py-12 text-center text-slate-500">Belum ada peserta lunas di kategori ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if ($runners->isNotEmpty())
            <div class="sticky bottom-4 mt-4 flex justify-end">
                <button class=" bg-ink px-6 py-3 text-sm font-bold text-white shadow-lg hover:bg-ink-3">Simpan semua waktu</button>
            </div>
        @endif
    </form>
@endsection
