<?php

namespace Tests\Feature;

use App\Models\Notification;
use App\Models\StepApproval;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class NotificationEditTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function createSubmission(string $usertype = 'pgo', array $overrides = []): array
    {
        $user = User::factory()->create(['usertype' => $usertype]);
        $notification = Notification::create(array_merge([
            'user_id' => $user->id,
            'type' => 'notif',
            'number' => 'NOTIF-001',
            'description' => 'Pekerjaan awal',
            'status' => 'menunggu',
        ], $overrides));

        return [$user, $notification];
    }

    public function test_pgo_owner_can_edit_step_one_even_when_at_step_three(): void
    {
        [$pgo, $notification] = $this->createSubmission('pgo');

        StepApproval::create(['notification_id' => $notification->id, 'step' => 'op_spk', 'status' => 'disetujui']);
        StepApproval::create(['notification_id' => $notification->id, 'step' => 'jsa', 'status' => 'disetujui']);

        $response = $this->actingAs($pgo)->patch(route('notification.update', $notification), [
            'type' => 'po',
            'number' => 'PO-998877',
            'description' => 'Deskripsi pekerjaan diperbarui',
        ]);

        $response->assertRedirect(route('dashboard', ['notification_id' => $notification->id]));
        $response->assertSessionHas('success');

        $notification->refresh();
        $this->assertSame('po', $notification->type);
        $this->assertSame('PO-998877', $notification->number);
        $this->assertSame('Deskripsi pekerjaan diperbarui', $notification->description);

        $this->assertSame(
            'disetujui',
            StepApproval::where('notification_id', $notification->id)->where('step', 'op_spk')->value('status')
        );
        $this->assertSame(
            'disetujui',
            StepApproval::where('notification_id', $notification->id)->where('step', 'jsa')->value('status')
        );
    }

    public function test_pgo_owner_replacing_spk_file_deletes_old_file_and_keeps_spk_number(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('notifications/old-spk.pdf', '%PDF-1.4 lama');

        [$pgo, $notification] = $this->createSubmission('pgo', [
            'type' => 'spk',
            'number' => 'SPK-20261201080000',
            'file' => 'notifications/old-spk.pdf',
        ]);

        $newFile = UploadedFile::fake()->create('new-spk.pdf', 100, 'application/pdf');

        $response = $this->actingAs($pgo)->patch(route('notification.update', $notification), [
            'type' => 'spk',
            'description' => 'SPK revisi lampiran',
            'file' => $newFile,
        ]);

        $response->assertRedirect(route('dashboard', ['notification_id' => $notification->id]));
        $response->assertSessionHasNoErrors();

        $notification->refresh();
        $this->assertSame('SPK-20261201080000', $notification->number);
        $this->assertSame('SPK revisi lampiran', $notification->description);
        $this->assertNotSame('notifications/old-spk.pdf', $notification->file);
        Storage::disk('public')->assertMissing('notifications/old-spk.pdf');
        Storage::disk('public')->assertExists($notification->file);
    }

    public function test_vendor_cannot_edit_step_one_even_for_own_submission(): void
    {
        [$vendor, $notification] = $this->createSubmission('user');

        $this->actingAs($vendor)
            ->patch(route('notification.update', $notification), [
                'type' => 'po',
                'number' => 'PO-VENDOR-EDIT',
            ])
            ->assertForbidden();

        $this->assertSame('NOTIF-001', $notification->fresh()->number);

        $this->actingAs($vendor)
            ->get(route('dashboard', ['notification_id' => $notification->id]))
            ->assertOk()
            ->assertDontSee('Edit OP/SPK');
    }

    public function test_other_user_cannot_edit_notification(): void
    {
        [, $notification] = $this->createSubmission('pgo');
        $otherUser = User::factory()->create(['usertype' => 'pgo']);

        $this->actingAs($otherUser)
            ->patch(route('notification.update', $notification), [
                'type' => 'po',
                'number' => 'PO-HACK',
            ])
            ->assertForbidden();

        $this->assertSame('NOTIF-001', $notification->fresh()->number);
    }

    public function test_po_or_notif_requires_number_when_updating(): void
    {
        [$pgo, $notification] = $this->createSubmission('pgo');

        $this->actingAs($pgo)
            ->from(route('dashboard'))
            ->patch(route('notification.update', $notification), [
                'type' => 'po',
                'number' => '   ',
            ])
            ->assertRedirect(route('dashboard'))
            ->assertSessionHasErrors('number');

        $this->assertSame('NOTIF-001', $notification->fresh()->number);
    }

    public function test_pgo_dashboard_shows_edit_op_spk_button(): void
    {
        [$pgo, $notification] = $this->createSubmission('pgo');

        $this->actingAs($pgo)
            ->get(route('dashboard', ['notification_id' => $notification->id]))
            ->assertOk()
            ->assertSee('Edit OP/SPK')
            ->assertSee(route('notification.update', $notification));
    }
}
