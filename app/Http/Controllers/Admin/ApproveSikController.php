<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notification;
use App\Models\StepApproval;
use App\Models\Jsa;
use App\Models\UmumWorkPermit;
use App\Models\WorkPermitAir;
use App\Models\WorkPermitGasPanas;
use App\Models\WorkPermitBeban;
use App\Models\WorkPermitKetinggian;
use App\Models\WorkPermitPengangkatan;
use App\Models\WorkPermitPenggalian;
use App\Models\WorkPermitPerancah;
use App\Models\WorkPermitRisikoPanas;
use App\Models\WorkPermitRuangTertutup;
use App\Models\WorkPermitListrikTeganganTinggi;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ApproveSikController extends Controller
{
    private function deleteStoredSignature(?string $path): void
    {
        if (!$path || !is_string($path)) {
            return;
        }

        $relativePath = str_starts_with($path, 'storage/')
            ? substr($path, strlen('storage/'))
            : $path;

        Storage::disk('public')->delete($relativePath);
    }

    private function storeSignatureForRole(Request $request, $id, string $column, string $filePrefix)
    {
        $request->validate([
            'signature' => 'required|string',
        ]);

        $stepApproval = StepApproval::where('notification_id', $id)
            ->where('step', 'sik')
            ->first();

        if (!$stepApproval || ($stepApproval->status ?? null) !== 'disetujui') {
            return back()->with('error', 'Step SIK belum disetujui atau tidak ditemukan.');
        }

        $path = $this->saveSignature($request->signature, $filePrefix);

        if (!$path) {
            return back()->with('error', 'Gagal menyimpan tanda tangan!');
        }

        if (!empty($stepApproval->$column)) {
            $this->deleteStoredSignature($stepApproval->$column);
        }

        $stepApproval->$column = $path;
        $stepApproval->save();

        return redirect()->back()->with('success', 'Tanda tangan berhasil disimpan.');
    }

    public function index(Request $request)
    {
        $query = Notification::with(['user', 'assignedAdmin', 'sikStep', 'stepApprovals']);

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($q) use ($search) {
                $q->where('number', 'like', "%{$search}%")
                    ->orWhere('type', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    })
                    ->orWhereHas('assignedAdmin', function ($adminQuery) use ($search) {
                        $adminQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('bulan')) {
            $query->whereMonth('created_at', $request->bulan);
        } else {
            $query->whereMonth('created_at', now()->month);
        }

        if ($request->filled('tahun')) {
            $query->whereYear('created_at', $request->tahun);
        } else {
            $query->whereYear('created_at', now()->year);
        }

        $vendorQuery = (clone $query)->whereHas('user', fn($q) => $q->where('usertype', 'user'));
        $pgoQuery = (clone $query)->whereHas('user', fn($q) => $q->where('usertype', 'pgo'));

        $filter = $request->get('usertype');
        if ($filter === 'pgo') {
            $vendorRows = collect();
            $pgoRows = $pgoQuery->latest()->get();
        } elseif ($filter === 'user') {
            $vendorRows = $vendorQuery->latest()->get();
            $pgoRows = collect();
        } else {
            $vendorRows = $vendorQuery->latest()->get();
            $pgoRows = $pgoQuery->latest()->get();
        }

        if ($pgoRows->isNotEmpty()) {
            $pgoIds = $pgoRows->pluck('id')->all();
            $jsaIds = Jsa::whereIn('notification_id', $pgoIds)
                ->pluck('notification_id')
                ->flip();

            $permitModels = [
                UmumWorkPermit::class,
                WorkPermitAir::class,
                WorkPermitGasPanas::class,
                WorkPermitBeban::class,
                WorkPermitKetinggian::class,
                WorkPermitPengangkatan::class,
                WorkPermitPenggalian::class,
                WorkPermitPerancah::class,
                WorkPermitRisikoPanas::class,
                WorkPermitRuangTertutup::class,
                WorkPermitListrikTeganganTinggi::class,
            ];

            $permitIds = collect();
            foreach ($permitModels as $model) {
                if (class_exists($model)) {
                    $permitIds = $permitIds->merge(
                        $model::whereIn('notification_id', $pgoIds)->pluck('notification_id')
                    );
                }
            }
            $permitIds = $permitIds->flip();

            $pgoRows->each(function ($row) use ($jsaIds, $permitIds) {
                $revisi = $row->stepApprovals
                    ->whereIn('step', ['op_spk', 'jsa', 'working_permit'])
                    ->contains('status', 'revisi');

                $hasJsa = $jsaIds->has($row->id);
                $hasPermit = $permitIds->has($row->id);

                $row->pgo_has_revisi = $revisi;
                $row->pgo_is_allowed = $hasJsa && $hasPermit;
            });
        }

        return view('admin.approvesik', compact('vendorRows', 'pgoRows', 'filter'));
    }

    public function storeSignature(Request $request, $id)
    {
        return $this->storeSignatureForRole($request, $id, 'signature_senior_manager', 'senior_manager');
    }

    public function storeManagerSignature(Request $request, $id)
    {
        return $this->storeSignatureForRole($request, $id, 'signature_manager', 'manager');
    }

    private function saveSignature($base64, $role)
    {
        if (!$base64 || !is_string($base64) || !str_starts_with($base64, 'data:image/png;base64,')) {
            return null;
        }

        $encoded = substr($base64, strlen('data:image/png;base64,'));
        $encoded = str_replace(' ', '+', $encoded);
        $raw = base64_decode($encoded, true);

        if ($raw === false || !$this->isValidPngBinary($raw)) {
            return null;
        }

        $folder = 'signatures/sik/';
        $filename = $role . '_' . Str::random(10) . '.png';
        $relativePath = $folder . $filename;
        $pngBinary = $raw;

        if (function_exists('imagecreatefromstring')) {
            $img = @imagecreatefromstring($raw);
            if ($img === false) {
                return null;
            }

            $cropped = $this->cropTransparentPng($img);
            if ($cropped) {
                imagedestroy($img);
                $img = $cropped;
            }

            ob_start();
            $rendered = imagepng($img);
            $output = ob_get_clean();
            imagedestroy($img);

            if (!$rendered || !is_string($output) || $output === '') {
                return null;
            }

            $pngBinary = $output;
        }

        Storage::disk('public')->put($relativePath, $pngBinary);

        return 'storage/' . $relativePath;
    }

    private function cropTransparentPng($img)
    {
        $width = imagesx($img);
        $height = imagesy($img);

        $minX = $width;
        $minY = $height;
        $maxX = 0;
        $maxY = 0;
        $found = false;

        for ($y = 0; $y < $height; $y++) {
            for ($x = 0; $x < $width; $x++) {
                $rgba = imagecolorat($img, $x, $y);
                $alpha = ($rgba & 0x7F000000) >> 24;
                if ($alpha < 127) {
                    $found = true;
                    if ($x < $minX) $minX = $x;
                    if ($y < $minY) $minY = $y;
                    if ($x > $maxX) $maxX = $x;
                    if ($y > $maxY) $maxY = $y;
                }
            }
        }

        if (!$found) {
            return null;
        }

        $pad = 2;
        $minX = max(0, $minX - $pad);
        $minY = max(0, $minY - $pad);
        $maxX = min($width - 1, $maxX + $pad);
        $maxY = min($height - 1, $maxY + $pad);

        $newW = $maxX - $minX + 1;
        $newH = $maxY - $minY + 1;

        $newImg = imagecreatetruecolor($newW, $newH);
        imagealphablending($newImg, false);
        imagesavealpha($newImg, true);
        $transparent = imagecolorallocatealpha($newImg, 0, 0, 0, 127);
        imagefilledrectangle($newImg, 0, 0, $newW, $newH, $transparent);

        imagecopy($newImg, $img, 0, 0, $minX, $minY, $newW, $newH);

        return $newImg;
    }
}
