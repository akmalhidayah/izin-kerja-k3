@php
    $isPgo = $isPgo ?? false;
    $totalSteps = count($steps ?? []);
    $completedSteps = collect($steps ?? [])->where('status', 'done')->count();
    $createdAtFormatted = $notification?->created_at
        ? \Carbon\Carbon::parse($notification->created_at)->format('d-m-Y H:i')
        : '-';
@endphp

<div
    class="rounded-2xl text-white shadow-[0_10px_28px_rgba(4,41,33,0.24)] border border-emerald-800/50 px-3.5 py-2.5 sm:px-5 sm:py-3 overflow-hidden"
    style="background-color: #042921; background-image: linear-gradient(90deg, rgba(4, 41, 33, 0.98) 0%, rgba(5, 53, 42, 0.94) 42%, rgba(6, 78, 59, 0.84) 72%, rgba(6, 95, 70, 0.76) 100%), url('{{ asset('images/bg-login.jpg') }}'); background-size: cover; background-position: center 34%;"
>
    {{-- Baris Atas: Aksi Utama (Ramping) --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 pb-2.5 border-b border-white/15">
        {{-- Kiri: Dropdown Pilih Pengajuan Inline --}}
        <form method="GET" action="{{ route('dashboard') }}" class="flex flex-col sm:flex-row sm:items-center gap-1.5 sm:gap-2.5 w-full sm:w-auto">
            <label for="notification_id" class="text-[10px] font-semibold uppercase tracking-wider text-emerald-200/90 whitespace-nowrap">
                Pengajuan Aktif
            </label>
            <select
                name="notification_id"
                id="notification_id"
                onchange="this.form.submit()"
                class="w-full sm:w-[300px] rounded-lg bg-white text-slate-800 text-xs sm:text-sm font-medium px-3 py-1.5 border border-white/20 shadow-sm focus:outline-none focus:ring-2 focus:ring-emerald-300 transition"
            >
                @forelse ($notifications as $notif)
                    <option value="{{ $notif->id }}" {{ $notif->id == $selectedId ? 'selected' : '' }}>
                        {{ $notif->number }} &mdash; {{ $notif->created_at->format('d/m/Y') }}
                    </option>
                @empty
                    <option value="">Belum ada pengajuan</option>
                @endforelse
            </select>
        </form>

        {{-- Kanan: Tombol Primary --}}
        <button
            type="button"
            @click="activeModal = 'modal-op_spk'"
            class="inline-flex items-center justify-center gap-1.5 w-full sm:w-auto rounded-lg bg-white hover:bg-emerald-50 text-emerald-900 text-xs sm:text-sm font-semibold px-3.5 py-1.5 shadow-sm hover:shadow transition focus:outline-none focus:ring-2 focus:ring-emerald-300 shrink-0"
        >
            <svg class="w-4 h-4 text-emerald-700 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="12" y1="5" x2="12" y2="19" />
                <line x1="5" y1="12" x2="19" y2="12" />
            </svg>
            <span>Buat Pengajuan Baru</span>
        </button>
    </div>

    {{-- Baris Bawah: Metadata Inline Tipis & Progres --}}
    <div class="pt-2 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-2">
        {{-- Kiri: Metadata Strip 1 Baris --}}
        <div class="flex flex-wrap items-center gap-x-3 gap-y-1 sm:gap-x-0 sm:divide-x sm:divide-white/15 text-xs min-w-0">
            {{-- 1. Vendor / Karyawan PGO --}}
            <div class="flex items-center gap-1.5 sm:px-3 first:sm:pl-0 min-w-0">
                @if ($isPgo)
                    <svg class="w-3.5 h-3.5 text-emerald-300/90 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                @else
                    <svg class="w-3.5 h-3.5 text-emerald-300/90 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 21h18" />
                        <path d="M5 21V7l8-4v18" />
                        <path d="M19 21V11l-6-4" />
                        <path d="M9 9v.01" />
                        <path d="M9 12v.01" />
                        <path d="M9 15v.01" />
                        <path d="M9 18v.01" />
                    </svg>
                @endif
                <span class="text-emerald-200/80 shrink-0">{{ $isPgo ? 'Karyawan PGO:' : 'Vendor:' }}</span>
                <span class="font-semibold text-white truncate max-w-[200px] sm:max-w-[240px]">
                    {{ Auth::user()->name }}
                </span>
            </div>

            {{-- 2. Jabatan (Khusus PGO) --}}
            @if ($isPgo)
                <div class="flex items-center gap-1.5 sm:px-3 min-w-0">
                    <svg class="w-3.5 h-3.5 text-emerald-300/90 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="2" y="7" width="20" height="14" rx="2" ry="2" />
                        <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16" />
                    </svg>
                    <span class="text-emerald-200/80 shrink-0">Jabatan:</span>
                    @if (Auth::user()->jabatan)
                        <span class="font-semibold text-white truncate max-w-[160px]">
                            {{ Auth::user()->jabatan }}
                        </span>
                    @else
                        <a href="{{ route('profile.edit') }}" class="font-semibold text-amber-300 hover:text-amber-200 underline decoration-amber-300/60 truncate">
                            Isi jabatan di profil
                        </a>
                    @endif
                </div>
            @endif

            {{-- 3. Admin K3 --}}
            <div class="flex items-center gap-1.5 sm:px-3 min-w-0">
                <svg class="w-3.5 h-3.5 text-emerald-300/90 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                    <circle cx="12" cy="9.5" r="2" />
                    <path d="M8.5 15.5c.8-1.5 2.1-2.2 3.5-2.2s2.7.7 3.5 2.2" />
                </svg>
                <span class="text-emerald-200/80 shrink-0">Admin K3:</span>
                <span class="font-semibold text-white truncate max-w-[160px]">
                    {{ $notification?->assignedAdmin?->name ?? '-' }}
                </span>
            </div>

            {{-- 4. Dibuat --}}
            <div class="flex items-center gap-1.5 sm:px-3 min-w-0">
                <svg class="w-3.5 h-3.5 text-emerald-300/90 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="9" />
                    <polyline points="12 7 12 12 15.5 14" />
                </svg>
                <span class="text-emerald-200/80 shrink-0">Dibuat:</span>
                <span class="font-semibold text-white whitespace-nowrap">
                    {{ $createdAtFormatted }}
                </span>
            </div>
        </div>

        {{-- Kanan: Badge Progres Tipis --}}
        <div class="inline-flex items-center justify-center sm:justify-start gap-1.5 rounded-full bg-white/15 backdrop-blur-sm border border-white/20 px-3 py-1 text-[11px] font-semibold text-white w-full sm:w-auto shrink-0">
            <span class="w-2 h-2 rounded-full bg-emerald-400 shadow-[0_0_8px_rgba(52,211,153,0.9)]" aria-hidden="true"></span>
            <span>{{ $completedSteps }} / {{ $totalSteps }} Tahap Selesai</span>
        </div>
    </div>
</div>
