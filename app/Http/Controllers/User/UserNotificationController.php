<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\AdminNotification;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UserNotificationController extends Controller
{
    public function store(Request $request)
    {
        // Validasi awal
        $validated = $request->validate([
            'type' => 'required|in:po,spk,notif',
            'number' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
        ]);

        // Validasi tambahan
        if (in_array($validated['type'], ['po', 'notif']) && empty($validated['number'])) {
            return back()->withErrors([
                'number' => 'Nomor wajib diisi untuk jenis ' . strtoupper($validated['type'])
            ])->withInput();
        }

        // Nomor otomatis untuk SPK
        if ($validated['type'] === 'spk') {
            $validated['number'] = 'SPK-' . now()->format('YmdHis');
        }

        // Upload file jika ada
        if ($request->hasFile('file')) {
            $validated['file'] = $request->file('file')->store('notifications', 'public');
        }

        // ⛔ HAPUS LOGIC UPDATE —> Langsung buat baru saja
        $notification = Notification::create([
            'type' => $validated['type'],
            'number' => $validated['number'] ?? null,
            'description' => $validated['description'] ?? null,
            'file' => $validated['file'] ?? null,
            'user_id' => auth()->id(),
            'status' => 'menunggu',
        ]);

        $this->notifyAdmins($notification);

        return back()->with('success', 'Notifikasi berhasil disimpan!');
    }

    public function update(Request $request, Notification $notification)
    {
        if (!in_array(auth()->user()?->usertype, [User::USERTYPE_PGO, User::USERTYPE_ADMIN], true)) {
            abort(403, 'Akses ditolak.');
        }

        $accessible = $this->findAccessibleNotification($notification->id);

        if (!$accessible) {
            abort(403, 'Akses ditolak.');
        }

        $validated = $request->validate([
            'type' => 'required|in:po,spk,notif',
            'number' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,jpg,png|max:2048',
        ]);

        if (in_array($validated['type'], ['po', 'notif'], true) && empty(trim((string) ($validated['number'] ?? '')))) {
            return back()->withErrors([
                'number' => 'Nomor wajib diisi untuk jenis ' . strtoupper($validated['type']),
            ])->withInput();
        }

        if ($validated['type'] === 'spk') {
            $number = ($accessible->type === 'spk' && !empty($accessible->number))
                ? $accessible->number
                : 'SPK-' . now()->format('YmdHis');
        } else {
            $number = trim((string) $validated['number']);
        }

        $filePath = $accessible->file;
        if ($request->hasFile('file')) {
            $newFilePath = $request->file('file')->store('notifications', 'public');
            if ($accessible->file) {
                Storage::disk('public')->delete($accessible->file);
            }
            $filePath = $newFilePath;
        }

        $accessible->update([
            'type' => $validated['type'],
            'number' => $number,
            'description' => $validated['description'] ?? null,
            'file' => $filePath,
        ]);

        return redirect()
            ->route('dashboard', ['notification_id' => $accessible->id])
            ->with('success', 'Notifikasi/OP/SPK berhasil diperbarui!');
    }

    private function notifyAdmins(Notification $notification): void
    {
        $submitter = auth()->user();
        $documentType = strtoupper($notification->type ?? '-');
        $documentNumber = $notification->number ?: '-';
        $jobName = $notification->description ?: 'Tanpa nama pekerjaan';

        User::where('usertype', User::USERTYPE_ADMIN)
            ->pluck('id')
            ->each(function ($adminId) use ($notification, $submitter, $documentType, $documentNumber, $jobName) {
                AdminNotification::create([
                    'recipient_id' => $adminId,
                    'notification_id' => $notification->id,
                    'title' => 'Pengajuan SIK baru',
                    'body' => sprintf(
                        '%s membuat pengajuan %s %s: %s',
                        $submitter?->name ?? 'User',
                        $documentType,
                        $documentNumber,
                        $jobName
                    ),
                    'url' => route('admin.permintaansik.show', $notification->id),
                ]);
            });
    }
}
