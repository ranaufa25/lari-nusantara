<span class="inline-flex items-center gap-2.5">
    <span class="grid h-9 w-9 place-items-center rounded-xl bg-volt text-ink">
        <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="14" cy="4" r="2"/><path d="M8 21l3-6 3 2v4"/><path d="M6 12l3-3 4 1 3 3 3 1"/><path d="M11 15l-1-5"/>
        </svg>
    </span>
    <span class="leading-tight">
        <span class="block text-[15px] font-extrabold tracking-tight {{ ($dark ?? false) ? 'text-white' : 'text-ink' }}">Semarang City Run</span>
        <span class="block text-[11px] font-medium {{ ($dark ?? false) ? 'text-white/50' : 'text-slate-500' }}">by {{ config('race.organizer') }}</span>
    </span>
</span>
