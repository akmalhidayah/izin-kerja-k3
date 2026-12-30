<x-app-layout>
    @include('components.permit-mobile-style')
    <section class="pt-3 pb-8 px-2.5 sm:px-4 lg:px-5">
        <div
            x-data="{ expanded: true, activeModal: null, selectedPermit: 'umum', openPopover: null }"
            @keydown.escape.window="openPopover = null"
            class="w-full space-y-3"
        >
            @include('pengajuan-user.partials.submission-toolbar', [
                'notifications' => $notifications,
                'selectedId' => $selectedId,
                'notification' => $notification,
                'steps' => $steps,
                'isPgo' => false,
            ])

            @if(session('success'))
                <div class="bg-green-500 text-white p-2 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-500 text-white p-2 rounded">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-50 border border-red-300 text-red-700 p-3 rounded text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- White Stepper Card (Desktop 7+6 S-Connector & Mobile Clean Cards) --}}
            @include('pengajuan-user.partials.stepper-card', [
                'steps' => $steps,
                'isPgo' => false,
                'notification' => $notification,
                'dataKontraktor' => $dataKontraktor,
                'jsa' => $jsa,
                'permits' => $permits,
                'uploadsByStep' => $uploadsByStep,
                'stepGateStatuses' => $stepGateStatuses,
                'stepNotes' => $stepNotes,
            ])

            {{-- Seluruh Modal Langkah (Dirender 1 Kali di DOM) --}}
            @php
                $permitUmum = $permits['umum'] ?? null;
                $permitGas = $permits['gaspanas'] ?? null;
                $permitAir = $permits['air'] ?? null;
                $permitKetinggian = $permits['ketinggian'] ?? null;
                $permitRuangTertutup = $permits['ruang-tertutup'] ?? null;
                $permitPerancah = $permits['perancah'] ?? null;
                $permitRisikoPanas = $permits['risiko-panas'] ?? null;
                $permitBeban = $permits['beban'] ?? null;
                $permitPenggalian = $permits['penggalian'] ?? null;
                $permitPengangkatan = $permits['pengangkatan'] ?? null;
                $permitListrikTeganganTinggi = $permits['listrik-tegangan-tinggi'] ?? null;

                $permitUmumDetail = $renderPermitFormsEagerly ? $permitUmum?->detail : null;
                $permitUmumClosure = $renderPermitFormsEagerly ? $permitUmum?->closure : null;
            @endphp

            @foreach ($steps as $step)
                @if ($step['code'] === 'op_spk')
                    @include('components.steps.modal-op', [
                        'id' => 'modal-' . $step['code'],
                        'notification' => $notification,
                        'stepName' => $step['code'],
                    ])
                @elseif ($step['code'] === 'data_kontraktor')
                    @include('components.steps.modal-data-kontraktor', [
                        'label' => 'Input Data Kontraktor',
                        'id' => 'modal-data-kontraktor',
                        'notification' => $notification,
                        'stepName' => 'data_kontraktor',
                    ])
                @elseif ($step['code'] === 'jsa')
                    @if (!$jsa)
                        @include('components.steps.modal-jsa', [
                            'id' => 'modal-jsa-create',
                            'notification' => $notification,
                            'stepName' => $step['code'],
                        ])
                    @else
                        @include('components.steps.modal-jsa-edit', [
                            'id' => 'modal-jsa-edit',
                            'notification' => $notification,
                            'stepName' => $step['code'],
                            'jsa' => $jsa,
                        ])
                    @endif
                @elseif ($step['code'] === 'working_permit')
                    @if ($notification)
                        @if ($renderPermitFormsEagerly)
                            @include('components.steps.modal-working-permit', [
                                'id' => 'modal-' . $step['code'],
                                'notification' => $notification,
                                'stepName' => $step['code'],
                                'permitUmum' => $permitUmum ?? null,
                            ])
                            @include('components.steps.modal-working-permit-gaspanas', [
                                'label' => 'Edit Gas Panas',
                                'id' => 'modal-' . $step['code'] . '-gaspanas',
                                'notification' => $notification,
                                'stepName' => $step['code'],
                                'permitGas' => $permitGas ?? null,
                                'detail' => $permitGas?->detail ?? $permitUmumDetail,
                                'closure' => $permitGas?->closure ?? $permitUmumClosure,
                            ])
                            @include('components.steps.modal-working-permit-air', [
                                'label' => 'Edit Air',
                                'id' => 'modal-' . $step['code'] . '-air',
                                'notification' => $notification,
                                'stepName' => $step['code'],
                                'permitAir' => $permitAir ?? null,
                                'detail' => $permitAir?->detail ?? $permitUmumDetail,
                                'closure' => $permitAir?->closure ?? $permitUmumClosure,
                            ])
                            @include('components.steps.modal-working-permit-ketinggian', [
                                'label' => 'Edit Ketinggian',
                                'id' => 'modal-' . $step['code'] . '-ketinggian',
                                'notification' => $notification,
                                'stepName' => $step['code'],
                                'permitKetinggian' => $permitKetinggian ?? null,
                                'detail' => $permitKetinggian?->detail ?? $permitUmumDetail,
                                'closure' => $permitKetinggian?->closure ?? $permitUmumClosure,
                            ])
                            @include('components.steps.modal-working-permit-ruang-tertutup', [
                                'label' => 'Edit Ruang Tertutup',
                                'id' => 'modal-' . $step['code'] . '-ruang-tertutup',
                                'notification' => $notification,
                                'stepName' => $step['code'],
                                'permitRuangTertutup' => $permitRuangTertutup ?? null,
                                'detail' => $permitRuangTertutup?->detail ?? $permitUmumDetail,
                                'closure' => $permitRuangTertutup?->closure ?? $permitUmumClosure,
                            ])
                            @include('components.steps.modal-working-permit-perancah', [
                                'label' => 'Edit Perancah',
                                'id' => 'modal-' . $step['code'] . '-perancah',
                                'notification' => $notification,
                                'stepName' => $step['code'],
                                'permitPerancah' => $permitPerancah ?? null,
                                'detail' => $permitPerancah?->detail ?? $permitUmumDetail,
                                'closure' => $permitPerancah?->closure ?? $permitUmumClosure,
                            ])
                            @include('components.steps.modal-working-permit-risiko-panas', [
                                'label' => 'Edit Risiko Panas',
                                'id' => 'modal-' . $step['code'] . '-risiko-panas',
                                'notification' => $notification,
                                'stepName' => $step['code'],
                                'permitRisikoPanas' => $permitRisikoPanas ?? null,
                                'detail' => $permitRisikoPanas?->detail ?? $permitUmumDetail,
                                'closure' => $permitRisikoPanas?->closure ?? $permitUmumClosure,
                            ])
                            @include('components.steps.modal-working-permit-beban', [
                                'label' => 'Edit Beban',
                                'id' => 'modal-' . $step['code'] . '-beban',
                                'notification' => $notification,
                                'stepName' => $step['code'],
                                'permitBeban' => $permitBeban ?? null,
                                'detail' => $permitBeban?->detail ?? $permitUmumDetail,
                                'closure' => $permitBeban?->closure ?? $permitUmumClosure,
                            ])
                            @include('components.steps.modal-working-permit-penggalian', [
                                'label' => 'Edit Penggalian',
                                'id' => 'modal-' . $step['code'] . '-penggalian',
                                'notification' => $notification,
                                'stepName' => $step['code'],
                                'permitPenggalian' => $permitPenggalian ?? null,
                                'detail' => $permitPenggalian?->detail ?? $permitUmumDetail,
                                'closure' => $permitPenggalian?->closure ?? $permitUmumClosure,
                            ])
                            @include('components.steps.modal-working-permit-pengangkatan', [
                                'label' => 'Edit Pengangkatan',
                                'id' => 'modal-' . $step['code'] . '-pengangkatan',
                                'notification' => $notification,
                                'stepName' => $step['code'],
                                'permitPengangkatan' => $permitPengangkatan ?? null,
                                'detail' => $permitPengangkatan?->detail ?? $permitUmumDetail,
                                'closure' => $permitPengangkatan?->closure ?? $permitUmumClosure,
                            ])
                            @include('components.steps.modal-working-permit-listrik-tegangan-tinggi', [
                                'label' => 'Edit Listrik Tegangan Tinggi',
                                'id' => 'modal-' . $step['code'] . '-listrik-tegangan-tinggi',
                                'notification' => $notification,
                                'stepName' => $step['code'],
                                'permitListrikTeganganTinggi' => $permitListrikTeganganTinggi ?? null,
                            ])
                            @include('components.steps.modal-tambah-lainnya', [
                                'label' => 'Tambah Permit Lain',
                                'id' => 'modal-tambah-lainnya',
                                'notification' => $notification,
                                'stepName' => $step['code'],
                                'permits' => $permits ?? [],
                                'eager' => true,
                            ])
                        @else
                            @include('components.steps.modal-working-permit-lazy', ['id' => 'modal-working_permit', 'title' => 'Form Working Permit', 'type' => 'umum', 'notification' => $notification])
                            @include('components.steps.modal-working-permit-lazy', ['id' => 'modal-working_permit-gaspanas', 'title' => 'Edit Working Permit Gas Panas', 'type' => 'gaspanas', 'notification' => $notification])
                            @include('components.steps.modal-working-permit-lazy', ['id' => 'modal-working_permit-air', 'title' => 'Edit Working Permit Air', 'type' => 'air', 'notification' => $notification, 'maxWidth' => 'max-w-5xl'])
                            @include('components.steps.modal-working-permit-lazy', ['id' => 'modal-working_permit-ketinggian', 'title' => 'Edit Working Permit Ketinggian', 'type' => 'ketinggian', 'notification' => $notification, 'maxWidth' => 'max-w-5xl'])
                            @include('components.steps.modal-working-permit-lazy', ['id' => 'modal-working_permit-ruang-tertutup', 'title' => 'Edit Working Permit Ruang Tertutup', 'type' => 'ruang-tertutup', 'notification' => $notification])
                            @include('components.steps.modal-working-permit-lazy', ['id' => 'modal-working_permit-perancah', 'title' => 'Edit Perancah', 'type' => 'perancah', 'notification' => $notification, 'maxWidth' => 'max-w-6xl'])
                            @include('components.steps.modal-working-permit-lazy', ['id' => 'modal-working_permit-risiko-panas', 'title' => 'Edit Risiko Panas', 'type' => 'risiko-panas', 'notification' => $notification])
                            @include('components.steps.modal-working-permit-lazy', ['id' => 'modal-working_permit-beban', 'title' => 'Edit Working Permit Beban', 'type' => 'beban', 'notification' => $notification])
                            @include('components.steps.modal-working-permit-lazy', ['id' => 'modal-working_permit-penggalian', 'title' => 'Edit Working Permit Penggalian', 'type' => 'penggalian', 'notification' => $notification])
                            @include('components.steps.modal-working-permit-lazy', ['id' => 'modal-working_permit-pengangkatan', 'title' => 'Edit Working Permit Pengangkatan', 'type' => 'pengangkatan', 'notification' => $notification])
                            @include('components.steps.modal-working-permit-lazy', ['id' => 'modal-working_permit-listrik-tegangan-tinggi', 'title' => 'Edit Listrik Tegangan Tinggi', 'type' => 'listrik-tegangan-tinggi', 'notification' => $notification, 'maxWidth' => 'max-w-5xl'])
                            @include('components.steps.modal-tambah-lainnya', [
                                'label' => 'Tambah Permit Lain',
                                'id' => 'modal-tambah-lainnya',
                                'notification' => $notification,
                                'stepName' => $step['code'],
                                'permits' => $permits ?? [],
                                'eager' => false,
                            ])
                        @endif
                    @endif
                @elseif ($step['code'] !== 'surat_izin_kerja')
                    @include('components.steps.modal-upload', [
                        'id' => 'modal-' . $step['code'],
                        'notification' => $notification,
                        'stepName' => $step['code'],
                        'label' => $step['title'],
                    ])
                @endif
            @endforeach
        </div>
    </section>

    @include('components.sign-pad')
</x-app-layout>
