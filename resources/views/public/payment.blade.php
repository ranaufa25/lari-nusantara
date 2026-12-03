@extends('layouts.app')

@section('title', 'Pembayaran '.$registration->code)

@section('inline-flash', '1')

@php
    $cat = $registration->category;
    $last = $registration->payments->first();
    $method = old('method', 'qris');
    $total = number_format($registration->totalAmount(), 0, ',', '.');
@endphp

@section('content')
    <div class="mx-auto max-w-6xl px-5 pt-10">
        <p class="text-sm font-semibold text-white/50">Langkah 2 dari 4 &middot; <span class="font-mono text-volt">{{ $registration->code }}</span></p>
        <div class="mt-3 flex flex-wrap items-end justify-between gap-4">
            <h1 class="display text-5xl sm:text-6xl">Selesaikan <span class="text-volt">pembayaran.</span></h1>
            <p class="hand rotate-[-3deg] text-3xl">Hampir sampai garis finish!</p>
        </div>
        <div class="mt-4 flex flex-wrap items-center gap-3">
            <a href="{{ $registration->whatsappLink() }}" target="_blank" rel="noopener" class="btn-glass">
                <svg class="h-4 w-4 text-[#25D366]" viewBox="0 0 24 24" fill="currentColor"><path d="M17.5 14.4c-.3-.1-1.8-.9-2-1-.3-.1-.5-.1-.7.1-.2.3-.8 1-.9 1.2-.2.2-.3.2-.6.1-.3-.1-1.3-.5-2.4-1.5-.9-.8-1.5-1.8-1.7-2.1-.2-.3 0-.5.1-.6l.4-.5c.1-.2.2-.3.3-.5.1-.2 0-.4 0-.5l-.9-2.2c-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.5.1-.8.4-.3.3-1 1-1 2.5s1.1 2.9 1.2 3.1c.1.2 2.1 3.2 5.1 4.5.7.3 1.3.5 1.7.6.7.2 1.4.2 1.9.1.6-.1 1.8-.7 2-1.4.2-.7.2-1.3.2-1.4-.1-.1-.3-.2-.6-.3zM12 2a10 10 0 00-8.6 15.1L2 22l5-1.3A10 10 0 1012 2z"/></svg>
                Simpan ke WhatsApp
            </a>
            <p class="text-sm text-white/40">Simpan kode <span class="font-mono text-white">{{ $registration->code }}</span> supaya bisa cek nomor BIB nanti.</p>
        </div>
        <ol class="mt-8 grid grid-cols-4 gap-2">
            @foreach (['Daftar', 'Bayar', 'Verifikasi', 'BIB terbit'] as $i => $label)
                <li>
                    <div class="h-1.5 rounded-full {{ $i <= 1 ? 'bg-volt' : 'bg-white/10' }}"></div>
                    <p class="mt-2 text-xs font-semibold {{ $i <= 1 ? 'text-white' : 'text-white/40' }}">{{ $label }}</p>
                </li>
            @endforeach
        </ol>
    </div>

    <div class="mx-auto mt-10 max-w-6xl px-5">
        @include('partials.flash', ['dark' => true])

        @if ($registration->status === 'rejected' && $last?->note)
            <div class="mb-6 rounded-2xl border border-rose-400/30 bg-rose-500/10 px-4 py-3 text-sm text-rose-200">
                <p class="font-semibold">Bukti sebelumnya ditolak panitia</p>
                <p class="mt-0.5">{{ $last->note }} Silakan unggah ulang bukti yang benar.</p>
            </div>
        @endif

        <div class="grid gap-8 lg:grid-cols-[1fr_380px]">
            <div class="space-y-6">
                {{-- Nominal --}}
                <div class="glass p-6 sm:p-8">
                    <p class="text-sm text-white/50">Total yang harus dibayar</p>
                    <div class="mt-2 flex flex-wrap items-end justify-between gap-4">
                        <p class="display text-6xl sm:text-7xl">Rp {{ substr($total, 0, -3) }}<span class="text-volt">{{ substr($total, -3) }}</span></p>
                        <button type="button" onclick="copyAmount(this)" data-amount="{{ $registration->totalAmount() }}" class="btn-glass px-4 py-2">Salin nominal</button>
                    </div>
                    <p class="mt-4 text-sm text-white/60">{{ $cat->priceLabel() }} + kode unik <b class="text-volt">{{ $registration->unique_code }}</b>. Bayar tepat sampai 3 digit terakhir supaya pembayaranmu cepat dikenali panitia.</p>
                    @if ($registration->status === 'pending')
                        <p class="mt-4 rounded-xl bg-amber-400/10 px-4 py-2.5 text-sm font-medium text-amber-200">Batas bayar: {{ $registration->paymentDeadline()->translatedFormat('l, d M Y, H:i') }} WIB</p>
                    @endif
                </div>

                {{-- Metode --}}
                <div class="glass p-6 sm:p-8">
                    <div class="inline-flex rounded-full border border-white/10 bg-white/5 p-1" role="tablist">
                        <button type="button" data-tab="qris" class="method-tab rounded-full px-5 py-2 text-sm font-bold">QRIS</button>
                        <button type="button" data-tab="transfer" class="method-tab rounded-full px-5 py-2 text-sm font-bold">Transfer bank</button>
                    </div>

                    <div data-panel="qris" class="method-panel mt-6 grid gap-8 sm:grid-cols-[240px_1fr]">
                        <div class="rounded-3xl bg-white p-3">
                            <img src="{{ asset(config('race.qris_image')) }}" alt="QRIS pembayaran" class="w-full rounded-2xl">
                        </div>
                        <ol class="space-y-4 text-[15px] text-white/70">
                            @foreach ([
                                'Buka m-banking atau e-wallet (GoPay, OVO, DANA, ShopeePay, dan lainnya).',
                                'Pilih menu Scan atau QRIS, lalu arahkan kamera ke kode di samping.',
                                'Masukkan nominal Rp '.$total.' persis, lalu bayar.',
                                'Screenshot bukti pembayaran, lalu unggah lewat formulir.',
                            ] as $i => $text)
                                <li class="flex gap-3">
                                    <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-volt text-xs font-extrabold text-ink">{{ $i + 1 }}</span>
                                    <span class="pt-0.5">{{ $text }}</span>
                                </li>
                            @endforeach
                        </ol>
                    </div>

                    <div data-panel="transfer" class="method-panel mt-6 hidden">
                        <div class="rounded-2xl bg-white/5 p-5">
                            <p class="text-sm text-white/50">{{ $bank['name'] }}</p>
                            <p class="mt-1 font-mono text-2xl font-bold">{{ $bank['number'] }}</p>
                            <p class="text-white/60">a.n. {{ $bank['holder'] }}</p>
                        </div>
                        <p class="mt-4 text-[15px] text-white/70">Transfer sebesar <b class="text-white">Rp {{ $total }}</b>, lalu unggah bukti transfernya.</p>
                    </div>
                </div>
            </div>

            {{-- Upload --}}
            <div class="lg:sticky lg:top-24 lg:self-start">
                <form method="POST" action="{{ route('registration.pay', $registration->code) }}" enctype="multipart/form-data" class="glass space-y-4 p-6">
                    @csrf
                    <input type="hidden" name="method" id="method" value="{{ $method }}">
                    <h2 class="text-xl font-bold">Upload bukti</h2>
                    <div>
                        <label class="label-d" for="bank_name">Aplikasi / bank yang dipakai</label>
                        <input id="bank_name" name="bank_name" value="{{ old('bank_name') }}" class="field-d" placeholder="GoPay, DANA, BCA, ..." required>
                        @error('bank_name')<p class="mt-1 text-xs text-rose-300">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="label-d" for="account_name">Nama pemilik akun</label>
                        <input id="account_name" name="account_name" value="{{ old('account_name', $registration->full_name) }}" class="field-d" required>
                        @error('account_name')<p class="mt-1 text-xs text-rose-300">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="label-d" for="proof">Bukti pembayaran</label>
                        <label for="proof" class="mt-1.5 flex cursor-pointer flex-col items-center justify-center rounded-2xl border-2 border-dashed border-white/15 px-4 py-8 text-center transition hover:border-volt hover:bg-white/5">
                            <svg class="h-8 w-8 text-white/40" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                            <span id="proof-name" class="mt-2 text-sm font-bold">Pilih screenshot / file</span>
                            <span class="text-xs text-white/40">JPG, PNG, atau PDF, maks. 2 MB</span>
                        </label>
                        <input id="proof" type="file" name="proof" accept=".jpg,.jpeg,.png,.pdf" class="sr-only" required
                               onchange="document.getElementById('proof-name').textContent = this.files[0]?.name || 'Pilih screenshot / file'">
                        @error('proof')<p class="mt-1 text-xs text-rose-300">{{ $message }}</p>@enderror
                    </div>
                    <button class="btn-volt w-full">Kirim bukti pembayaran</button>
                    <p class="text-xs leading-relaxed text-white/40">Mau bayar nanti? Buka lagi lewat menu <a href="{{ route('registration.check') }}" class="font-semibold text-white underline">Cek status</a> dengan kode {{ $registration->code }}.</p>
                </form>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const tabs = document.querySelectorAll('.method-tab');
            const panels = document.querySelectorAll('.method-panel');
            const input = document.getElementById('method');
            function show(name) {
                input.value = name;
                tabs.forEach(t => {
                    const on = t.dataset.tab === name;
                    t.classList.toggle('bg-volt', on);
                    t.classList.toggle('text-ink', on);
                    t.classList.toggle('text-white/60', !on);
                });
                panels.forEach(p => p.classList.toggle('hidden', p.dataset.panel !== name));
            }
            tabs.forEach(t => t.addEventListener('click', () => show(t.dataset.tab)));
            show(input.value || 'qris');
        })();

        function copyAmount(btn) {
            navigator.clipboard?.writeText(btn.dataset.amount).then(() => {
                btn.textContent = 'Tersalin';
                setTimeout(() => btn.textContent = 'Salin nominal', 1500);
            });
        }
    </script>
@endsection