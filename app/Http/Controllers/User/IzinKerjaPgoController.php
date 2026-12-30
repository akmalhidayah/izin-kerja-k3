<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Controllers\User\JsaController;
use Illuminate\Http\Request;
use App\Models\Notification;
use App\Models\Jsa;
use App\Models\UmumWorkPermit;
use App\Models\WorkPermitGasPanas;
use App\Models\WorkPermitAir;
use App\Models\WorkPermitKetinggian;
use App\Models\WorkPermitPengangkatan;
use App\Models\WorkPermitPenggalian;
use App\Models\WorkPermitRisikoPanas;
use App\Models\WorkPermitRuangTertutup;
use App\Models\WorkPermitPerancah;
use App\Models\WorkPermitBeban;
use App\Models\WorkPermitListrikTeganganTinggi;
use App\Models\WorkPermitDetail;
use App\Models\StepApproval;

class IzinKerjaPgoController extends Controller
{
    public function index(Request $request)
    {
        $userId = auth()->id();

        // Ambil semua pengajuan
        $allNotifications = Notification::where('user_id', $userId)
            ->latest()
            ->get(['id', 'number', 'type', 'description', 'created_at']);
        $selectedId = $request->get('notification_id') ?? $allNotifications->first()?->id;

        // Step khusus PGO (3 step saja)
        $stepTitles = [
            'op_spk' => 'Buat Notifikasi/OP/SPK',
            'jsa' => 'Input JSA',
            'working_permit' => 'Input Working Permit',
        ];

        // Jika belum ada pengajuan sama sekali
        if (!$selectedId) {
            $steps = collect($stepTitles)->map(function ($title, $code) {
                return [
                    'title' => $title,
                    'code' => $code,
                    'status' => 'pending',
                    'enabled' => false,
                ];
            })->values();

            return view('pengajuan-user.izin-kerja-pgo', [
                'notifications' => $allNotifications,
                'pickerItems' => [],
                'selectedId' => null,
                'notification' => null,
                'jsa' => null,
                'permits' => [],
                'detail' => null,
                'closure' => null,
                'dataKontraktor' => null,
                'steps' => $steps,
                'generatedNoJsa' => null,
                'stepApprovals' => [],
                'stepGateStatuses' => [],
                'stepNotes' => [],
                'renderPermitFormsEagerly' => false,
            ]);
        }

        // Ambil data utama
        $notification = Notification::with('assignedAdmin:id,name')
            ->where('id', $selectedId)
            ->where('user_id', $userId)
            ->firstOrFail();

        // Data terkait
        $jsa = Jsa::where('notification_id', $selectedId)->first();
        $generatedNoJsa = $jsa ? null : (new JsaController)->getGeneratedNoJsa();
        $renderPermitFormsEagerly = $request->session()->getOldInput() !== [];
        $permitColumns = $renderPermitFormsEagerly
            ? ['*']
            : ['id', 'notification_id', 'token', 'token_expires_at'];

        $permits = [
            'umum' => UmumWorkPermit::where('notification_id', $selectedId)->first($permitColumns),
            'gaspanas' => WorkPermitGasPanas::where('notification_id', $selectedId)->first($permitColumns),
            'air' => WorkPermitAir::where('notification_id', $selectedId)->first($permitColumns),
            'ketinggian' => WorkPermitKetinggian::where('notification_id', $selectedId)->first($permitColumns),
            'pengangkatan' => WorkPermitPengangkatan::where('notification_id', $selectedId)->first($permitColumns),
            'penggalian' => WorkPermitPenggalian::where('notification_id', $selectedId)->first($permitColumns),
            'risiko-panas' => WorkPermitRisikoPanas::where('notification_id', $selectedId)->first($permitColumns),
            'ruang-tertutup' => WorkPermitRuangTertutup::where('notification_id', $selectedId)->first($permitColumns),
            'beban' => WorkPermitBeban::where('notification_id', $selectedId)->first($permitColumns),
            'perancah' => WorkPermitPerancah::where('notification_id', $selectedId)->first($permitColumns),
            'listrik-tegangan-tinggi' => WorkPermitListrikTeganganTinggi::where('notification_id', $selectedId)->first($permitColumns),
        ];

        $detail = null;
        $closure = null;
        if ($renderPermitFormsEagerly) {
            $detailsByType = WorkPermitDetail::with('closure')
                ->where('notification_id', $selectedId)
                ->get()
                ->keyBy('permit_type');
            $detail = $detailsByType->first();
            $closure = $detail?->closure;
            $detailTypeMap = ['ruang-tertutup' => 'ruangtertutup'];

            foreach ($permits as $type => $permit) {
                if (!$permit) {
                    continue;
                }

                $permitDetail = $detailsByType->get($detailTypeMap[$type] ?? $type);
                $permit->setRelation('detail', $permitDetail);
                $permit->setRelation('closure', $permitDetail?->closure);
            }
        }

        // Ambil approval status dari admin
        $approvalRecords = StepApproval::where('notification_id', $selectedId)
            ->get(['step', 'status', 'catatan'])
            ->keyBy('step');
        $stepApprovals = $approvalRecords->pluck('status', 'step')->all();
        $stepNotes = $approvalRecords->pluck('catatan', 'step')->all();

        // 🔥 BUILD STEP (FIX TOTAL)
        $steps = [];
        $previousApproved = true;

        foreach ($stepTitles as $code => $title) {

            $approvalStatus = strtolower($stepApprovals[$code] ?? 'menunggu');

            // ✅ Status hanya berdasarkan approval admin
            $status = match ($approvalStatus) {
                'disetujui' => 'done',
                'revisi' => 'revisi',
                default => 'pending',
            };

            // ✅ Step hanya aktif jika sebelumnya sudah selesai
            $enabled = $previousApproved;

            $steps[] = [
                'title' => $title,
                'code' => $code,
                'status' => $status,
                'enabled' => $enabled,
            ];

            // 🔒 Lock step berikutnya
            if ($status !== 'done') {
                $previousApproved = false;
            }
        }

        $pickerItems = $this->buildPickerItems($allNotifications, array_keys($stepTitles));

        return view('pengajuan-user.izin-kerja-pgo', [
            'notifications' => $allNotifications,
            'pickerItems' => $pickerItems,
            'selectedId' => $selectedId,
            'notification' => $notification,
            'jsa' => $jsa,
            'permits' => $permits,
            'detail' => $detail,
            'closure' => $closure,
            'dataKontraktor' => null,
            'steps' => $steps,
            'generatedNoJsa' => $generatedNoJsa,
            'stepNotes' => $stepNotes,
            'stepApprovals' => $stepApprovals,
            'stepGateStatuses' => $stepApprovals,
            'renderPermitFormsEagerly' => $renderPermitFormsEagerly,
        ]);
    }

