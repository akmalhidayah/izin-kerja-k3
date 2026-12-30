@php
    $isPgo = $isPgo ?? false;
    $totalSteps = count($steps ?? []);
    $completedSteps = collect($steps ?? [])->where('status', 'done')->count();
    $createdAtFormatted = $notification?->created_at
        ? \Carbon\Carbon::parse($notification->created_at)->format('d-m-Y H:i')
        : '-';
@endphp

<div class="rounded-2xl bg-gradient-to-r from-[#065F46] via-[#065440] to-[#064E3B] text-white shadow-[0_12px_32px_rgba(6,78,59,0.22)] border border-emerald-700/40 px-4 py-4 sm:px-6 sm:py-5">
    {{-- Baris Atas: Aksi Utama --}}
    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 pb-4 border-b border-white/15">
        {{-- Kiri: Dropdown Pilih Pengajuan --}}
        <form method="GET" action="{{ route('dashboard') }}" class="w-full sm:w-auto">
            <label for="notification_id" class="block text-[10px] font-semibold uppercase tracking-wider text-emerald-200/85 mb-1.5">
                Pengajuan Aktif
            </label>
            <select
                name="notification_id"
                id="notification_id"
                onchange="this.form.submit()"
                class="w-full sm:w-[340px] rounded-xl bg-white text-slate-800 text-sm font-medium px-3.5 py-2.5 border border-white/20 shadow-sm focus:outline-none focus:ring-2 focus:ring-emerald-300 transition"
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
            class="inline-flex items-center justify-center gap-2 w-full sm:w-auto rounded-xl bg-white hover:bg-emerald-50 text-emerald-900 text-sm font-semibold px-4 py-2.5 shadow-sm hover:shadow transition focus:outline-none focus:ring-2 focus:ring-emerald-300 shrink-0"
        >
            <svg class="w-4 h-4 text-emerald-700 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="12" y1="5" x2="12" y2="19" />
                <line x1="5" y1="12" x2="19" y2="12" />
            </svg>
            <span>Buat Pengajuan Baru</span>
        </button>
    </div>

    {{-- Baris Bawah: Metadata Bersih & Progres --}}
    <div class="pt-3.5 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3.5">
        {{-- Kiri: Metadata Strip --}}
        <div class="grid grid-cols-2 gap-3 sm:flex sm:flex-wrap sm:items-center sm:gap-0 sm:divide-x sm:divide-white/15 min-w-0">
            {{-- 1. Vendor / Karyawan PGO --}}
            <div class="flex items-center gap-2.5 sm:px-4 first:sm:pl-0 min-w-0">
                @if ($isPgo)
                    <svg class="w-4 h-4 text-emerald-300/90 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                @else
                    <svg class="w-4 h-4 text-emerald-300/90 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 21h18" />
                        <path d="M5 21V7l8-4v18" />
                        <path d="M19 21V11l-6-4" />
                        <path d="M9 9v.01" />
                        <path d="M9 12v.01" />
                        <path d="M9 15v.01" />
                        <path d="M9 18v.01" />
                    </svg>
                @endif
                <div class="min-w-0">
                    <p class="text-[11px] text-emerald-200/80 leading-tight">
                        {{ $isPgo ? 'Karyawan PGO' : 'Vendor' }}
                    </p>
                    <p class="text-xs sm:text-[13px] font-semibold text-white leading-snug truncate">
                        {{ Auth::user()->name }}
                    </p>
                </div>
            </div>

            {{-- 2. Jabatan (Khusus PGO) --}}
            @if ($isPgo)
                <div class="flex items-center gap-2.5 sm:px-4 min-w-0">
                    <svg class="w-4 h-4 text-emerald-300/90 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="2" y="7" width="20" height="14" rx="2" ry="2" />
                        <path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16" />
                    </svg>
                    <div class="min-w-0">
                        <p class="text-[11px] text-emerald-200/80 leading-tight">Jabatan</p>
                        @if (Auth::user()->jabatan)
                            <p class="text-xs sm:text-[13px] font-semibold text-white leading-snug truncate">
                                {{ Auth::user()->jabatan }}
                            </p>
                        @else
                            <p class="text-xs sm:text-[13px] font-semibold leading-snug truncate">
                                <a href="{{ route('profile.edit') }}" class="text-amber-300 hover:text-amber-200 underline decoration-amber-300/60">
                                    Isi jabatan di profil
                                </a>
                            </p>
                        @endif
                    </div>
                </div>
            @endif

            {{-- 3. Admin K3 --}}
            <div class="flex items-center gap-2.5 sm:px-4 min-w-0">
                <svg class="w-4 h-4 text-emerald-300/90 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                    <circle cx="12" cy="9.5" r="2" />
                    <path d="M8.5 15.5c.8-1.5 2.1-2.2 3.5-2.2s2.7.7 3.5 2.2" />
                </svg>
                <div class="min-w-0">
                    <p class="text-[11px] text-emerald-200/80 leading-tight">Admin K3</p>
                    <p class="text-xs sm:text-[13px] font-semibold text-white leading-snug truncate">
                        {{ $notification?->assignedAdmin?->name ?? '-' }}
                    </p>
                </div>
            </div>

            {{-- 4. Dibuat --}}
            <div class="flex items-center gap-2.5 sm:px-4 min-w-0">
                <svg class="w-4 h-4 text-emerald-300/90 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="9" />
                    <polyline points="12 7 12 12 15.5 14" />
                </svg>
                <div class="min-w-0">
                    <p class="text-[11px] text-emerald-200/80 leading-tight">Dibuat</p>
                    <p class="text-xs sm:text-[13px] font-semibold text-white leading-snug truncate">
                        {{ $createdAtFormatted }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Kanan: Badge Progres --}}
        <div class="inline-flex items-center justify-center sm:justify-start gap-2 rounded-full bg-white/10 border border-white/15 px-3.5 py-1.5 text-xs font-semibold text-white w-full sm:w-auto shrink-0">
            <span class="w-2 h-2 rounded-full bg-emerald-400 shadow-[0_0_8px_rgba(52,211,153,0.9)]" aria-hidden="true"></span>
            <span>{{ $completedSteps }} / {{ $totalSteps }} Tahap Selesai</span>
        </div>
    </div>
</div>
