@php
    $size = $size ?? 'md';
    $circleSize = $size === 'sm' ? 'w-9 h-9' : 'w-11 h-11';
    $iconSize = $size === 'sm' ? 'w-4 h-4' : 'w-5 h-5';
    $numberTextSize = $size === 'sm' ? 'text-xs' : 'text-sm';
@endphp

@if ($visualState === 'done')
    <div class="relative z-10 {{ $circleSize }} rounded-full bg-emerald-500 text-white shadow-sm flex items-center justify-center shrink-0">
        <svg class="{{ $iconSize }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <polyline points="20 6 9 17 4 12" />
        </svg>
        <span class="absolute -top-1 -right-1 w-4 h-4 rounded-full bg-white text-emerald-700 border border-emerald-200 text-[9px] font-bold flex items-center justify-center shadow-sm">
            {{ $number }}
        </span>
    </div>
@elseif ($visualState === 'revisi')
    <div class="relative z-10 {{ $circleSize }} rounded-full bg-rose-500 text-white ring-4 ring-rose-100 flex items-center justify-center shrink-0">
        <svg class="{{ $iconSize }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <line x1="12" y1="8" x2="12" y2="12" />
            <line x1="12" y1="16" x2="12.01" y2="16" />
        </svg>
        <span class="absolute -top-1 -right-1 w-4 h-4 rounded-full bg-white text-rose-700 border border-rose-200 text-[9px] font-bold flex items-center justify-center shadow-sm">
            {{ $number }}
        </span>
    </div>
@elseif ($visualState === 'review')
    <div class="relative z-10 {{ $circleSize }} rounded-full bg-amber-500 text-white ring-4 ring-amber-100 flex items-center justify-center shrink-0">
        <svg class="{{ $iconSize }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="9" />
            <polyline points="12 7 12 12 15 14" />
        </svg>
        <span class="absolute -top-1 -right-1 w-4 h-4 rounded-full bg-white text-amber-700 border border-amber-200 text-[9px] font-bold flex items-center justify-center shadow-sm">
            {{ $number }}
        </span>
    </div>
@elseif ($visualState === 'active')
    <div class="relative z-10 {{ $circleSize }} rounded-full bg-blue-600 text-white ring-4 ring-blue-100 shadow-sm flex items-center justify-center font-bold {{ $numberTextSize }} shrink-0">
        {{ $number }}
    </div>
@else
    <div class="relative z-10 {{ $circleSize }} rounded-full bg-white text-slate-400 border-2 border-slate-200 flex items-center justify-center shrink-0">
        <svg class="{{ $size === 'sm' ? 'w-3.5 h-3.5' : 'w-4 h-4' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <rect x="5" y="11" width="14" height="10" rx="2" />
            <path d="M8 11V7a4 4 0 0 1 8 0v4" />
        </svg>
        <span class="absolute -top-1 -right-1 w-4 h-4 rounded-full bg-slate-100 text-slate-500 border border-slate-200 text-[9px] font-bold flex items-center justify-center">
            {{ $number }}
        </span>
    </div>
@endif
