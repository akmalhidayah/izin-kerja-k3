<?php

namespace Tests\Feature;

use App\Models\Notification;
use App\Models\StepApproval;
use App\Models\UmumWorkPermit;
use App\Models\Upload;
use App\Models\User;
use App\Models\WorkPermitKetinggian;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;
use Tests\TestCase;

class UserSubmissionDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function createSubmission(string $usertype = 'user'): array
    {
        $user = User::factory()->create(['usertype' => $usertype]);
        $notification = Notification::create([
            'user_id' => $user->id,
            'type' => 'notif',
            'number' => 'N-'.uniqid(),
            'description' => 'Pekerjaan uji dashboard',
            'status' => 'menunggu',
        ]);

        return [$user, $notification];
    }

    private function approveSteps(Notification $notification, array $steps): void
    {
        foreach ($steps as $step) {
            StepApproval::create([
                'notification_id' => $notification->id,
                'step' => $step,
                'status' => 'disetujui',
            ]);
        }
    }

    public function test_working_permit_revision_note_is_shown_for_vendor_and_pgo(): void
    {
        [$vendor, $vendorNotif] = $this->createSubmission('user');
        $this->approveSteps($vendorNotif, ['op_spk', 'data_kontraktor', 'bpjs', 'jsa']);
        StepApproval::create([
            'notification_id' => $vendorNotif->id,
            'step' => 'working_permit',
            'status' => 'revisi',
            'catatan' => 'Lengkapi tanda tangan permit issuer',
        ]);

        $this->actingAs($vendor)
            ->get(route('dashboard', ['notification_id' => $vendorNotif->id]))
            ->assertOk()
            ->assertSee('Catatan: Lengkapi tanda tangan permit issuer');

        [$pgo, $pgoNotif] = $this->createSubmission('pgo');
        $this->approveSteps($pgoNotif, ['op_spk', 'jsa']);
        StepApproval::create([
            'notification_id' => $pgoNotif->id,
            'step' => 'working_permit',
            'status' => 'revisi',
            'catatan' => 'Perbaiki checklist permit ketinggian',
        ]);

        $this->actingAs($pgo)
            ->get(route('dashboard', ['notification_id' => $pgoNotif->id]))
            ->assertOk()
            ->assertSee('Catatan: Perbaiki checklist permit ketinggian');
    }

    public function test_session_error_and_validation_errors_render_on_vendor_and_pgo_dashboards(): void
    {
        $errorBag = (new ViewErrorBag())->put('default', new MessageBag([
            'number' => 'Nomor wajib diisi untuk jenis PO',
        ]));

        [$vendor, $vendorNotif] = $this->createSubmission('user');
        $this->actingAs($vendor)
            ->withSession([
                'error' => 'Notifikasi tidak valid atau ditolak.',
                'errors' => $errorBag,
            ])
            ->get(route('dashboard', ['notification_id' => $vendorNotif->id]))
            ->assertOk()
            ->assertSee('Notifikasi tidak valid atau ditolak.')
            ->assertSee('Nomor wajib diisi untuk jenis PO');

        [$pgo, $pgoNotif] = $this->createSubmission('pgo');
        $this->actingAs($pgo)
            ->withSession([
                'errors' => $errorBag,
            ])
            ->get(route('dashboard', ['notification_id' => $pgoNotif->id]))
            ->assertOk()
            ->assertSee('Nomor wajib diisi untuk jenis PO');
    }

    public function test_vendor_step_gating_stays_locked_chained_when_earlier_step_is_revisi(): void
    {
        [$vendor, $notification] = $this->createSubmission('user');
        $this->approveSteps($notification, ['op_spk', 'data_kontraktor', 'bpjs']);

        StepApproval::create([
            'notification_id' => $notification->id,
            'step' => 'jsa',
            'status' => 'revisi',
            'catatan' => 'Perbaiki langkah kerja JSA',
        ]);

        // Step setelah JSA pernah disetujui sebelumnya
        $this->approveSteps($notification, ['working_permit', 'fakta_integritas']);

        $response = $this->actingAs($vendor)
            ->get(route('dashboard', ['notification_id' => $notification->id]));

        $response->assertOk();
        $response->assertSee('Langkah perizinan harus dilakukan secara bertahap.');
        $response->assertDontSee('Upload Sertifikasi AK3');

        $stepsByCode = collect($response->viewData('steps'))->keyBy('code');
        $this->assertFalse($stepsByCode['sertifikasi_ak3']['enabled']);
    }

    public function test_approved_upload_cannot_be_deleted_by_vendor_while_pending_or_revisi_can(): void
    {
        Storage::fake('public');

        [$vendor, $notification] = $this->createSubmission('user');
        $this->approveSteps($notification, ['op_spk', 'data_kontraktor', 'bpjs']);

        Storage::disk('public')->put('uploads/bpjs-approved.pdf', '%PDF-1.4 approved');
        $approvedUpload = Upload::create([
            'notification_id' => $notification->id,
            'step' => 'bpjs',
            'file_path' => 'uploads/bpjs-approved.pdf',
            'status' => 'pending',
        ]);

        // Tombol Hapus tidak tampil pada step yang sudah disetujui
        $this->actingAs($vendor)
            ->get(route('dashboard', ['notification_id' => $notification->id]))
            ->assertOk()
            ->assertSee('Lihat BPJS')
            ->assertDontSee(route('upload.delete', $approvedUpload->id));

        // Request DELETE langsung ditolak server-side
        $this->actingAs($vendor)
            ->delete(route('upload.delete', $approvedUpload->id))
            ->assertRedirect()
            ->assertSessionHas('error', 'Dokumen pada langkah yang sudah disetujui tidak dapat dihapus.');

        $this->assertDatabaseHas('uploads', ['id' => $approvedUpload->id]);
        Storage::disk('public')->assertExists('uploads/bpjs-approved.pdf');

        // Jika status step berubah menjadi revisi, vendor dapat melihat tombol & menghapus file
        StepApproval::where('notification_id', $notification->id)
            ->where('step', 'bpjs')
            ->update(['status' => 'revisi']);

        $this->actingAs($vendor)
            ->get(route('dashboard', ['notification_id' => $notification->id]))
            ->assertOk()
            ->assertSee(route('upload.delete', $approvedUpload->id));

        $this->actingAs($vendor)
            ->delete(route('upload.delete', $approvedUpload->id))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('uploads', ['id' => $approvedUpload->id]);
        Storage::disk('public')->assertMissing('uploads/bpjs-approved.pdf');
    }

    public function test_working_permit_pdf_preview_links_open_in_new_tab_for_vendor_and_pgo(): void
    {
        [$vendor, $vendorNotif] = $this->createSubmission('user');
        $this->approveSteps($vendorNotif, ['op_spk', 'data_kontraktor', 'bpjs', 'jsa']);
        UmumWorkPermit::create(['notification_id' => $vendorNotif->id]);
        WorkPermitKetinggian::create(['notification_id' => $vendorNotif->id]);

        $this->actingAs($vendor)
            ->get(route('dashboard', ['notification_id' => $vendorNotif->id]))
            ->assertOk()
            ->assertSee(
                'href="'.route('working-permit.umum.preview', ['id' => $vendorNotif->id]).'" target="_blank" rel="noopener"',
                false
            )
            ->assertSee(
                'href="'.route('working-permit.ketinggian.preview', ['id' => $vendorNotif->id]).'" target="_blank" rel="noopener"',
                false
            );

        [$pgo, $pgoNotif] = $this->createSubmission('pgo');
        $this->approveSteps($pgoNotif, ['op_spk', 'jsa']);
        UmumWorkPermit::create(['notification_id' => $pgoNotif->id]);
        WorkPermitKetinggian::create(['notification_id' => $pgoNotif->id]);

        $this->actingAs($pgo)
            ->get(route('dashboard', ['notification_id' => $pgoNotif->id]))
            ->assertOk()
            ->assertSee(
                'href="'.route('working-permit.umum.preview', ['id' => $pgoNotif->id]).'" target="_blank" rel="noopener"',
                false
            )
            ->assertSee(
                'href="'.route('working-permit.ketinggian.preview', ['id' => $pgoNotif->id]).'" target="_blank" rel="noopener"',
                false
            );
    }
}
