<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Caveat:wght@600;700&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com?plugins=forms"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                fontFamily: {
                    sans: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui'],
                    hand: ['Caveat', 'cursive'],
                    mono: ['"JetBrains Mono"', 'ui-monospace'],
                },
                colors: {
                    ink: { DEFAULT: '#0B1220', 2: '#111A2E', 3: '#1B2742' },
                    volt: { DEFAULT: '#D4FF3F', soft: '#EEF6D2' },
                    flame: '#FF6B2C',
                    paper: '#F5F4EF',
                },
            },
        },
    };
</script>
<style type="text/tailwindcss">
    route-points { scrollbar-width: thin; scrollbar-color: rgba(255,255,255,.2) transparent; }
    @layer components {
        /* Tipografi */
        .display { @apply font-extrabold leading-[0.95] tracking-tight; }
        .eyebrow { @apply text-xs font-semibold uppercase tracking-[0.14em] text-slate-500; }
        .hand { @apply font-hand font-bold leading-none text-volt; }

        /* Tombol */
        .btn { @apply inline-flex items-center justify-center gap-2 rounded-full px-6 py-3 text-sm font-bold transition; }
        .btn-ink { @apply inline-flex items-center justify-center gap-2 rounded-full bg-ink px-6 py-3 text-sm font-bold text-white transition hover:bg-ink-3; }
        .btn-volt { @apply inline-flex items-center justify-center gap-2 rounded-full bg-volt px-6 py-3.5 text-sm font-bold text-ink transition hover:brightness-95 active:scale-[.98]; }
        .btn-line { @apply inline-flex items-center justify-center gap-2 rounded-full border border-current px-6 py-3 text-sm font-bold transition; }
        .btn-glass { @apply inline-flex items-center justify-center gap-2 rounded-full border border-white/15 bg-white/5 px-6 py-3 text-sm font-bold text-white backdrop-blur transition hover:bg-white/10; }

        /* Form terang (panel admin, kartu putih) */
        .label { @apply text-sm font-semibold text-ink; }
        .field { @apply mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-ink placeholder:text-slate-400 focus:border-ink focus:ring-0; }

        /* Form gelap (halaman peserta) */
        .label-d { @apply text-sm font-semibold text-white/80; }
        .field-d { @apply mt-1.5 block w-full rounded-2xl border border-white/10 bg-white/5 px-4 py-3.5 text-[15px] text-white placeholder:text-white/30 focus:border-volt focus:bg-white/10 focus:ring-0; }

        /* Kartu */
        .glass { @apply rounded-[1.75rem] border border-white/10 bg-white/[0.04] backdrop-blur-xl; }
        .panel { @apply rounded-2xl border border-slate-200 bg-white; }
        .tag { @apply inline-block whitespace-nowrap rounded-full px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-wide ring-1 ring-inset; }
    }

    /* Lubang peniti di kartu BIB */
    .bib-holes::before, .bib-holes::after {
        content: ''; position: absolute; top: 14px; width: 10px; height: 10px; border-radius: 9999px; background: #0B1220; opacity: .85;
    }
    .bib-holes::before { left: 14px; }
    .bib-holes::after { right: 14px; }

    /* Peta gelap */
    .leaflet-tile-pane { filter: brightness(.6) contrast(1.15); }
    .leaflet-container { background: #0B1220; font-family: "Plus Jakarta Sans", sans-serif; }
    .leaflet-control-attribution { background: rgba(11,18,32,.7) !important; color: #94a3b8 !important; }
    .leaflet-control-attribution a { color: #cbd5e1 !important; }
    .leaflet-bar a { background: #111A2E !important; color: #fff !important; border-color: rgba(255,255,255,.1) !important; }
    .km-pill { background: #fff; color: #0B1220; font: 700 11px/1 "Plus Jakarta Sans", sans-serif; padding: 5px 8px; border-radius: 8px; white-space: nowrap; box-shadow: 0 4px 14px rgba(0,0,0,.45); transform: translate(-50%, -130%); display: inline-block; }
    .km-dot { width: 10px; height: 10px; border-radius: 9999px; background: #D4FF3F; box-shadow: 0 0 0 3px #0B1220; }
    .runner-dot { width: 16px; height: 16px; border-radius: 9999px; background: #D4FF3F; box-shadow: 0 0 0 4px rgba(212,255,63,.25), 0 0 18px 4px rgba(212,255,63,.55); }
    .leaflet-tooltip { background: #111A2E; color: #fff; border: 1px solid rgba(255,255,255,.12); border-radius: 10px; font-weight: 600; }
    .leaflet-tooltip-top:before { border-top-color: #111A2E; }
</style>
