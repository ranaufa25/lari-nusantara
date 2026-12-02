@extends('layouts.admin')

@section('title', $registration->full_name)
@section('eyebrow', $registration->code)
@section('heading', $registration->full_name)

@section('actions')
    <div class="flex items-center gap-2">
        <span class="tag {{ $registration->statusClasses() }}">{{ $registration->statusLabel() }}</span>
        <a href="{{ route('admin.registrations.index') }}" class=" bg-white px-4 py-2 text-sm font-semibold text-ink border border-ink/15 hover:bg-slate-50">Kembali</a>
    </div>
@endsection

@section('content')
    @php($cat = $registration->category)

    <div class="grid gap-6 xl:grid-cols-[1fr_1.3fr]">
        <div class="space-y-6">
            {{-- Kartu BIB --}}
            <div class="bib-holes relative overflow-hidden bg-white p-6 text-center border border-ink/15">
                <div class="absolute inset-x-0 top-0 h-2 {{ $cat->accent()['bg'] }}"></div>
                <p class="mt-2 text-xs font-bold uppercase tracking-widest text-slate-500">Nomor BIB · {{ $cat->name }}</p>
                <p class="mt-2 font-mono text-6xl font-bold text-ink">{{ $registration->bib_number ?? '----' }}</p>
                <p class="mt-2 text-xs text-slate-500">{{ $registration->bib_number ? 'Terbit '.$registration->paid_at?->format('d M Y H:i') : 'Terbit otomatis setelah pembayaran disetujui' }}</p>
                @if ($registration->result)
                    <p class="mt-4 inline-block bg-ink px-4 py-1.5 font-mono text-sm font-bold text-volt">Finish {{ $registration->result->finishTime() }}</p>
                @endif
            </div>

            <div class=" bg-white p-6 border border-ink/15">
                <h2 class="font-bold text-ink">Data peserta</h2>
                <dl class="mt-4 divide-y divide-slate-100 text-sm">
                    @foreach ([
                        'Email' => $registration->email,
                        'Akun' => $registration->participant ? 'Login Google ('.$registration->participant->email.')' : 'Tanpa akun',
                        'No. HP' => $registration->phone,
                        'Jenis kelamin' => $registration->genderLabel(),
                        'Tanggal lahir' => $registration->birth_date->format('d M Y').' ('.$registration->birth_date->age.' th)',
                        'Ukuran jersey' => $registration->jersey_size,
                        'Kontak darurat' => $registration->emergency_name.' · '.$registration->emergency_phone,
                        'Total bayar' => $registration->totalLabel().' (kode unik '.$registration->unique_code.')',
                        'Tanggal daftar' => $registration->created_at->format('d M Y, H:i'),
                    ] as $k => $v)
                        <div class="flex justify-between gap-4 py-2.5">
                            <dt class="text-slate-500">{{ $k }}</dt>
                            <dd class="text-right font-medium text-ink">{{ $v }}</dd>
                        </div>
                    @endforeach
                </dl>
                @if ($registration->status !== 'cancelled' && $registration->status !== 'paid')
                    <form method="POST" action="{{ route('admin.registrations.cancel', $registration) }}" onsubmit="return confirm('Batalkan pendaftaran ini? Slot kuota akan dikembalikan.')" class="mt-4 border-t border-slate-100 pt-4">
                        @csrf
                        <button class="text-sm font-semibold text-rose-600 hover:text-rose-700">Batalkan pendaftaran</button>
                    </form>
                @endif
            </div>
        </div>

        {{-- Riwayat pembayaran --}}
        <div class="space-y-4">
            <h2 class="font-bold text-ink">Riwayat pembayaran</h2>
            @forelse ($registration->payments as $p)
                <div class="overflow-hidden bg-white ring-1 {{ $p->status === 'pending' ? 'ring-2 ring-flame' : 'ring-slate-200' }}">
                    <div class="grid gap-0 sm:grid-cols-[200px_1fr]">
                        <a href="{{ route('admin.payments.proof', $p) }}" target="_blank" class="group relative block bg-slate-100">
                            @if ($p->isPdf())
                                <div class="grid h-full min-h-[200px] place-items-center text-sm font-bold text-slate-500">PDF · buka</div>
                            @else
                                <img src="{{ route('admin.payments.proof', $p) }}" alt="Bukti transfer" class="h-full max-h-72 w-full object-cover object-top">
                            @endif
                            <span class="absolute inset-x-0 bottom-0 bg-ink/80 py-1.5 text-center text-xs font-semibold text-white opacity-0 transition group-hover:opacity-100">Perbesar</span>
                        </a>
                        <div class="p-5">
                            <div class="flex items-center justify-between">
                                <p class="text-xl font-extrabold text-ink">Rp {{ number_format($p->amount, 0, ',', '.') }}</p>
                                <span class="tag {{ $p->statusClasses() }}">{{ $p->statusLabel() }}</span>
                            </div>
                            <dl class="mt-3 space-y-1 text-sm">
                                <div class="flex gap-2"><dt class="w-28 text-slate-500">Metode</dt><dd class="font-medium text-ink">{{ $p->methodLabel() }}</dd></div>
                                <div class="flex gap-2"><dt class="w-28 text-slate-500">Dari</dt><dd class="font-medium text-ink">{{ $p->bank_name }} · {{ $p->account_name }}</dd></div>
                                <div class="flex gap-2"><dt class="w-28 text-slate-500">Diunggah</dt><dd class="text-ink">{{ $p->created_at->format('d M Y, H:i') }}</dd></div>
                                @if ($p->verified_at)
                                    <div class="flex gap-2"><dt class="w-28 text-slate-500">Diproses</dt><dd class="text-ink">{{ $p->verified_at->format('d M Y, H:i') }} oleh {{ $p->verifier?->name ?? '-' }}</dd></div>
                                @endif
                                @if ($p->note)
                                    <div class="flex gap-2"><dt class="w-28 text-slate-500">Catatan</dt><dd class="text-rose-600">{{ $p->note }}</dd></div>
                                @endif
                            </dl>

                            @if ($p->status === 'pending')
                                <div class="mt-5 space-y-3 border-t border-slate-100 pt-4">
                                    <p class="text-xs text-slate-500">Cari nominal <b class="text-ink">{{ $registration->totalLabel() }}</b> di mutasi QRIS/rekening. Kode unik {{ $registration->unique_code }} membuat nominal ini berbeda dari peserta lain.</p>
                                    <form method="POST" action="{{ route('admin.payments.approve', $p) }}">
                                        @csrf
                                        <button class="w-full bg-emerald-600 py-2.5 text-sm font-bold text-white hover:bg-emerald-700">Setujui &amp; terbitkan BIB</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.payments.reject', $p) }}" class="flex gap-2">
                                        @csrf
                                        <input name="note" placeholder="Alasan penolakan" class="flex-1 border-0 bg-slate-50 px-4 py-2.5 text-sm border border-ink/15 focus:ring-2 focus:ring-rose-500">
                                        <button class=" bg-rose-50 px-4 py-2.5 text-sm font-bold text-rose-700 ring-1 ring-rose-200 hover:bg-rose-100">Tolak</button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class=" bg-white p-10 text-center border border-ink/15">
                    <p class="font-semibold text-ink">Belum ada pembayaran</p>
                    <p class="mt-1 text-sm text-slate-500">Peserta belum mengunggah bukti transfer.</p>
                </div>
            @endforelse
        </div>
    </div>
@endsection
