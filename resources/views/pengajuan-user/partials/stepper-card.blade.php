@php
    $isPgo = $isPgo ?? false;
    $uploadsByStep = $uploadsByStep ?? collect();
    $permits = $permits ?? [];
    $stepGateStatuses = $stepGateStatuses ?? [];
    $stepNotes = $stepNotes ?? [];
    $cardTitle = $isPgo ? 'Step Pengajuan Izin Kerja PGO' : 'Step Pengajuan Izin Kerja';

    // Kumpulkan daftar permit aktif dari 11 jenis permit (menggunakan fa-lite.css yang sudah tersedia)
    $permitCatalog = [
        'umum' => [
            'label' => 'Permit Umum',
            'icon' => 'fas fa-file-pdf',
            'badgeClass' => 'bg-emerald-600',
            'previewRoute' => 'working-permit.umum.preview',
            'tokenRoute' => 'working-permit.umum.token',
            'regenerateType' => 'umum',
            'editModal' => 'modal-working_permit',
        ],
        'gaspanas' => [
            'label' => 'Gas Panas',
            'icon' => 'fas fa-fire',
            'badgeClass' => 'bg-amber-600',
            'previewRoute' => 'working-permit.gaspanas.preview',
            'tokenRoute' => 'working-permit.gaspanas.token',
            'regenerateType' => 'gaspanas',
            'editModal' => 'modal-working_permit-gaspanas',
        ],
        'air' => [
            'label' => 'Permit Air',
            'icon' => 'fas fa-water',
            'badgeClass' => 'bg-teal-600',
            'previewRoute' => 'working-permit.air.preview',
            'tokenRoute' => 'working-permit.air.token',
            'regenerateType' => 'air',
            'editModal' => 'modal-working_permit-air',
        ],
        'ketinggian' => [
            'label' => 'Ketinggian',
            'icon' => 'fa-solid fa-person-falling',
            'badgeClass' => 'bg-amber-600',
            'previewRoute' => 'working-permit.ketinggian.preview',
            'tokenRoute' => 'working-permit.ketinggian.token',
            'regenerateType' => 'ketinggian',
            'editModal' => 'modal-working_permit-ketinggian',
        ],
        'ruang-tertutup' => [
            'label' => 'Ruang Tertutup',
            'icon' => 'fas fa-door-closed',
            'badgeClass' => 'bg-purple-600',
            'previewRoute' => 'working-permit.ruangtertutup.preview',
            'tokenRoute' => 'working-permit.ruangtertutup.token',
            'regenerateType' => 'ruang-tertutup',
            'editModal' => 'modal-working_permit-ruang-tertutup',
        ],
        'perancah' => [
            'label' => 'Perancah',
            'icon' => 'fa-solid fa-building',
            'badgeClass' => 'bg-orange-600',
            'previewRoute' => 'working-permit.perancah.preview',
            'tokenRoute' => 'working-permit.perancah.token',
            'regenerateType' => 'perancah',
            'editModal' => 'modal-working_permit-perancah',
        ],
        'risiko-panas' => [
            'label' => 'Risiko Panas',
            'icon' => 'fas fa-temperature-high',
            'badgeClass' => 'bg-red-600',
            'previewRoute' => 'working-permit.risiko-panas.preview',
            'tokenRoute' => 'working-permit.risiko-panas.token',
            'regenerateType' => 'risiko-panas',
            'editModal' => 'modal-working_permit-risiko-panas',
        ],
        'beban' => [
            'label' => 'Permit Beban',
            'icon' => 'fas fa-dumbbell',
            'badgeClass' => 'bg-indigo-600',
            'previewRoute' => 'working-permit.beban.preview',
            'tokenRoute' => 'working-permit.beban.token',
            'regenerateType' => 'beban',
            'editModal' => 'modal-working_permit-beban',
        ],
        'penggalian' => [
            'label' => 'Penggalian',
            'icon' => 'fas fa-digging',
            'badgeClass' => 'bg-yellow-700',
            'previewRoute' => 'working-permit.penggalian.preview',
            'tokenRoute' => 'working-permit.penggalian.token',
            'regenerateType' => 'penggalian',
            'editModal' => 'modal-working_permit-penggalian',
        ],
        'pengangkatan' => [
            'label' => 'Pengangkatan',
            'icon' => 'fas fa-anchor',
            'badgeClass' => 'bg-pink-600',
            'previewRoute' => 'working-permit.pengangkatan.preview',
            'tokenRoute' => 'working-permit.pengangkatan.token',
            'regenerateType' => 'pengangkatan',
            'editModal' => 'modal-working_permit-pengangkatan',
        ],
        'listrik-tegangan-tinggi' => [
            'label' => 'Listrik TT',
            'icon' => 'fas fa-bolt',
            'badgeClass' => 'bg-yellow-500',
            'previewRoute' => 'working-permit.listrik-tegangan-tinggi.preview',
            'tokenRoute' => 'working-permit.listrik-tegangan-tinggi.token',
            'regenerateType' => 'listrik-tegangan-tinggi',
            'editModal' => 'modal-working_permit-listrik-tegangan-tinggi',
        ],
    ];

    $activePermits = collect($permitCatalog)
        ->map(function ($cfg, $key) use ($permits) {
            $record = $permits[$key] ?? null;
            if (!$record) {
                return null;
            }

            return array_merge($cfg, [
                'key' => $key,
                'record' => $record,
                'previewUrl' => route($cfg['previewRoute'], ['id' => $record->notification_id]),
            ]);
        })
        ->filter()
        ->values();

    $hasAnyPermit = $activePermits->isNotEmpty();

    // Hitung 5 visual state untuk tiap step tanpa mengubah controller
    $enrichedSteps = collect($steps ?? [])->values()->map(function ($step, $idx) use (
        $notification,
        $dataKontraktor,
        $jsa,
        $hasAnyPermit,
        $stepGateStatuses,
        $uploadsByStep
    ) {
        $code = $step['code'];
        $hasData = match ($code) {
            'op_spk' => (bool) $notification,
            'data_kontraktor' => (bool) ($dataKontraktor ?? null),
            'jsa' => (bool) ($jsa ?? null),
            'working_permit' => $hasAnyPermit,
            'surat_izin_kerja' => ($stepGateStatuses['sik'] ?? null) === 'disetujui',
            default => $uploadsByStep->get($code, collect())->isNotEmpty(),
        };

        if ($step['status'] === 'done') {
            $visualState = 'done';
        } elseif ($step['status'] === 'revisi') {
            $visualState = 'revisi';
        } elseif (!empty($step['enabled']) && $hasData) {
            $visualState = 'review';
        } elseif (!empty($step['enabled']) && !$hasData) {
            $visualState = 'active';
        } else {
            $visualState = 'locked';
        }

        $meta = match ($visualState) {
            'done' => [
                'label' => 'Selesai',
                'pill' => 'bg-emerald-50 text-emerald-700',
                'card' => 'bg-emerald-50/25 border-emerald-200/70',
            ],
            'revisi' => [
                'label' => 'Perlu Revisi',
                'pill' => 'bg-rose-50 text-rose-700',
                'card' => 'bg-rose-50/35 border-rose-200/80',
            ],
            'review' => [
                'label' => 'Menunggu Review',
                'pill' => 'bg-amber-50 text-amber-700',
                'card' => 'bg-amber-50/35 border-amber-200/80',
            ],
            'active' => [
                'label' => 'Perlu Diisi',
                'pill' => 'bg-blue-50 text-blue-700',
                'card' => 'bg-blue-50/35 border-blue-200/90 ring-1 ring-blue-100',
            ],
            default => [
                'label' => 'Pending',
                'pill' => 'bg-slate-100 text-slate-500',
                'card' => 'bg-slate-50/50 border-slate-200/80',
            ],
        };

        return [
            'step' => $step,
            'index' => $idx,
            'number' => $idx + 1,
            'hasData' => $hasData,
            'visualState' => $visualState,
            'statusLabel' => $meta['label'],
            'pillClass' => $meta['pill'],
            'cardClass' => $meta['card'],
        ];
    });

    $connectorClass = function (string $fromState, string $toState): string {
        if ($toState === 'review') {
            return 'border-t-2 border-dashed border-amber-400';
        }
        if ($fromState === 'done' && $toState === 'active') {
            return 'h-0.5 bg-blue-400';
        }
        if ($fromState === 'done' && in_array($toState, ['done', 'revisi'], true)) {
            return 'h-0.5 bg-emerald-400';
        }

        return 'h-0.5 bg-slate-200';
    };
