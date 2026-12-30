<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\StepApproval;
use App\Models\Upload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class UploadController extends Controller
{
    public const ALLOWED_STEPS = [
        'bpjs',
        'fakta_integritas',
        'sertifikasi_ak3',
        'ktp',
        'surat_kesehatan',
        'struktur_organisasi',
        'post_test',
        'bukti_serah_terima',
    ];

    public function store(Request $request)
    {
        if (auth()->user()?->isPgo()) {
            return back()->with('error', 'Akses ditolak untuk akun PGO.');
        }

        $validated = $request->validate([
            'notification_id' => 'required|exists:notifications,id',
            'step_name' => ['required', 'string', Rule::in(self::ALLOWED_STEPS)],
            'file' => 'required|file|mimes:pdf,jpg,png|max:5120',
        ]);

        $notification = $this->findAccessibleNotification($validated['notification_id']);

        if (!$notification) {
            return back()->with('error', 'Notifikasi tidak valid atau tidak dapat diakses.');
        }

        try {
            $filePath = $request->file('file')->store('uploads', 'public');

            Upload::create([
                'notification_id' => $notification->id,
                'step' => $validated['step_name'],
                'file_path' => $filePath,
                'status' => 'pending',
            ]);

            return back()->with('success', 'File berhasil diupload!');
        } catch (\Throwable $e) {
            \Log::error('Upload error: ' . $e->getMessage());

            return back()->with('error', 'Terjadi kesalahan saat mengupload file. Silakan coba lagi.');
        }
    }
    public function destroy($id)
{
    if (auth()->user()?->isPgo()) {
        return back()->with('error', 'Akses ditolak untuk akun PGO.');
    }

    $upload = Upload::with('notification')->findOrFail($id);

    if (!$this->findAccessibleNotification($upload->notification_id)) {
        abort(403, 'Akses ditolak.');
    }

    if (!auth()->user()?->isAdmin()) {
        $stepApproved = StepApproval::where('notification_id', $upload->notification_id)
            ->where('step', $upload->step)
            ->where('status', 'disetujui')
            ->exists();

        if ($stepApproved) {
            return back()->with('error', 'Dokumen pada langkah yang sudah disetujui tidak dapat dihapus.');
        }
    }

    if ($upload->file_path && Storage::disk('public')->exists($upload->file_path)) {
        Storage::disk('public')->delete($upload->file_path);
    }

    $upload->delete();

    return back()->with('success', 'File berhasil dihapus!');
}


    public function updateStatus(Request $request, $id)
    {
        if (!auth()->user()?->isAdmin()) {
            abort(403, 'Akses ditolak.');
        }

        $request->validate([
            'status' => 'required|in:pending,done,revisi',
        ]);

        $upload = Upload::with('notification')->findOrFail($id);

        $upload->update([
            'status' => $request->status,
        ]);

        return back()->with('success', 'Status berhasil diperbarui!');
    }
}
