@extends('layouts.app')

@section('title', $event->name)

@push('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@endpush

@php
    $open = $event->isRegistrationOpen();
    $first = $categories->first();
    $ribbon = 'SEMARANG CITY RUN '.$event->year().' · '.$categories->map(fn ($c) => $c->name.' '.strtoupper($c->title))->join(' · ').' · ';
@endphp

@section('content')
    {{-- HERO --}}
    <section class="relative overflow-hidden">
        <div class="mx-auto grid max-w-6xl items-center gap-6 px-5 pb-10 pt-10 lg:grid-cols-[1.05fr_1fr] lg:pt-16">
            <div class="relative z-10">
                <p class="hand -rotate-3 text-3xl">Langkah kecil,<br>kota yang lebih sehat.</p>
                <h1 class="display mt-5 text-[3.4rem] sm:text-7xl">
                    Lari bareng,<br>rayakan <span class="text-volt">Semarang.</span>
                </h1>
                <p class="mt-5 max-w-md text-lg leading-relaxed text-white/60">{{ $event->description }}</p>

                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="#kategori" class="btn-volt px-7">
                        Daftar sekarang
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-6-6l6 6-6 6"/></svg>
                    </a>
                    <a href="#rute" class="btn-glass">Lihat rute</a>
                </div>

                <dl class="mt-10 grid max-w-md grid-cols-3 divide-x divide-white/10 rounded-2xl border border-white/10 bg-white/[0.03] py-4 text-center">
                    <div>
                        <dt class="text-xs text-white/50">Tanggal</dt>
                        <dd class="mt-1 font-bold">{{ $event->event_date->translatedFormat('d M Y') }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-white/50">Start</dt>
                        <dd class="mt-1 font-bold">Simpang Lima</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-white/50">Pelari</dt>
                        <dd class="mt-1 font-bold">{{ number_format($totalRunners, 0, ',', '.') }}</dd>
                    </div>
                </dl>
            </div>

            {{-- Pita lime + kartu BIB --}}
            <div class="relative h-[460px] sm:h-[560px]">
                <svg viewBox="0 0 600 620" class="absolute inset-0 h-full w-full" preserveAspectRatio="xMidYMid meet" aria-hidden="true">
                    <defs>
                        <path id="ribbon" d="M -60 140 C 140 40, 330 150, 300 300 S 140 520, 380 560 S 640 470, 700 380" />
                    </defs>
                    <use href="#ribbon" fill="none" stroke="#EEF6D2" stroke-width="96" stroke-linecap="round" opacity="0.18" transform="translate(30 40) rotate(4 300 300)" />
                    <use href="#ribbon" fill="none" stroke="#D4FF3F" stroke-width="92" stroke-linecap="round" />
                    <text font-family="Plus Jakarta Sans" font-weight="800" font-size="30" letter-spacing="2" fill="#0B1220" dominant-baseline="middle">
                        <textPath href="#ribbon" startOffset="2%">{{ $ribbon }}{{ $ribbon }}</textPath>
                    </text>
                </svg>

                <div class="bib-holes absolute left-1/2 top-1/2 w-[260px] -translate-x-1/2 -translate-y-1/2 rotate-[-7deg] rounded-3xl bg-white p-6 pt-8 text-ink shadow-2xl sm:w-[300px]">
                    <div class="flex items-center justify-between text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <span>Semarang City Run</span><span>{{ $event->year() }}</span>
                    </div>
                    <p class="mt-3 text-center font-mono text-[4.5rem] font-bold leading-none tracking-tight sm:text-[5.5rem]">{{ $first?->bib_start ?? '10001' }}</p>
                    <div class="mt-4 flex gap-2">
                        @foreach ($categories as $c)
                            <span class="flex-1 rounded-full py-1.5 text-center text-xs font-extrabold {{ $c->theme === 'orange' ? 'bg-flame text-white' : 'bg-volt' }}">{{ $c->name }}</span>
                        @endforeach
                    </div>
                </div>

                <p class="hand absolute bottom-10 left-2 rotate-[-8deg] text-2xl sm:text-3xl">BIB-mu<br>menunggu!</p>
                <div class="absolute right-0 top-6 rounded-2xl border border-white/10 bg-ink/80 px-4 py-3 backdrop-blur">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-white/50">Menuju race day</p>
                    <p id="countdown" data-target="{{ $event->event_date->format('Y-m-d') }}T05:00:00+07:00" class="mt-0.5 font-mono text-lg font-bold text-volt">--</p>
                </div>
            </div>
        </div>
    </section>

    {{-- KATEGORI --}}
    <section id="kategori" class="mx-auto max-w-6xl scroll-mt-24 px-5 pt-20">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <h2 class="display text-5xl sm:text-6xl">Pilih <span class="text-volt">tantanganmu.</span></h2>
            <p class="hand rotate-[-4deg] text-3xl">Mulai dari 10K,<br>taklukkan 21K!</p>
        </div>

        <div class="mt-10 grid gap-6 md:grid-cols-2">
            @foreach ($categories as $c)
                @php($lime = $c->theme !== 'orange')
                <article class="relative flex flex-col overflow-hidden rounded-[2rem] p-7 text-ink {{ $lime ? 'bg-volt' : 'bg-volt-soft' }}">
                    <p class="font-hand text-3xl font-bold leading-none {{ $lime ? 'text-ink/70' : 'text-flame' }} rotate-[-4deg]">{{ $lime ? 'Just run!' : 'Push your limit!' }}</p>
                    <div class="mt-4 flex items-end justify-between gap-4">
                        <div>
                            <p class="display text-[6.5rem] leading-[0.8]">{{ $c->name }}</p>
                            <p class="mt-3 text-2xl font-extrabold">{{ $c->title }}</p>
                        </div>
                        @if ($c->remaining() > 0 && $open)
                            <a href="{{ route('registration.create', $c) }}" aria-label="Daftar {{ $c->name }}"
                               class="grid h-16 w-16 shrink-0 place-items-center rounded-full bg-ink text-volt transition hover:scale-105">
                                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M9 7h8v8"/></svg>
                            </a>
                        @endif
                    </div>

                    <dl class="mt-7 grid grid-cols-3 divide-x divide-ink/15 rounded-2xl bg-ink/[0.06] py-4 text-center">
                        <div><dt class="text-xs text-ink/60">Jarak</dt><dd class="mt-0.5 font-extrabold">{{ $c->distanceLabel() }}</dd></div>
                        <div><dt class="text-xs text-ink/60">Level</dt><dd class="mt-0.5 font-extrabold">{{ $c->levelLabel() }}</dd></div>
                        <div><dt class="text-xs text-ink/60">Cut-off</dt><dd class="mt-0.5 font-extrabold">{{ $c->cutoffLabel() }}</dd></div>
                    </dl>

                    <div class="mt-6 flex items-center justify-between text-sm">
                        <span class="font-semibold text-ink/70">Flag-off {{ $c->startTimeLabel() }}</span>
                        <span class="font-semibold {{ $c->remaining() < 30 ? 'text-rose-600' : 'text-ink/70' }}">Sisa {{ $c->remaining() }} slot</span>
                    </div>
                    <div class="mt-2 h-2 overflow-hidden rounded-full bg-ink/10">
                        <div class="h-full rounded-full {{ $lime ? 'bg-ink' : 'bg-flame' }}" style="width: {{ $c->fillPercent() }}%"></div>
                    </div>

                    <div class="mt-7 flex items-center justify-between gap-4">
                        <p class="text-3xl font-extrabold">{{ $c->priceLabel() }}</p>
                        @if ($c->remaining() > 0 && $open)
                            <a href="{{ route('registration.create', $c) }}" class="btn-ink">Daftar {{ $c->name }}</a>
                        @else
                            <span class="btn bg-ink/10 text-ink/40">{{ $c->remaining() > 0 ? 'Ditutup' : 'Sold out' }}</span>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- RUTE --}}
    <section id="rute" class="mx-auto max-w-6xl scroll-mt-24 px-5 pt-24">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <h2 class="display text-5xl sm:text-6xl">Rute <span class="text-volt">lari.</span></h2>
            <p class="max-w-sm text-white/60">Titik hijau yang bergerak menunjukkan arah lari. Label putih menandai setiap kilometer.</p>
        </div>

        <div class="relative isolate mt-8 overflow-hidden rounded-[2rem] border border-white/10">
            <div class="isolate">
                <div id="route-map" class="h-[460px] w-full sm:h-[600px]"></div>
            </div>

            {{-- Kontrol atas --}}
            <div class="pointer-events-none absolute inset-x-0 top-0 z-[500] flex flex-wrap items-start justify-between gap-3 p-4">
                <div class="pointer-events-auto inline-flex rounded-full border border-white/10 bg-ink/80 p-1 backdrop-blur">
                    @foreach ($categories as $c)
                        <button type="button" data-route="{{ $c->id }}" class="route-tab rounded-full px-4 py-2 text-sm font-bold">{{ $c->name }} {{ $c->title }}</button>
                    @endforeach
                </div>
                <span class="hidden rounded-full border border-white/10 bg-ink/80 px-4 py-2.5 text-sm font-semibold backdrop-blur sm:inline-block">
                    {{ $event->event_date->translatedFormat('l, d M Y') }} &nbsp;|&nbsp; <span id="route-flagoff">-</span>
                </span>
            </div>

            {{-- Kartu info (di atas peta pada layar besar) --}}
            <div class="glass z-[500] m-4 p-6 lg:absolute lg:bottom-0 lg:left-0 lg:w-[340px] lg:bg-ink/80">
                <p class="flex items-baseline gap-2">
                    <span id="route-km" class="display text-6xl">-</span>
                    <span class="text-white/60">km <span id="route-title"></span></span>
                </p>
                <ol id="route-points" class="mt-5 max-h-60 divide-y divide-white/10 overflow-y-auto text-sm"></ol>
                <p class="mt-4 text-xs text-white/40">Rute ilustrasi. Rute resmi dan penutupan jalan diumumkan panitia H-7.</p>
            </div>
        </div>
    </section>

    {{-- ALUR --}}
    <section class="mx-auto max-w-6xl px-5 pt-24">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <h2 class="display text-5xl sm:text-6xl">Cara <span class="text-volt">daftar.</span></h2>
            <p class="hand rotate-[-3deg] text-3xl">Cuma 4 langkah!</p>
        </div>
        <ol class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['Isi formulir', 'Pilih kategori lalu isi data diri dan ukuran jersey. Bisa masuk dengan Google supaya terisi otomatis.'],
                ['Bayar', 'Scan QRIS atau transfer sesuai nominal, termasuk 3 digit kode unik.'],
                ['Upload bukti', 'Unggah screenshot pembayaran. Panitia memverifikasi maksimal 1x24 jam.'],
                ['Terima BIB', 'Nomor BIB terbit otomatis dan bisa dicek kapan saja dengan kode pendaftaran.'],
            ] as $i => [$title, $desc])
                <li class="glass p-6">
                    <span class="grid h-11 w-11 place-items-center rounded-full bg-volt text-lg font-extrabold text-ink">{{ $i + 1 }}</span>
                    <h3 class="mt-5 text-lg font-bold">{{ $title }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-white/60">{{ $desc }}</p>
                </li>
            @endforeach
        </ol>
    </section>

    <script>
        // Hitung mundur race day
        (function () {
            const el = document.getElementById('countdown');
            if (!el) return;
            const target = new Date(el.dataset.target).getTime();
            const pad = n => String(n).padStart(2, '0');
            function tick() {
                let s = Math.max(0, Math.floor((target - Date.now()) / 1000));
                const d = Math.floor(s / 86400); s %= 86400;
                const h = Math.floor(s / 3600); s %= 3600;
                const m = Math.floor(s / 60);
                el.textContent = d + ' hari ' + pad(h) + ':' + pad(m) + ':' + pad(s % 60);
            }
            tick(); setInterval(tick, 1000);
        })();

        // Peta rute gelap
        (function () {
            const ROUTES = @json($mapData);
            const el = document.getElementById('route-map');
            if (!el || !window.L || !ROUTES.length) return;

            const map = L.map(el, { scrollWheelZoom: false, zoomControl: false }).setView([-6.98, 110.415], 14);
            L.control.zoom({ position: 'bottomright' }).addTo(map);
            L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Canvas/World_Dark_Gray_Base/MapServer/tile/{z}/{y}/{x}', {
                maxZoom: 16,
                attribution: 'Tiles &copy; Esri &mdash; Esri, HERE, Garmin, &copy; OpenStreetMap contributors',
            }).addTo(map);
            L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Canvas/World_Dark_Gray_Reference/MapServer/tile/{z}/{y}/{x}', {
                maxZoom: 16,
            }).addTo(map);

            const layer = L.layerGroup().addTo(map);
            const cache = {};
            let anim = null;

            // Sambungkan titik rute mengikuti jalan (routing pejalan kaki OSM). Kalau gagal, pakai garis lurus.
            async function buildLine(route) {
                if (cache[route.id]) return cache[route.id];
                                let latlngs = route.points.map(p => [p.lat, p.lng]);
                if (route.path && route.path.length) {
                    latlngs = route.path;          // jalur tersimpan di database
                } else try {
                    const coords = route.points.map(p => p.lng.toFixed(5) + ',' + p.lat.toFixed(5)).join(';');
                    const res = await fetch('https://routing.openstreetmap.de/routed-foot/route/v1/driving/' + coords + '?overview=full&geometries=geojson');
                    const data = await res.json();
                    if (data.code !== 'Ok') throw new Error(data.code);
                    latlngs = data.routes[0].geometry.coordinates.map(c => [c[1], c[0]]);
                } catch (e) { /* pakai garis lurus */ }

                // Jarak kumulatif setiap titik (meter), dipakai untuk label km dan animasi
                const cum = [0];
                for (let i = 1; i < latlngs.length; i++) cum.push(cum[i - 1] + map.distance(latlngs[i - 1], latlngs[i]));
                return cache[route.id] = { latlngs, cum, total: cum[cum.length - 1] };
            }

            function pointAt(line, d) {
                const { latlngs, cum } = line;
                let i = cum.findIndex(c => c >= d);
                if (i <= 0) return L.latLng(latlngs[Math.max(i, 0)]);
                const t = (d - cum[i - 1]) / ((cum[i] - cum[i - 1]) || 1);
                return L.latLng(
                    latlngs[i - 1][0] + (latlngs[i][0] - latlngs[i - 1][0]) * t,
                    latlngs[i - 1][1] + (latlngs[i][1] - latlngs[i - 1][1]) * t,
                );
            }

            async function show(id) {
                const route = ROUTES.find(r => r.id === id) || ROUTES[0];
                document.querySelectorAll('.route-tab').forEach(t => {
                    const on = Number(t.dataset.route) === route.id;
                    t.classList.toggle('bg-volt', on);
                    t.classList.toggle('text-ink', on);
                    t.classList.toggle('text-white/70', !on);
                });
                document.getElementById('route-title').textContent = route.title;
                document.getElementById('route-flagoff').textContent = 'Flag-off ' + route.flagoff;
                if (!route.points.length) return;

                const line = await buildLine(route);
                layer.clearLayers();
                if (anim) cancelAnimationFrame(anim);

                // Garis rute dengan efek glow
                L.polyline(line.latlngs, { color: route.color, weight: 14, opacity: 0.15 }).addTo(layer);
                L.polyline(line.latlngs, { color: route.color, weight: 4, opacity: 1 }).addTo(layer);

                // Label setiap kilometer
                const step = line.total > 15000 ? 5000 : 2000;
                for (let d = step; d < line.total - 300; d += step) {
                    const p = pointAt(line, d);
                    L.marker(p, { icon: L.divIcon({ className: '', html: '<span class="km-dot"></span>', iconSize: [10, 10], iconAnchor: [5, 5] }), interactive: false }).addTo(layer);
                    L.marker(p, { icon: L.divIcon({ className: '', html: '<span class="km-pill">' + (d / 1000) + ' km</span>', iconSize: [0, 0] }), interactive: false }).addTo(layer);
                }

                // Penanda titik penting
                const list = document.getElementById('route-points');
                list.innerHTML = '';
                const seen = new Set();
                let n = 0;
                route.points.forEach((p, i) => {
                    if (!p.name || seen.has(p.name)) return;
                    seen.add(p.name);
                    const isStart = i === 0;
                    L.circleMarker([p.lat, p.lng], {
                        radius: isStart ? 9 : 6, color: '#0B1220', weight: 3,
                        fillColor: isStart ? route.color : '#ffffff', fillOpacity: 1,
                    }).bindTooltip(p.name, { direction: 'top', offset: [0, -6] }).addTo(layer);

                    const li = document.createElement('li');
                    li.className = 'flex items-center gap-3 py-2.5';
                    const num = document.createElement('span');
                    num.className = 'grid h-6 w-6 shrink-0 place-items-center rounded-full text-[10px] font-extrabold ' + (isStart ? 'bg-volt text-ink' : 'bg-white/10 text-white');
                    num.textContent = isStart ? 'S' : ++n;
                    const name = document.createElement('span');
                    name.className = 'text-white/80';
                    name.textContent = p.name;
                    li.append(num, name);
                    list.appendChild(li);
                });

                // Titik "pelari" bergerak menunjukkan arah lari
                const runner = L.marker(line.latlngs[0], {
                    icon: L.divIcon({ className: '', html: '<span class="runner-dot"></span>', iconSize: [16, 16], iconAnchor: [8, 8] }),
                    interactive: false, zIndexOffset: 1000,
                }).addTo(layer);
                const duration = Math.max(14000, line.total * 1.1);
                const startAt = performance.now();
                (function frame(now) {
                    const d = ((now - startAt) % duration) / duration * line.total;
                    runner.setLatLng(pointAt(line, d));
                    anim = requestAnimationFrame(frame);
                })(startAt);

                document.getElementById('route-km').textContent = (line.total / 1000).toFixed(1).replace('.', ',');
                const wide = window.innerWidth >= 1024;
                map.fitBounds(L.polyline(line.latlngs).getBounds(), wide
                    ? { paddingTopLeft: [400, 90], paddingBottomRight: [60, 60] }
                    : { padding: [40, 40] });
                            }

            document.querySelectorAll('.route-tab').forEach(t => t.addEventListener('click', () => show(Number(t.dataset.route))));
            show(ROUTES[0].id);
        })();
    </script>
@endsection