@endphp

<div class="w-full rounded-2xl bg-white border border-slate-200/80 shadow-sm">
    {{-- Collapsible Card Header Accordion --}}
    @include('pengajuan-user.partials.stepper-header', [
        'title' => $cardTitle,
        'steps' => $steps,
        'isPgo' => $isPgo,
    ])

    {{-- Konten Stepper (Collapsible) --}}
    <div
        x-show="expanded"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-1"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-1"
        class="px-4 py-5 sm:px-6 sm:py-6"
    >
        @if ($isPgo)
            <div class="mb-6 flex items-center gap-2 rounded-xl bg-amber-50/80 border border-amber-200/70 px-3.5 py-2 text-xs text-amber-800">
                <svg class="w-4 h-4 text-amber-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <circle cx="12" cy="12" r="10" />
                    <line x1="12" y1="8" x2="12" y2="12" />
                    <line x1="12" y1="16" x2="12.01" y2="16" />
                </svg>
                <span>Setiap tahap memerlukan persetujuan Admin K3 sebelum melanjutkan ke tahap berikutnya.</span>
            </div>
        @endif

        {{-- ==================== DESKTOP LAYOUT (lg+) ==================== --}}
        <div class="hidden lg:block">
            @if (!$isPgo)
                @php
                    $row1 = $enrichedSteps->slice(0, 7)->values();
                    $row2 = $enrichedSteps->slice(7)->values();
                    $step7State = $row1->last()['visualState'] ?? 'locked';
                    $step8State = $row2->first()['visualState'] ?? 'locked';
                    $sConnectorColor = $step7State === 'done'
                        ? ($step8State === 'review' ? '#fbbf24' : ($step8State === 'active' ? '#60a5fa' : '#34d399'))
                        : '#cbd5e1';
                @endphp

                {{-- BARIS 1: Tahap 1–7 --}}
                <div class="grid grid-cols-7 gap-3 relative">
                    @foreach ($row1 as $rIdx => $item)
                        @php $nextItem = $row1->get($rIdx + 1); @endphp
                        <div class="relative flex flex-col items-center px-1">
                            @if ($nextItem)
                                <div class="absolute left-1/2 top-[22px] w-[calc(100%+0.75rem)] {{ $connectorClass($item['visualState'], $nextItem['visualState']) }} z-0 pointer-events-none"></div>
                            @endif

                            @include('pengajuan-user.partials.step-circle', [
                                'visualState' => $item['visualState'],
                                'number' => $item['number'],
                                'size' => 'md',
                            ])

                            <p class="mt-2.5 text-xs font-semibold text-center text-slate-800 leading-tight min-h-[2rem] flex items-center justify-center">
                                {{ $item['step']['title'] }}
                            </p>

                            <span class="mt-1 inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $item['pillClass'] }}">
                                {{ $item['statusLabel'] }}
                            </span>

                            @include('pengajuan-user.partials.step-actions', [
                                'step' => $item['step'],
                                'visualState' => $item['visualState'],
                                'layout' => 'desktop',
                                'isPgo' => false,
                                'notification' => $notification,
                                'dataKontraktor' => $dataKontraktor ?? null,
                                'jsa' => $jsa ?? null,
                                'permits' => $permits,
                                'activePermits' => $activePermits,
                                'uploadsByStep' => $uploadsByStep,
                                'stepGateStatuses' => $stepGateStatuses,
                                'stepNotes' => $stepNotes,
                            ])
                        </div>
                    @endforeach
                </div>

                {{-- S-CONNECTOR HALUS: Tahap 7 -> Tahap 8 --}}
                @if ($row2->isNotEmpty())
                    <div class="relative my-2 h-14" aria-hidden="true">
                        <svg viewBox="0 0 1000 100" preserveAspectRatio="none" class="w-full h-14 overflow-visible pointer-events-none">
                            <path
                                d="M 929 0 L 929 30 Q 929 50 905 50 L 166 50 Q 142 50 142 70 L 142 100"
                                fill="none"
                                stroke="{{ $sConnectorColor }}"
                                stroke-width="2"
                                vector-effect="non-scaling-stroke"
                                stroke-linecap="round"
                                @if ($step7State === 'done' && $step8State === 'review') stroke-dasharray="6 4" @endif
                            />
                        </svg>
                    </div>

                    {{-- BARIS 2: Tahap 8–13 --}}
                    <div class="grid grid-cols-6 gap-3 max-w-[86%] mx-auto relative">
                        @foreach ($row2 as $rIdx => $item)
                            @php $nextItem = $row2->get($rIdx + 1); @endphp
                            <div class="relative flex flex-col items-center px-1">
                                @if ($nextItem)
                                    <div class="absolute left-1/2 top-[22px] w-[calc(100%+0.75rem)] {{ $connectorClass($item['visualState'], $nextItem['visualState']) }} z-0 pointer-events-none"></div>
                                @endif

                                @include('pengajuan-user.partials.step-circle', [
                                    'visualState' => $item['visualState'],
                                    'number' => $item['number'],
                                    'size' => 'md',
                                ])

                                <p class="mt-2.5 text-xs font-semibold text-center text-slate-800 leading-tight min-h-[2rem] flex items-center justify-center">
                                    {{ $item['step']['title'] }}
                                </p>

                                <span class="mt-1 inline-flex items-center rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $item['pillClass'] }}">
                                    {{ $item['statusLabel'] }}
                                </span>

                                @include('pengajuan-user.partials.step-actions', [
                                    'step' => $item['step'],
                                    'visualState' => $item['visualState'],
                                    'layout' => 'desktop',
                                    'isPgo' => false,
                                    'notification' => $notification,
                                    'dataKontraktor' => $dataKontraktor ?? null,
                                    'jsa' => $jsa ?? null,
                                    'permits' => $permits,
                                    'activePermits' => $activePermits,
                                    'uploadsByStep' => $uploadsByStep,
                                    'stepGateStatuses' => $stepGateStatuses,
                                    'stepNotes' => $stepNotes,
                                ])
                            </div>
                        @endforeach
                    </div>
                @endif
            @else
                {{-- KARYAWAN PGO: 3 Tahap dalam 1 Baris Lega --}}
                <div class="grid grid-cols-3 gap-8 max-w-4xl mx-auto relative">
                    @foreach ($enrichedSteps as $rIdx => $item)
                        @php $nextItem = $enrichedSteps->get($rIdx + 1); @endphp
                        <div class="relative flex flex-col items-center px-2">
                            @if ($nextItem)
                                <div class="absolute left-1/2 top-[22px] w-[calc(100%+2rem)] {{ $connectorClass($item['visualState'], $nextItem['visualState']) }} z-0 pointer-events-none"></div>
                            @endif

                            @include('pengajuan-user.partials.step-circle', [
                                'visualState' => $item['visualState'],
                                'number' => $item['number'],
                                'size' => 'md',
                            ])

                            <p class="mt-2.5 text-sm font-semibold text-center text-slate-800 leading-tight">
                                {{ $item['step']['title'] }}
                            </p>

                            <span class="mt-1.5 inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $item['pillClass'] }}">
                                {{ $item['statusLabel'] }}
                            </span>

                            @include('pengajuan-user.partials.step-actions', [
                                'step' => $item['step'],
                                'visualState' => $item['visualState'],
                                'layout' => 'desktop',
                                'isPgo' => true,
                                'notification' => $notification,
                                'dataKontraktor' => null,
                                'jsa' => $jsa ?? null,
                                'permits' => $permits,
                                'activePermits' => $activePermits,
                                'uploadsByStep' => $uploadsByStep,
                                'stepGateStatuses' => $stepGateStatuses,
                                'stepNotes' => $stepNotes,
                            ])
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- ==================== MOBILE LAYOUT (< lg) — BERSIH TANPA GARIS ==================== --}}
        <div class="lg:hidden space-y-3">
            @foreach ($enrichedSteps as $item)
                <div class="rounded-xl border p-3.5 transition {{ $item['cardClass'] }}">
                    <div class="flex items-center justify-between gap-3">
                        <div class="flex items-center gap-3 min-w-0">
                            @include('pengajuan-user.partials.step-circle', [
                                'visualState' => $item['visualState'],
                                'number' => $item['number'],
                                'size' => 'sm',
                            ])
                            <p class="text-sm font-semibold text-slate-800 leading-snug">
                                {{ $item['step']['title'] }}
                            </p>
                        </div>

                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[11px] font-semibold shrink-0 {{ $item['pillClass'] }}">
                            {{ $item['statusLabel'] }}
                        </span>
                    </div>

                    <div class="pl-12">
                        @include('pengajuan-user.partials.step-actions', [
                            'step' => $item['step'],
                            'visualState' => $item['visualState'],
                            'layout' => 'mobile',
                            'isPgo' => $isPgo,
                            'notification' => $notification,
                            'dataKontraktor' => $dataKontraktor ?? null,
                            'jsa' => $jsa ?? null,
                            'permits' => $permits,
                            'activePermits' => $activePermits,
                            'uploadsByStep' => $uploadsByStep,
                            'stepGateStatuses' => $stepGateStatuses,
                            'stepNotes' => $stepNotes,
                        ])
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
