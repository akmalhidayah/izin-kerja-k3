@php
    $code = $step['code'];
    $isDesktop = ($layout ?? 'desktop') === 'desktop';
    $btnBase = $isDesktop
        ? 'px-2.5 py-1 text-[11px]'
        : 'px-3 py-1.5 text-xs min-h-[34px]';
    $note = $stepNotes[$code] ?? null;

    $singleUploadConfigs = [
        'fakta_integritas' => ['uploadLabel' => 'Upload Fakta Integritas', 'viewLabel' => 'Lihat File', 'hint' => null],
        'sertifikasi_ak3' => ['uploadLabel' => 'Upload Sertifikasi AK3', 'viewLabel' => 'Lihat File', 'hint' => null],
        'surat_kesehatan' => ['uploadLabel' => 'Upload Surat Kesehatan', 'viewLabel' => 'Lihat File', 'hint' => null],
        'struktur_organisasi' => ['uploadLabel' => 'Upload Struktur Organisasi', 'viewLabel' => 'Lihat File', 'hint' => null],
        'post_test' => ['uploadLabel' => 'Upload Dokumen', 'viewLabel' => 'Lihat File', 'hint' => 'Gabungkan post test, absensi & dokumentasi dalam 1 PDF'],
        'bukti_serah_terima' => ['uploadLabel' => 'Upload Bukti Serah Terima', 'viewLabel' => 'Lihat File', 'hint' => null],
    ];

    $multiUploadConfigs = [
        'bpjs' => ['short' => 'BPJS', 'popoverAlign' => 'left-1/2 -translate-x-1/2', 'hint' => null],
        'ktp' => ['short' => 'KTP', 'popoverAlign' => 'left-0', 'hint' => 'Gabungkan KTP pekerja dalam 1 PDF'],
    ];
@endphp

