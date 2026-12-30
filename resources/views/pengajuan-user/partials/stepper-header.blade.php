@php
    $isPgo = $isPgo ?? false;
    $totalSteps = count($steps ?? []);
    $completedSteps = collect($steps ?? [])->where('status', 'done')->count();
    $progressPercent = $totalSteps > 0 ? (int) round(($completedSteps / $totalSteps) * 100) : 0;
@endphp

<div
    @click="expanded = !expanded"
    :class="expanded ? 'border-b border-slate-100' : ''"
    class="cursor-pointer select-none px-4 py-2.5 sm:px-6 sm:py-3 flex items-center justify-between gap-3 transition-colors hover:bg-slate-50/40 rounded-t-2xl"
>
    {{-- Kiri: Judul Ringkas --}}
    <h2 class="text-sm sm:text-[15px] font-bold text-slate-900 tracking-tight truncate">
        {{ $title }}
    </h2>

    {{-- Kanan: Progress Inline + Chevron Toggle --}}
    <div class="flex items-center gap-3 shrink-0">
        <div class="flex items-center gap-2.5">
            <span class="text-xs font-semibold text-emerald-700 whitespace-nowrap">
                {{ $progressPercent }}% Selesai
            </span>
            <div class="hidden sm:block h-1.5 w-28 md:w-32 rounded-full bg-slate-100 overflow-hidden">
                <div
                    class="h-full rounded-full bg-emerald-500 transition-all duration-300"
                    style="width: {{ $progressPercent }}%"
                ></div>
            </div>
        </div>

        <div class="hidden sm:block h-5 w-px bg-slate-200/80" aria-hidden="true"></div>

        <button
            type="button"
            @click.stop="expanded = !expanded"
            :aria-expanded="expanded.toString()"
            aria-label="Tampilkan atau sembunyikan langkah"
            class="w-7 h-7 rounded-lg border border-slate-200/90 bg-slate-50 hover:bg-emerald-50 hover:border-emerald-200 hover:text-emerald-700 text-slate-500 flex items-center justify-center transition shrink-0"
        >
            <svg
                class="w-3.5 h-3.5 transition-transform duration-200"
                :class="{ 'rotate-180': expanded }"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.75"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
            >
                <path d="M6 9l6 6 6-6" />
            </svg>
        </button>
    </div>
</div>
