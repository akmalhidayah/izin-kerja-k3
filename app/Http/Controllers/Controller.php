<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

abstract class Controller
{
    protected function findAccessibleNotification($notificationId): ?Notification
    {
        $user = auth()->user();

        if (!$user) {
            return null;
        }

        $query = Notification::where('id', $notificationId);

        if (in_array($user->usertype, ['user', 'pgo'], true)) {
            $query->where('user_id', $user->id);
        }

        return $query->first();
    }

    protected function allowTokenPermitStore(Request $request, int $notificationId): void
    {
        $request->attributes->set('token_permit_store_notification_id', $notificationId);
    }

    protected function hasValidTokenPermitStore(Request $request, int $notificationId): bool
    {
        return $request->attributes->get('token_permit_store_notification_id') === $notificationId;
    }

    protected function radioYesValue(Request $request, string $field): ?bool
    {
        if (!$request->has($field)) {
            return null;
        }

        return $request->input($field) === 'ya';
    }

    protected function filterEmptyPermitValues(array $values): array
    {
        return array_filter($values, fn ($value) => $value !== null && $value !== '');
    }

    protected function tokenPdfAccessAllowed(): bool
    {
        return request()->attributes->get('token_pdf_access') === true;
    }

    protected function abortUnlessCanAccessNotification($notificationId): ?Notification
    {
        if ($this->tokenPdfAccessAllowed()) {
            return Notification::find($notificationId);
        }

        $notification = $this->findAccessibleNotification($notificationId);

        if (!$notification) {
            abort(403, 'Akses ditolak.');
        }

        return $notification;
    }

    protected function isValidPngBinary(string $binary): bool
    {
        if ($binary === '' || strlen($binary) > 1024 * 1024) {
            return false;
        }

        $imageInfo = @getimagesizefromstring($binary);

        if (!$imageInfo || ($imageInfo[2] ?? null) !== IMAGETYPE_PNG) {
            return false;
        }

        if (function_exists('imagecreatefromstring')) {
            $image = @imagecreatefromstring($binary);

            if ($image === false) {
                return false;
            }

            imagedestroy($image);
        }

        return true;
    }

    protected function saveBase64PngSignature($base64, string $role, string $folder): ?string
    {
        if (!$base64 || !is_string($base64)) {
            return null;
        }

        $normalizedFolder = trim($folder, '/');
        $folderPrefix = $normalizedFolder !== '' ? $normalizedFolder . '/' : '';
        $expectedStoragePrefix = 'storage/' . $folderPrefix;

        if (str_starts_with($base64, 'storage/')) {
            if (
                str_contains($base64, '..')
                || str_contains($base64, "\0")
                || str_contains($base64, '\\')
                || !str_starts_with($base64, $expectedStoragePrefix)
            ) {
                return null;
            }

            $relativePath = substr($base64, strlen('storage/'));
            $disk = Storage::disk('public');

            if (!$disk->exists($relativePath)) {
                return null;
            }

            try {
                $existingBinary = $disk->get($relativePath);
            } catch (\Throwable $e) {
                return null;
            }

            if (!is_string($existingBinary) || !$this->isValidPngBinary($existingBinary)) {
                return null;
            }

            return $base64;
        }

        if (!str_starts_with($base64, 'data:image/png;base64,')) {
            return null;
        }

        $image = substr($base64, strlen('data:image/png;base64,'));
        $image = str_replace(' ', '+', $image);
        $binary = base64_decode($image, true);

        if ($binary === false || !$this->isValidPngBinary($binary)) {
            return null;
        }

        $filename = $role . '_' . Str::random(10) . '.png';
        $relativePath = $folderPrefix . $filename;

        Storage::disk('public')->put($relativePath, $binary);

        return 'storage/' . $relativePath;
    }

    protected function tokenStoreResponse($response, string $message, ?string $pdfUrl = null)
    {
        if (!session()->has('errors') && !session()->has('error')) {
            session()->flash('alert', $message);

            if ($pdfUrl) {
                session()->flash('token_saved', $message);
                session()->flash('token_pdf_url', $pdfUrl);
            }
        }

        return $response;
    }

    protected function permitTokenExpiryDays(): int
    {
        return max(1, (int) config('permit_tokens.expires_in_days', 3));
    }

    protected function nextPermitTokenExpiry(): Carbon
    {
        return now()->addDays($this->permitTokenExpiryDays());
    }

    protected function ensurePermitToken(Model $record): void
    {
        $values = [];

        if (!$record->token) {
            $values['token'] = (string) Str::uuid();
        }

        if (!$record->token_expires_at) {
            $values['token_expires_at'] = $this->nextPermitTokenExpiry();
        }

        if ($values !== []) {
            $record->forceFill($values)->save();
        }
    }

    protected function regeneratePermitToken(Model $record): void
    {
        $record->forceFill([
            'token' => (string) Str::uuid(),
            'token_expires_at' => $this->nextPermitTokenExpiry(),
        ])->save();
    }

    protected function permitTokenExpired(Model $record): bool
    {
        if (!$record->token || !$record->token_expires_at) {
            return true;
        }

        return Carbon::parse($record->token_expires_at)->isPast();
    }

    protected function abortIfPermitTokenExpired(Model $record): void
    {
        if ($this->permitTokenExpired($record)) {
            abort(403, 'Link token sudah expired. Silakan regenerate token dari halaman pengajuan.');
        }
    }
}
