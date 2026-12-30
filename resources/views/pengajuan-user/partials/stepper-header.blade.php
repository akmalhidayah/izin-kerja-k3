@php
    $isPgo = $isPgo ?? false;
    $totalSteps = count($steps ?? []);
    $completedSteps = collect($steps ?? [])->where('status', 'done')->count();
    $progressPercent = $totalSteps > 0 ? (int) round(($completedSteps / $totalSteps) * 100) : 0;
@endphp

<div
    @click="expanded = !expanded"
    :class="expanded ? 'border-b border-slate-100' : ''"
    class="cursor-pointer select-none px-5 py-4 sm:px-7 sm:py-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 transition-colors hover:bg-slate-50/40 rounded-t-2xl"
>
    {{-- Kiri: Ikon + Judul & Subjudul Dinamis --}}
    <div class="flex items-center gap-3.5 min-w-0">
        <div class="w-10 h-10 rounded-xl bg-emerald-50 border border-emerald-100 text-emerald-600 flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polygon points="12 2 2 7 12 12 22 7 12 2" />
                <polyline points="2 12 12 17 22 12" />
                <polyline points="2 17 12 22 22 17" />
            </svg>
        </div>

        <div class="min-w-0">
            <h2 class="text-base sm:text-lg font-bold text-slate-900 tracking-tight truncate">
                {{ $title }}
            </h2>
            <p x-show="expanded" class="text-xs text-slate-500 mt-0.5">
                Lengkapi setiap tahap secara berurutan dari langkah 1 hingga {{ $totalSteps }}.
            </p>
            <p x-show="!expanded" x-cloak class="text-xs text-slate-500 mt-0.5">
                {{ $completedSteps }} dari {{ $totalSteps }} tahap selesai &bull; Klik untuk melihat rincian langkah
            </p>
        </div>
    </div>

    {{-- Kanan: Progress Indicator + Chevron Toggle --}}
    <div class="flex items-center justify-between sm:justify-end gap-3.5 shrink-0">
        <div class="flex-1 sm:flex-none min-w-[130px] sm:w-36">
            <div class="flex items-center justify-between sm:justify-end mb-1">
                <span class="text-xs font-semibold text-emerald-700">
                    {{ $progressPercent }}% Selesai
                </span>
            </div>
            <div class="h-1.5 w-full rounded-full bg-slate-100 overflow-hidden">
                <div
                    class="h-full rounded-full bg-emerald-500 transition-all duration-300"
                    style="width: {{ $progressPercent }}%"
                ></div>
            </div>
        </div>

        <div class="hidden sm:block h-7 w-px bg-slate-200/80" aria-hidden="true"></div>

        <button
            type="button"
            @click.stop="expanded = !expanded"
            :aria-expanded="expanded.toString()"
            aria-label="Tampilkan atau sembunyikan langkah"
            class="w-9 h-9 rounded-xl border border-slate-200/90 bg-slate-50 hover:bg-emerald-50 hover:border-emerald-200 hover:text-emerald-700 text-slate-500 flex items-center justify-center transition shrink-0"
        >
            <svg
                class="w-4 h-4 transition-transform duration-200"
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
