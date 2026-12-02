@php($onDark = $dark ?? false)
@if (session('success'))
    <div class="mb-6 flex items-start gap-3 rounded-2xl px-4 py-3 text-sm font-medium {{ $onDark ? 'border border-volt/30 bg-volt/10 text-volt' : 'border border-emerald-200 bg-emerald-50 text-emerald-800' }}">
        <svg class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.7-9.3a1 1 0 00-1.4-1.4L9 10.6 7.7 9.3a1 1 0 00-1.4 1.4l2 2a1 1 0 001.4 0l4-4z" clip-rule="evenodd"/></svg>
        <span>{{ session('success') }}</span>
    </div>
@endif
@if (session('error'))
    <div class="mb-6 rounded-2xl px-4 py-3 text-sm font-medium {{ $onDark ? 'border border-rose-400/30 bg-rose-500/10 text-rose-300' : 'border border-rose-200 bg-rose-50 text-rose-800' }}">{{ session('error') }}</div>
@endif
@if ($errors->any() && ($showErrors ?? false))
    <div class="mb-6 rounded-2xl px-4 py-3 text-sm {{ $onDark ? 'border border-rose-400/30 bg-rose-500/10 text-rose-200' : 'border border-rose-200 bg-rose-50 text-rose-800' }}">
        <p class="font-semibold">Ada yang perlu diperbaiki:</p>
        <ul class="mt-1 list-inside list-disc space-y-0.5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
