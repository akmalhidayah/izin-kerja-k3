@php
    $isPgo = $isPgo ?? false;
    $totalSteps = count($steps ?? []);
    $completedSteps = collect($steps ?? [])->where('status', 'done')->count();
    $progressPercent = $totalSteps > 0 ? (int) round(($completedSteps / $totalSteps) * 100) : 0;
@endphp

<div
    class="border-b border-slate-100 px-4 py-2.5 sm:px-6 sm:py-3 flex flex-wrap items-center justify-between gap-2.5 rounded-t-2xl"
>
    {{-- Kiri: Judul Ringkas --}}
    <h2 class="text-sm sm:text-[15px] font-bold text-slate-900 tracking-tight truncate">
        {{ $title }}
    </h2>

    {{-- Kanan: Progress Inline + Filter Cepat Semua | Fokus Aktif --}}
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

        <div
            role="tablist"
            aria-label="Filter tampilan tahap"
            class="inline-flex items-center rounded-xl bg-slate-100/90 p-0.5 border border-slate-200/70 shrink-0"
        >
            <button
                type="button"
                @click="focusMode = false; openPopover = null"
                :aria-pressed="(!focusMode).toString()"
                :class="!focusMode ? 'bg-white text-slate-800 shadow-sm' : 'text-slate-500 hover:text-slate-700'"
                class="px-2.5 py-1 rounded-lg text-[11px] sm:text-xs font-semibold transition"
            >
                Semua
            </button>
            <button
                type="button"
                @click="focusMode = true; openPopover = null"
                :aria-pressed="focusMode.toString()"
                :class="focusMode ? 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200/80 shadow-sm' : 'text-slate-500 hover:text-slate-700'"
                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-[11px] sm:text-xs font-semibold transition"
            >
                <svg
                    class="w-3.5 h-3.5 shrink-0"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.75"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    aria-hidden="true"
                >
                    <circle cx="12" cy="12" r="9" />
                    <circle cx="12" cy="12" r="3" />
                    <line x1="12" y1="2" x2="12" y2="5" />
                    <line x1="12" y1="19" x2="12" y2="22" />
                    <line x1="2" y1="12" x2="5" y2="12" />
                    <line x1="19" y1="12" x2="22" y2="12" />
                </svg>
                <span>Fokus Aktif</span>
            </button>
        </div>
    </div>
</div>