<div class="w-full {{ $isDesktop ? 'flex flex-col items-center mt-2' : 'mt-2.5 flex flex-col gap-2' }}">
    {{-- STEP 1: OP / SPK / NOTIFICATION --}}
    @if ($code === 'op_spk')
        @if ($notification)
            <div class="{{ $isDesktop ? 'text-center' : 'text-left' }} text-[11px] text-slate-600 leading-snug">
                <span class="font-semibold text-slate-800">{{ strtoupper($notification->type) }}:</span>
                <span>{{ $notification->number }}</span>
            </div>

            <div class="flex flex-wrap items-center {{ $isDesktop ? 'justify-center' : 'justify-start' }} gap-1.5 mt-1.5">
                @if ($notification->file)
                    <a
                        href="{{ asset('storage/' . $notification->file) }}"
                        target="_blank"
                        rel="noopener"
                        class="inline-flex items-center gap-1 rounded-lg border border-emerald-200 bg-emerald-50/70 hover:bg-emerald-100 text-emerald-700 font-medium transition {{ $btnBase }}"
                    >
                        <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                            <polyline points="14 2 14 8 20 8" />
                        </svg>
                        <span>Lihat File</span>
                    </a>
                @endif

                @if ($isPgo)
                    <button
                        type="button"
                        @click="activeModal = 'modal-op_spk-edit'"
                        class="inline-flex items-center gap-1 rounded-lg border border-amber-200 bg-amber-50 hover:bg-amber-100 text-amber-800 font-medium transition {{ $btnBase }}"
                    >
                        <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M12 20h9" />
                            <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z" />
                        </svg>
                        <span>Edit OP/SPK</span>
                    </button>
                @endif
            </div>
        @else
            <button
                type="button"
                @click="activeModal = 'modal-op_spk'"
                class="inline-flex items-center gap-1 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-sm transition {{ $btnBase }}"
            >
                <span>+ Input OP/SPK</span>
            </button>
        @endif

    {{-- STEP 2: DATA KONTRAKTOR --}}
    @elseif ($code === 'data_kontraktor')
        @if (!$step['enabled'])
            <span class="text-[11px] text-slate-400 italic {{ $isDesktop ? 'text-center' : 'text-left' }}">
                Langkah perizinan harus dilakukan secara bertahap.
            </span>
        @elseif (!$dataKontraktor)
            <button
                type="button"
                @click="activeModal = 'modal-data-kontraktor'"
                class="inline-flex items-center gap-1 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-sm transition {{ $btnBase }}"
            >
                <span>+ Input Data</span>
            </button>
        @else
            <div class="flex flex-wrap items-center {{ $isDesktop ? 'justify-center' : 'justify-start' }} gap-1.5">
                <a
                    href="{{ route('izin-kerja.data-kontraktor.pdf', $notification->id) }}"
                    target="_blank"
                    rel="noopener"
                    class="inline-flex items-center gap-1 rounded-lg border border-emerald-200 bg-emerald-50/70 hover:bg-emerald-100 text-emerald-700 font-medium transition {{ $btnBase }}"
                    title="Lihat PDF Data Kontraktor"
                >
                    <span>PDF</span>
                </a>
                <button
                    type="button"
                    @click="activeModal = 'modal-data-kontraktor'"
                    class="inline-flex items-center gap-1 rounded-lg border border-amber-200 bg-amber-50 hover:bg-amber-100 text-amber-800 font-medium transition {{ $btnBase }}"
                >
                    <span>Edit</span>
                </button>
                @if ($isDesktop)
                    @include('components.token-link-action', [
                        'record' => $dataKontraktor,
                        'routeName' => 'izin-kerja.data-kontraktor.token',
                        'regenerateType' => 'data-kontraktor',
                        'popover' => true,
                        'popoverKey' => 'token-data_kontraktor',
                    ])
                @endif
            </div>
            @if (!$isDesktop)
                <div x-data="{ tokenOpen: false }" class="w-full">
                    <button
                        type="button"
                        @click="tokenOpen = !tokenOpen"
                        class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 px-3 py-1.5 text-xs font-medium text-slate-700 min-h-[34px] transition"
                    >
                        <span>Kelola Link Token</span>
                        <span x-text="tokenOpen ? '▴' : '▾'"></span>
                    </button>
                    <div x-show="tokenOpen" x-cloak class="mt-2 rounded-xl border border-slate-200 bg-slate-50/70 p-2.5">
                        @include('components.token-link-action', [
                            'record' => $dataKontraktor,
                            'routeName' => 'izin-kerja.data-kontraktor.token',
                            'regenerateType' => 'data-kontraktor',
                        ])
                    </div>
                </div>
            @endif
        @endif

    {{-- STEP 4 (Vendor) / STEP 2 (PGO): JSA --}}
    @elseif ($code === 'jsa')
        @if (!$step['enabled'])
            <span class="text-[11px] text-slate-400 italic {{ $isDesktop ? 'text-center' : 'text-left' }}">
                Langkah perizinan harus dilakukan secara bertahap.
            </span>
        @elseif (!$jsa)
            <button
                type="button"
                @click="activeModal = 'modal-jsa-create'"
                class="inline-flex items-center gap-1 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-sm transition {{ $btnBase }}"
            >
                <span>+ Input JSA</span>
            </button>
        @else
            <div class="flex flex-wrap items-center {{ $isDesktop ? 'justify-center' : 'justify-start' }} gap-1.5">
                <a
                    href="{{ route('jsa.pdf.view', ['notification_id' => $notification->id]) }}"
                    target="_blank"
                    rel="noopener"
                    class="inline-flex items-center gap-1 rounded-lg border border-emerald-200 bg-emerald-50/70 hover:bg-emerald-100 text-emerald-700 font-medium transition {{ $btnBase }}"
                >
                    <span>PDF</span>
                </a>
                <button
                    type="button"
                    @click="activeModal = 'modal-jsa-edit'"
                    class="inline-flex items-center gap-1 rounded-lg border border-amber-200 bg-amber-50 hover:bg-amber-100 text-amber-800 font-medium transition {{ $btnBase }}"
                >
                    <span>Edit</span>
                </button>
                @if ($isDesktop)
                    @include('components.token-link-action', [
                        'record' => $jsa,
                        'routeName' => 'jsa.form.token',
                        'regenerateType' => 'jsa',
                        'popover' => true,
                        'popoverKey' => 'token-jsa',
                    ])
                @endif
            </div>
            @if (!$isDesktop)
                <div x-data="{ tokenOpen: false }" class="w-full">
                    <button
                        type="button"
                        @click="tokenOpen = !tokenOpen"
                        class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 px-3 py-1.5 text-xs font-medium text-slate-700 min-h-[34px] transition"
                    >
                        <span>Kelola Link Token</span>
                        <span x-text="tokenOpen ? '▴' : '▾'"></span>
                    </button>
                    <div x-show="tokenOpen" x-cloak class="mt-2 rounded-xl border border-slate-200 bg-slate-50/70 p-2.5">
                        @include('components.token-link-action', [
                            'record' => $jsa,
                            'routeName' => 'jsa.form.token',
                            'regenerateType' => 'jsa',
                        ])
                    </div>
                </div>
            @endif
        @endif

    {{-- STEP 5 (Vendor) / STEP 3 (PGO): WORKING PERMIT --}}
    @elseif ($code === 'working_permit')
        @if (!$step['enabled'])
            <span class="text-[11px] text-slate-400 italic {{ $isDesktop ? 'text-center' : 'text-left' }}">
                Langkah perizinan harus dilakukan secara bertahap.
            </span>
        @elseif ($activePermits->isEmpty())
            <button
                type="button"
                @click="activeModal = 'modal-working_permit'"
                class="inline-flex items-center gap-1 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-sm transition {{ $btnBase }}"
            >
                <span>+ Permit Umum</span>
            </button>
        @else
            @if ($isDesktop)
                <div
                    class="relative inline-flex items-center justify-center gap-1.5 flex-wrap"
                    @click.outside="if (openPopover === 'working_permit') openPopover = null"
                >
                    <button
                        type="button"
                        @click.stop="openPopover = openPopover === 'working_permit' ? null : 'working_permit'"
                        class="inline-flex items-center gap-1 rounded-lg border border-emerald-200 bg-emerald-50/80 hover:bg-emerald-100 text-emerald-800 font-medium transition {{ $btnBase }}"
                    >
                        <span>{{ $activePermits->count() }} Permit</span>
                        <span class="text-[10px]">&#9662;</span>
                    </button>

                    <button
                        type="button"
                        @click="activeModal = 'modal-tambah-lainnya'"
                        class="inline-flex items-center gap-1 rounded-lg border border-indigo-200 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-medium transition {{ $btnBase }}"
                        title="Tambah Permit Lain"
                    >
                        <span>+ Permit</span>
                    </button>

                    {{-- Popover Daftar Working Permit --}}
                    <div
                        x-show="openPopover === 'working_permit'"
                        x-cloak
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                        x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                        class="absolute left-1/2 -translate-x-1/2 top-full mt-2 w-80 p-3 rounded-xl bg-white border border-slate-200 shadow-xl z-30 text-left"
                    >
                        <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                            <span class="text-xs font-semibold text-slate-800">
                                Permit Kerja Diajukan ({{ $activePermits->count() }})
                            </span>
                            <button type="button" @click="openPopover = null" class="text-slate-400 hover:text-slate-600 text-xs" aria-label="Tutup">
                                &#10005;
                            </button>
                        </div>

                        <div class="max-h-64 overflow-y-auto divide-y divide-slate-100 my-1">
                            @foreach ($activePermits as $item)
                                <div class="py-2 flex items-center justify-between gap-2">
                                    <div class="flex items-center gap-2 min-w-0">
                                        <span class="w-6 h-6 rounded-full {{ $item['badgeClass'] }} text-white flex items-center justify-center shrink-0">
                                            <i class="{{ $item['icon'] }} text-[10px]"></i>
                                        </span>
                                        <span class="text-xs font-medium text-slate-700 truncate">
                                            {{ $item['label'] }}
                                        </span>
                                    </div>

                                    <div class="flex items-center gap-1 shrink-0">
                                        <a
                                            href="{{ $item['previewUrl'] }}" target="_blank" rel="noopener"
                                            class="inline-flex items-center px-2 py-1 rounded-md border border-emerald-200 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-[10px] font-semibold transition"
                                            title="Lihat PDF {{ $item['label'] }}"
                                        >
                                            PDF
                                        </a>
                                        <button
                                            type="button"
                                            @click="openPopover = null; activeModal = '{{ $item['editModal'] }}'"
                                            class="inline-flex items-center px-2 py-1 rounded-md border border-amber-200 bg-amber-50 hover:bg-amber-100 text-amber-800 text-[10px] font-semibold transition"
                                            title="Edit {{ $item['label'] }}"
                                        >
                                            Edit
                                        </button>
                                        @include('components.token-link-action', [
                                            'record' => $item['record'],
                                            'routeName' => $item['tokenRoute'],
                                            'regenerateType' => $item['regenerateType'],
                                            'compact' => true,
                                        ])
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="pt-2 border-t border-slate-100 flex flex-col gap-1.5">
                            @if (!($permits['umum'] ?? null))
                                <button
                                    type="button"
                                    @click="openPopover = null; activeModal = 'modal-working_permit'"
                                    class="w-full rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold py-1.5 transition"
                                >
                                    + Buat Permit Umum
                                </button>
                            @endif
                            <button
                                type="button"
                                @click="openPopover = null; activeModal = 'modal-tambah-lainnya'"
                                class="w-full rounded-lg border border-indigo-200 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-semibold py-1.5 transition"
                            >
                                + Tambah Permit Lain
                            </button>
                        </div>
                    </div>
                </div>
            @else
                {{-- Mobile: Inline Expandable Panel --}}
                <div x-data="{ inlineOpen: false }" class="w-full">
                    <div class="flex flex-wrap items-center gap-2">
                        <button
                            type="button"
                            @click="inlineOpen = !inlineOpen"
                            class="inline-flex items-center gap-1.5 rounded-lg border border-emerald-200 bg-emerald-50/80 hover:bg-emerald-100 text-emerald-800 font-medium transition {{ $btnBase }}"
                        >
                            <span>{{ $activePermits->count() }} Permit</span>
                            <span x-text="inlineOpen ? '▴' : '▾'"></span>
                        </button>
                        <button
                            type="button"
                            @click="activeModal = 'modal-tambah-lainnya'"
                            class="inline-flex items-center gap-1 rounded-lg border border-indigo-200 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-medium transition {{ $btnBase }}"
                        >
                            <span>+ Permit</span>
                        </button>
                    </div>

                    <div x-show="inlineOpen" x-cloak class="mt-2.5 rounded-xl border border-slate-200 bg-slate-50/70 p-2.5 divide-y divide-slate-200/70">
                        @foreach ($activePermits as $item)
                            <div class="py-2 first:pt-0 last:pb-0 flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2 min-w-0">
                                    <span class="w-6 h-6 rounded-full {{ $item['badgeClass'] }} text-white flex items-center justify-center shrink-0">
                                        <i class="{{ $item['icon'] }} text-[10px]"></i>
                                    </span>
                                    <span class="text-xs font-medium text-slate-700 truncate">
                                        {{ $item['label'] }}
                                    </span>
                                </div>
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <a
                                        href="{{ $item['previewUrl'] }}" target="_blank" rel="noopener"
                                        class="inline-flex items-center px-2.5 py-1 rounded-md border border-emerald-200 bg-emerald-50 text-emerald-700 text-xs font-semibold min-h-[30px]"
                                    >
                                        PDF
                                    </a>
                                    <button
                                        type="button"
                                        @click="activeModal = '{{ $item['editModal'] }}'"
                                        class="inline-flex items-center px-2.5 py-1 rounded-md border border-amber-200 bg-amber-50 text-amber-800 text-xs font-semibold min-h-[30px]"
                                    >
                                        Edit
                                    </button>
                                    @include('components.token-link-action', [
                                        'record' => $item['record'],
                                        'routeName' => $item['tokenRoute'],
                                        'regenerateType' => $item['regenerateType'],
                                        'compact' => true,
                                    ])
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @endif

    {{-- STEP MULTI-FILE UPLOAD (BPJS, KTP) --}}
    @elseif (isset($multiUploadConfigs[$code]))
        @php
            $cfg = $multiUploadConfigs[$code];
            $files = ($uploadsByStep ?? collect())->get($code, collect());
        @endphp

        @if (!$step['enabled'])
            <span class="text-[11px] text-slate-400 italic {{ $isDesktop ? 'text-center' : 'text-left' }}">
                Langkah perizinan harus dilakukan secara bertahap.
            </span>
        @elseif ($files->isEmpty())
            <button
                type="button"
                @click="activeModal = 'modal-{{ $code }}'"
                class="inline-flex items-center gap-1 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-sm transition {{ $btnBase }}"
            >
                <span>+ Upload {{ $cfg['short'] }}</span>
            </button>
            @if ($cfg['hint'])
                <span class="text-[10px] text-slate-400 italic mt-1 {{ $isDesktop ? 'text-center' : 'text-left' }}">
                    {{ $cfg['hint'] }}
                </span>
            @endif
        @elseif ($files->count() === 1)
            @php $singleFile = $files->first(); @endphp
            <div class="flex flex-wrap items-center {{ $isDesktop ? 'justify-center' : 'justify-start' }} gap-1.5">
                <a
                    href="{{ asset('storage/' . $singleFile->file_path) }}"
                    target="_blank"
                    rel="noopener"
                    class="inline-flex items-center gap-1 rounded-lg border border-emerald-200 bg-emerald-50/70 hover:bg-emerald-100 text-emerald-700 font-medium transition {{ $btnBase }}"
                >
                    <span>Lihat {{ $cfg['short'] }}</span>
                </a>
                @if ($step['status'] !== 'done')
                    <form action="{{ route('upload.delete', $singleFile->id) }}" method="POST" onsubmit="return confirm('Hapus file ini?')" class="inline-flex">
                        @csrf
                        @method('DELETE')
                        <button
                            type="submit"
                            class="inline-flex items-center justify-center rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-600 transition {{ $isDesktop ? 'p-1' : 'px-2.5 py-1.5 text-xs min-h-[34px]' }}"
                            title="Hapus file"
                            aria-label="Hapus file"
                        >
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="3 6 5 6 21 6" />
                                <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6" />
                                <path d="M10 11v6" />
                                <path d="M14 11v6" />
                            </svg>
                            @if (!$isDesktop)
                                <span class="ml-1">Hapus</span>
                            @endif
                        </button>
                    </form>
                @endif
                <button
                    type="button"
                    @click="activeModal = 'modal-{{ $code }}'"
                    class="inline-flex items-center justify-center rounded-lg border border-blue-200 bg-blue-50 hover:bg-blue-100 text-blue-700 font-semibold transition {{ $isDesktop ? 'w-6 h-6 text-xs' : 'px-2.5 py-1.5 text-xs min-h-[34px]' }}"
                    title="Upload file {{ $cfg['short'] }} tambahan"
                >
                    +
                </button>
            </div>
        @else
            @if ($isDesktop)
                <div
                    class="relative inline-flex items-center justify-center gap-1"
                    @click.outside="if (openPopover === '{{ $code }}') openPopover = null"
                >
                    <button
                        type="button"
                        @click.stop="openPopover = openPopover === '{{ $code }}' ? null : '{{ $code }}'"
                        class="inline-flex items-center gap-1 rounded-lg border border-emerald-200 bg-emerald-50/80 hover:bg-emerald-100 text-emerald-800 font-medium transition {{ $btnBase }}"
                    >
                        <span>{{ $files->count() }} File {{ $cfg['short'] }}</span>
                        <span class="text-[10px]">&#9662;</span>
                    </button>
                    <button
                        type="button"
                        @click="activeModal = 'modal-{{ $code }}'"
                        class="inline-flex items-center justify-center w-6 h-6 rounded-lg border border-blue-200 bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-semibold transition"
                        title="Upload file {{ $cfg['short'] }} baru"
                    >
                        +
                    </button>

                    {{-- Popover Multi-File --}}
                    <div
                        x-show="openPopover === '{{ $code }}'"
                        x-cloak
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 scale-95 -translate-y-1"
                        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                        x-transition:leave-end="opacity-0 scale-95 -translate-y-1"
                        class="absolute {{ $cfg['popoverAlign'] }} top-full mt-2 w-64 p-2.5 rounded-xl bg-white border border-slate-200 shadow-xl z-30 text-left"
                    >
                        <div class="flex items-center justify-between pb-2 border-b border-slate-100">
                            <span class="text-xs font-semibold text-slate-800">
                                File {{ $cfg['short'] }} ({{ $files->count() }})
                            </span>
                            <button type="button" @click="openPopover = null" class="text-slate-400 hover:text-slate-600 text-xs" aria-label="Tutup">
                                &#10005;
                            </button>
                        </div>

                        <div class="max-h-56 overflow-y-auto divide-y divide-slate-100 my-1">
                            @foreach ($files as $file)
                                <div class="py-1.5 flex items-center justify-between gap-2">
                                    <span class="text-[11px] text-slate-700 truncate" title="{{ basename($file->file_path) }}">
                                        File #{{ $loop->iteration }} &middot; {{ basename($file->file_path) }}
                                    </span>
                                    <div class="flex items-center gap-1 shrink-0">
                                        <a
                                            href="{{ asset('storage/' . $file->file_path) }}"
                                            target="_blank"
                                            rel="noopener"
                                            class="px-2 py-0.5 rounded-md border border-emerald-200 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-[10px] font-semibold"
                                        >
                                            Lihat
                                        </a>
                                        @if ($step['status'] !== 'done')
                                            <form action="{{ route('upload.delete', $file->id) }}" method="POST" onsubmit="return confirm('Hapus file ini?')" class="inline-flex">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-2 py-0.5 rounded-md border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-600 text-[10px] font-semibold">
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="pt-2 border-t border-slate-100">
                            <button
                                type="button"
                                @click="openPopover = null; activeModal = 'modal-{{ $code }}'"
                                class="w-full rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold py-1.5 transition"
                            >
                                + Upload File Baru
                            </button>
                        </div>
                    </div>
                </div>
            @else
                {{-- Mobile: Inline Expandable Multi-File --}}
                <div x-data="{ inlineOpen: false }" class="w-full">
                    <div class="flex flex-wrap items-center gap-2">
                        <button
                            type="button"
                            @click="inlineOpen = !inlineOpen"
                            class="inline-flex items-center gap-1.5 rounded-lg border border-emerald-200 bg-emerald-50/80 text-emerald-800 font-medium transition {{ $btnBase }}"
                        >
                            <span>{{ $files->count() }} File {{ $cfg['short'] }}</span>
                            <span x-text="inlineOpen ? '▴' : '▾'"></span>
                        </button>
                        <button
                            type="button"
                            @click="activeModal = 'modal-{{ $code }}'"
                            class="inline-flex items-center gap-1 rounded-lg border border-blue-200 bg-blue-50 text-blue-700 font-medium transition {{ $btnBase }}"
                        >
                            <span>+ Upload</span>
                        </button>
                    </div>

                    <div x-show="inlineOpen" x-cloak class="mt-2 rounded-xl border border-slate-200 bg-slate-50/70 p-2.5 divide-y divide-slate-200/70">
                        @foreach ($files as $file)
                            <div class="py-1.5 first:pt-0 last:pb-0 flex items-center justify-between gap-2">
                                <span class="text-xs text-slate-700 truncate">
                                    File #{{ $loop->iteration }} &middot; {{ basename($file->file_path) }}
                                </span>
                                <div class="flex items-center gap-1.5 shrink-0">
                                    <a
                                        href="{{ asset('storage/' . $file->file_path) }}"
                                        target="_blank"
                                        rel="noopener"
                                        class="px-2.5 py-1 rounded-md border border-emerald-200 bg-emerald-50 text-emerald-700 text-xs font-semibold"
                                    >
                                        Lihat
                                    </a>
                                    @if ($step['status'] !== 'done')
                                        <form action="{{ route('upload.delete', $file->id) }}" method="POST" onsubmit="return confirm('Hapus file ini?')" class="inline-flex">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="px-2.5 py-1 rounded-md border border-rose-200 bg-rose-50 text-rose-600 text-xs font-semibold">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        @endif

    {{-- STEP SINGLE-FILE UPLOAD (6, 7, 9, 10, 11, 12) --}}
    @elseif (isset($singleUploadConfigs[$code]))
        @php
            $cfg = $singleUploadConfigs[$code];
            $uploadedFile = ($uploadsByStep ?? collect())->get($code, collect())->first();
        @endphp

        @if (!$step['enabled'])
            <span class="text-[11px] text-slate-400 italic {{ $isDesktop ? 'text-center' : 'text-left' }}">
                Langkah perizinan harus dilakukan secara bertahap.
            </span>
        @elseif (!$notification)
            <span class="text-[11px] text-slate-400 italic">Belum ada notifikasi/PO/SPK</span>
        @elseif ($uploadedFile)
            <div class="flex flex-wrap items-center {{ $isDesktop ? 'justify-center' : 'justify-start' }} gap-1.5">
                <a
                    href="{{ asset('storage/' . $uploadedFile->file_path) }}"
                    target="_blank"
                    rel="noopener"
                    class="inline-flex items-center gap-1 rounded-lg border border-emerald-200 bg-emerald-50/70 hover:bg-emerald-100 text-emerald-700 font-medium transition {{ $btnBase }}"
                >
                    <span>{{ $cfg['viewLabel'] }}</span>
                </a>
                @if ($step['status'] !== 'done')
                    <form action="{{ route('upload.delete', $uploadedFile->id) }}" method="POST" onsubmit="return confirm('Hapus file ini?')" class="inline-flex">
                        @csrf
                        @method('DELETE')
                        <button
                            type="submit"
                            class="inline-flex items-center justify-center rounded-lg border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-600 transition {{ $isDesktop ? 'p-1' : 'px-2.5 py-1.5 text-xs min-h-[34px]' }}"
                            title="Hapus file"
                            aria-label="Hapus file"
                        >
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="3 6 5 6 21 6" />
                                <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6" />
                                <path d="M10 11v6" />
                                <path d="M14 11v6" />
                            </svg>
                            @if (!$isDesktop)
                                <span class="ml-1">Hapus</span>
                            @endif
                        </button>
                    </form>
                @endif
            </div>
        @else
            <button
                type="button"
                @click="activeModal = 'modal-{{ $code }}'"
                class="inline-flex items-center gap-1 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-medium shadow-sm transition {{ $btnBase }}"
            >
                <span>+ Upload</span>
            </button>
            @if ($cfg['hint'])
                <span class="text-[10px] text-slate-400 italic mt-1 {{ $isDesktop ? 'text-center' : 'text-left' }}">
                    {{ $cfg['hint'] }}
                </span>
            @endif
        @endif

    {{-- STEP 13: SURAT IZIN KERJA / PENYELESAIAN PEKERJAAN --}}
    @elseif ($code === 'surat_izin_kerja')
        @php
            $statusSik = $stepGateStatuses['sik'] ?? null;
        @endphp

        @if (!$step['enabled'])
            <span class="text-[11px] text-slate-400 italic {{ $isDesktop ? 'text-center' : 'text-left' }}">
                Menunggu Surat Penyelesaian Pekerjaan dari K3 Semen Tonasa
            </span>
        @elseif ($statusSik === 'disetujui' && $notification)
            <a
                href="{{ route('izin-kerja.sik.pdf', $notification->id) }}"
                target="_blank"
                rel="noopener"
                class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-medium shadow-sm transition {{ $btnBase }}"
            >
                <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" />
                    <polyline points="14 2 14 8 20 8" />
                </svg>
                <span>Lihat SIK</span>
            </a>
        @else
            <span class="text-[11px] text-slate-500 italic {{ $isDesktop ? 'text-center' : 'text-left' }}">
                Belum tersedia
            </span>
        @endif
    @endif

    {{-- CATATAN REVISI (BERLAKU UNTUK SEMUA STEP) --}}
    @if ($step['status'] === 'revisi' && !empty($note))
        <p class="text-[11px] text-rose-600 bg-rose-50/80 border border-rose-200/60 rounded-lg px-2 py-1 mt-1.5 leading-snug {{ $isDesktop ? 'text-center' : 'text-left' }}">
            Catatan: {{ $note }}
        </p>
    @endif
</div>
