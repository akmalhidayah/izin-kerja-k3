<?php

namespace Tests\Feature;

use App\Models\DataKontraktor;
use App\Models\Notification;
use App\Models\Role;
use App\Models\StepApproval;
use App\Models\StepApprovalLog;
use App\Models\UmumWorkPermit;
use App\Models\Upload;
use App\Models\User;
use App\Models\WorkPermitKetinggian;
use App\Models\WorkPermitListrikTeganganTinggi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    private const VALID_PNG_BASE64 = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==';

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function vendor(): User
    {
        return User::factory()->create(['usertype' => 'user']);
    }

    private function pgo(): User
    {
        return User::factory()->create(['usertype' => 'pgo']);
    }

    private function admin(string $roleName = 'Admin', string $name = 'Admin Uji'): User
    {
        $role = Role::firstOrCreate(['name' => $roleName]);

        return User::factory()->create([
            'usertype' => 'admin',
            'role_id' => $role->id,
            'name' => $name,
        ]);
    }

    private function notification(User $owner): Notification
    {
        return Notification::create([
            'user_id' => $owner->id,
            'type' => 'notif',
            'number' => 'N-'.uniqid(),
            'description' => 'Pekerjaan uji keamanan',
            'status' => 'menunggu',
        ]);
    }

    private function validPngDataUrl(): string
    {
        return 'data:image/png;base64,'.self::VALID_PNG_BASE64;
    }

    private function validPngBinary(): string
    {
        return (string) base64_decode(self::VALID_PNG_BASE64, true);
    }

    // ---------------------------------------------------------------
    // 1. Bypass `_token_access` di working permit
    // ---------------------------------------------------------------

    public static function permitBypassTargets(): array
    {
        return [
            'umum' => ['working-permit.umum.store', 'umum_work_permits'],
            'ketinggian' => ['working-permit.ketinggian.store', 'work_permit_ketinggian'],
            'listrik-tegangan-tinggi' => ['working-permit.listrik-tegangan-tinggi.store', 'work_permit_listrik_tegangan_tinggi'],
            'air' => ['working-permit.air.store', 'work_permit_air'],
        ];
    }

    #[DataProvider('permitBypassTargets')]
    public function test_token_access_flag_from_client_cannot_write_other_users_permit(string $routeName, string $table): void
    {
        Storage::fake('public');
        $attacker = $this->vendor();
        $victimNotification = $this->notification($this->vendor());

        if ($table === 'work_permit_listrik_tegangan_tinggi') {
            UmumWorkPermit::create(['notification_id' => $victimNotification->id]);
        }

        $response = $this->actingAs($attacker)->post(route($routeName), [
            'notification_id' => $victimNotification->id,
            '_token_access' => '1',
            'permit_requestor_name' => 'Penyerang',
            'work_location' => 'Lokasi Penyerang',
        ]);

        if ($table === 'work_permit_listrik_tegangan_tinggi') {
            $response->assertForbidden();
        } else {
            $response->assertRedirect();
            $response->assertSessionHas('error');
        }

        $this->assertDatabaseMissing($table, ['notification_id' => $victimNotification->id]);
    }

    public function test_token_access_flag_cannot_overwrite_existing_ketinggian_permit(): void
    {
        Storage::fake('public');
        $attacker = $this->vendor();
        $victimNotification = $this->notification($this->vendor());

        $permit = WorkPermitKetinggian::forceCreate([
            'notification_id' => $victimNotification->id,
            'permit_requestor_name' => 'Pemilik Asli',
            'signature_permit_requestor' => 'storage/signatures/working-permit/ketinggian/asli.png',
        ]);

        $this->actingAs($attacker)->post(route('working-permit.ketinggian.store'), [
            'notification_id' => $victimNotification->id,
            '_token_access' => '1',
            'permit_requestor_name' => 'Diubah Penyerang',
            'clear_all_signatures' => '1',
        ])->assertRedirect()->assertSessionHas('error');

        $permit->refresh();
        $this->assertSame('Pemilik Asli', $permit->permit_requestor_name);
        $this->assertSame('storage/signatures/working-permit/ketinggian/asli.png', $permit->signature_permit_requestor);
    }

    public function test_valid_token_store_succeeds_and_sets_flash_and_pdf_url(): void
    {
        Storage::fake('public');
        $notification = $this->notification($this->vendor());
        $otherNotification = $this->notification($this->vendor());

        $permit = WorkPermitKetinggian::forceCreate([
            'notification_id' => $notification->id,
            'permit_requestor_name' => 'Awal',
            'token' => (string) Str::uuid(),
            'token_expires_at' => now()->addDay(),
        ]);

        $response = $this->post(route('working-permit.ketinggian.token.store', $permit->token), [
            'notification_id' => $otherNotification->id,
            'permit_requestor_name' => 'Diisi Via Token',
        ]);

        $response->assertRedirect();
        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('token_saved');
        $response->assertSessionHas(
            'token_pdf_url',
            route('token-pdf.show', ['type' => 'ketinggian', 'token' => $permit->token])
        );

        $this->assertSame('Diisi Via Token', $permit->fresh()->permit_requestor_name);
        $this->assertDatabaseMissing('work_permit_ketinggian', ['notification_id' => $otherNotification->id]);
    }

    public function test_expired_token_store_returns_forbidden(): void
    {
        $notification = $this->notification($this->vendor());
        UmumWorkPermit::create(['notification_id' => $notification->id]);

        $permit = WorkPermitListrikTeganganTinggi::create([
            'notification_id' => $notification->id,
            'work_location' => 'Substation Awal',
            'token' => (string) Str::uuid(),
            'token_expires_at' => now()->subMinute(),
        ]);

        $this->post(route('working-permit.listrik-tegangan-tinggi.token.store', $permit->token), [
            'work_location' => 'Substation Baru',
        ])->assertForbidden();

        $this->assertSame('Substation Awal', $permit->fresh()->work_location);
    }

    // ---------------------------------------------------------------
    // 2. Otorisasi `viewSik`
    // ---------------------------------------------------------------

    private function createSikSubmission(User $owner, string $sikStatus): Notification
    {
        $notification = $this->notification($owner);

        DataKontraktor::forceCreate([
            'notification_id' => $notification->id,
            'nama_perusahaan' => 'PT Kontraktor Uji',
            'jenis_pekerjaan' => 'Perawatan Kiln',
            'tanggal_mulai' => now()->toDateString(),
            'tanggal_selesai' => now()->addDays(5)->toDateString(),
        ]);

        StepApproval::create([
            'notification_id' => $notification->id,
            'step' => 'sik',
            'status' => $sikStatus,
        ]);

        return $notification;
    }

    public function test_view_sik_enforces_ownership_role_and_approval_status(): void
    {
        $vendorA = $this->vendor();
        $vendorB = $this->vendor();
        $pgo = $this->pgo();
        $admin = $this->admin();

        $approvedB = $this->createSikSubmission($vendorB, 'disetujui');
        $pendingA = $this->createSikSubmission($vendorA, 'menunggu');
        $approvedA = $this->createSikSubmission($vendorA, 'disetujui');
        $pgoApproved = $this->createSikSubmission($pgo, 'disetujui');

        // Vendor A ditolak mengakses SIK milik Vendor B
        $this->actingAs($vendorA)->get(route('izin-kerja.sik.pdf', $approvedB->id))->assertForbidden();

        // Vendor A ditolak saat SIK miliknya sendiri belum disetujui
        $this->actingAs($vendorA)->get(route('izin-kerja.sik.pdf', $pendingA->id))->assertForbidden();

        // Vendor A berhasil saat SIK miliknya sudah disetujui dan respons diawali %PDF-
        $vendorResponse = $this->actingAs($vendorA)->get(route('izin-kerja.sik.pdf', $approvedA->id));
        $vendorResponse->assertOk();
        $this->assertStringStartsWith('%PDF-', $vendorResponse->getContent());

        // PGO ditolak (baik milik sendiri maupun milik vendor)
        $this->actingAs($pgo)->get(route('izin-kerja.sik.pdf', $pgoApproved->id))->assertForbidden();
        $this->actingAs($pgo)->get(route('izin-kerja.sik.pdf', $approvedA->id))->assertForbidden();

        // Admin tetap berhasil melihat PDF SIK
        $adminResponse = $this->actingAs($admin)->get(route('admin.permintaansik.viewSik', $approvedA->id));
        $adminResponse->assertOk();
        $this->assertStringStartsWith('%PDF-', $adminResponse->getContent());
    }

    // ---------------------------------------------------------------
    // 3. Otorisasi `deleteFile` admin
    // ---------------------------------------------------------------

    public function test_delete_file_only_allows_assigned_admin_and_logs_reset(): void
    {
        Storage::fake('public');

        $assignedAdmin = $this->admin('Admin', 'Admin Penanggung Jawab');
        $otherAdmin = $this->admin('Admin', 'Admin Lain');
        $notification = $this->notification($this->vendor());
        $notification->update(['assigned_admin_id' => $assignedAdmin->id]);

        Storage::disk('public')->put('uploads/bpjs-test.pdf', '%PDF-1.4 dummy');
        $upload = Upload::create([
            'notification_id' => $notification->id,
            'step' => 'bpjs',
            'file_path' => 'uploads/bpjs-test.pdf',
            'status' => 'pending',
        ]);
        StepApproval::create([
            'notification_id' => $notification->id,
            'step' => 'bpjs',
            'status' => 'disetujui',
        ]);

        // Admin lain ditolak; file, approval, dan log tidak berubah
        $this->actingAs($otherAdmin)
            ->delete(route('admin.permintaansik.deleteFile', [$notification->id, 'bpjs']))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseHas('uploads', ['id' => $upload->id]);
        Storage::disk('public')->assertExists('uploads/bpjs-test.pdf');
        $this->assertSame(
            'disetujui',
            StepApproval::where('notification_id', $notification->id)->where('step', 'bpjs')->value('status')
        );
        $this->assertSame(0, StepApprovalLog::where('notification_id', $notification->id)->count());

        // Assigned admin berhasil menghapus file, mereset approval, dan menulis log reset
        $this->actingAs($assignedAdmin)
            ->delete(route('admin.permintaansik.deleteFile', [$notification->id, 'bpjs']))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('uploads', ['id' => $upload->id]);
        Storage::disk('public')->assertMissing('uploads/bpjs-test.pdf');
        $this->assertSame(
            'menunggu',
            StepApproval::where('notification_id', $notification->id)->where('step', 'bpjs')->value('status')
        );

        $log = StepApprovalLog::where('notification_id', $notification->id)->latest('id')->first();
        $this->assertNotNull($log);
        $this->assertSame(StepApprovalLog::ACTION_RESET, $log->action);
        $this->assertSame('bpjs', $log->step);
        $this->assertSame('disetujui', $log->from_status);
        $this->assertSame('menunggu', $log->to_status);
        $this->assertSame($assignedAdmin->id, $log->actor_id);
    }

    // ---------------------------------------------------------------
    // 4. `UploadController` & `upload.updateStatus`
    // ---------------------------------------------------------------

    public function test_upload_update_status_is_restricted_to_admin(): void
    {
        $vendor = $this->vendor();
        $admin = $this->admin();
        $notification = $this->notification($vendor);

        $upload = Upload::create([
            'notification_id' => $notification->id,
            'step' => 'bpjs',
            'file_path' => 'uploads/bpjs.pdf',
            'status' => 'pending',
        ]);

        // Vendor ditolak 403
        $this->actingAs($vendor)
            ->patch(route('upload.updateStatus', $upload->id), ['status' => 'done'])
            ->assertForbidden();
        $this->assertSame('pending', $upload->fresh()->status);

        // Admin diizinkan
        $this->actingAs($admin)
            ->patch(route('upload.updateStatus', $upload->id), ['status' => 'done'])
            ->assertRedirect()
            ->assertSessionHas('success');
        $this->assertSame('done', $upload->fresh()->status);
    }

    public function test_upload_store_rejects_invalid_step_name_and_accepts_valid_step(): void
    {
        Storage::fake('public');
        $vendor = $this->vendor();
        $notification = $this->notification($vendor);

        $this->actingAs($vendor)
            ->from(route('dashboard'))
            ->post(route('upload.store'), [
                'notification_id' => $notification->id,
                'step_name' => 'sik',
                'file' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            ])
            ->assertRedirect(route('dashboard'))
            ->assertSessionHasErrors('step_name');

        $this->assertSame(0, Upload::where('notification_id', $notification->id)->count());

        $this->actingAs($vendor)
            ->post(route('upload.store'), [
                'notification_id' => $notification->id,
                'step_name' => 'bpjs',
                'file' => UploadedFile::fake()->create('bpjs.pdf', 100, 'application/pdf'),
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('uploads', [
            'notification_id' => $notification->id,
            'step' => 'bpjs',
        ]);
    }

    // ---------------------------------------------------------------
    // 5. Validasi tanda tangan Base64 PNG & path `storage/`
    // ---------------------------------------------------------------

    public function test_permit_signature_validation_rejects_non_png_and_invalid_storage_paths(): void
    {
        Storage::fake('public');
        $vendor = $this->vendor();
        $notification = $this->notification($vendor);

        // Siapkan PNG valid di folder lain (umum) untuk memastikan path cross-folder tetap ditolak
        Storage::disk('public')->put('signatures/working-permit/umum/other.png', $this->validPngBinary());

        // 1) Payload non-PNG ditolak
        $this->actingAs($vendor)->post(route('working-permit.ketinggian.store'), [
            'notification_id' => $notification->id,
            'signature_permit_requestor' => 'data:image/png;base64,'.base64_encode('bukan-gambar-png'),
        ])->assertRedirect();

        $permit = WorkPermitKetinggian::where('notification_id', $notification->id)->firstOrFail();
        $this->assertNull($permit->signature_permit_requestor);
        $this->assertSame([], Storage::disk('public')->allFiles('signatures/working-permit/ketinggian'));

        // 2) Path traversal ditolak
        $this->actingAs($vendor)->post(route('working-permit.ketinggian.store'), [
            'notification_id' => $notification->id,
            'signature_permit_requestor' => 'storage/../../.env',
        ])->assertRedirect();
        $this->assertNull($permit->fresh()->signature_permit_requestor);

        // 3) Path `storage/` di luar folder permit ketinggian ditolak
        $this->actingAs($vendor)->post(route('working-permit.ketinggian.store'), [
            'notification_id' => $notification->id,
            'signature_permit_requestor' => 'storage/signatures/working-permit/umum/other.png',
        ])->assertRedirect();
        $this->assertNull($permit->fresh()->signature_permit_requestor);

        // 4) PNG valid tersimpan di folder ketinggian
        $this->actingAs($vendor)->post(route('working-permit.ketinggian.store'), [
            'notification_id' => $notification->id,
            'signature_permit_requestor' => $this->validPngDataUrl(),
        ])->assertRedirect();

        $savedPath = $permit->fresh()->signature_permit_requestor;
        $this->assertNotNull($savedPath);
        $this->assertStringStartsWith('storage/signatures/working-permit/ketinggian/requestor_', $savedPath);
        Storage::disk('public')->assertExists(substr($savedPath, strlen('storage/')));

        // 5) Submit ulang dengan tanda tangan lama yang valid tetap dipertahankan
        $this->actingAs($vendor)->post(route('working-permit.ketinggian.store'), [
            'notification_id' => $notification->id,
            'signature_permit_requestor' => $savedPath,
            'permit_requestor_name' => 'Updated Name',
        ])->assertRedirect();

        $this->assertSame($savedPath, $permit->fresh()->signature_permit_requestor);
        $this->assertSame('Updated Name', $permit->fresh()->permit_requestor_name);
    }

    public function test_approve_sik_signature_rejects_non_png_and_stores_valid_png_via_storage(): void
    {
        Storage::fake('public');
        $superAdmin = $this->admin('Super Admin', 'Super Admin Uji');
        $notification = $this->createSikSubmission($this->vendor(), 'disetujui');

        // Payload non-PNG ditolak dan tidak ada file tertulis
        $this->actingAs($superAdmin)
            ->post(route('admin.approvesik.signature', $notification->id), [
                'signature' => 'data:image/png;base64,'.base64_encode('<?php echo "evil"; ?>'),
            ])
            ->assertRedirect()
            ->assertSessionHas('error');

        $sikStep = StepApproval::where('notification_id', $notification->id)->where('step', 'sik')->firstOrFail();
        $this->assertNull($sikStep->signature_senior_manager);
        $this->assertSame([], Storage::disk('public')->allFiles('signatures/sik'));

        // Payload PNG valid berhasil disimpan di Storage::disk('public')
        $this->actingAs($superAdmin)
            ->post(route('admin.approvesik.signature', $notification->id), [
                'signature' => $this->validPngDataUrl(),
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $sikStep->refresh();
        $this->assertNotNull($sikStep->signature_senior_manager);
        $this->assertStringStartsWith('storage/signatures/sik/senior_manager_', $sikStep->signature_senior_manager);

        $relativePath = substr($sikStep->signature_senior_manager, strlen('storage/'));
        Storage::disk('public')->assertExists($relativePath);
    }
}