    private function buildPickerItems($notifications, array $stepCodes): array
    {
        if ($notifications->isEmpty()) {
            return [];
        }

        $approvalsByNotification = StepApproval::whereIn('notification_id', $notifications->pluck('id'))
            ->get(['notification_id', 'step', 'status', 'signature_senior_manager'])
            ->groupBy('notification_id');

        $months = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];
        $currentYear = (int) now()->year;
        $totalSteps = count($stepCodes);

        return $notifications->map(function ($notif) use (
            $approvalsByNotification,
            $stepCodes,
            $totalSteps,
            $months,
            $currentYear
        ) {
            $records = $approvalsByNotification->get($notif->id, collect());
            $byStep = $records->groupBy('step')->map->first();

            $doneCount = 0;
            foreach ($stepCodes as $code) {
                if (strtolower((string) ($byStep->get($code)?->status ?? '')) === 'disetujui') {
                    $doneCount++;
                }
            }

            $doneCount = min($doneCount, $totalSteps);
            $hasRevisi = $records
                ->whereIn('step', $stepCodes)
                ->contains(fn ($record) => strtolower((string) $record->status) === 'revisi');

            $state = $hasRevisi
                ? 'revisi'
                : ($doneCount >= $totalSteps ? 'selesai' : 'proses');

            $createdAt = $notif->created_at;
            $shortMonth = $createdAt ? ($months[(int) $createdAt->format('n')] ?? $createdAt->format('M')) : '';
            $fullDate = $createdAt ? ($createdAt->format('d') . ' ' . $shortMonth . ' ' . $createdAt->format('Y')) : '-';
            $shortDate = $createdAt
                ? (((int) $createdAt->format('Y') === $currentYear)
                    ? ($createdAt->format('d') . ' ' . $shortMonth)
                    : $fullDate)
                : '-';

            return [
                'id' => (int) $notif->id,
                'number' => (string) ($notif->number ?? '-'),
                'done_count' => $doneCount,
                'total_steps' => $totalSteps,
                'has_revisi' => $hasRevisi,
                'state' => $state,
                'description' => trim((string) ($notif->description ?? '')),
                'short_date' => $shortDate,
                'full_date' => $fullDate,
                'url' => route('dashboard', ['notification_id' => $notif->id]),
            ];
        })->values()->all();
    }
}
