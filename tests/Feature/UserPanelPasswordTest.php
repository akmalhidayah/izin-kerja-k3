<?php

namespace Tests\Feature;

use App\Http\Controllers\Admin\UserPanelController;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class UserPanelPasswordTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function superAdmin(): User
    {
        $role = Role::firstOrCreate(['name' => 'Super Admin']);

        return User::factory()->create([
            'usertype' => 'admin',
            'role_id' => $role->id,
        ]);
    }

    public function test_super_admin_creates_user_with_configured_default_password(): void
    {
        $response = $this->actingAs($this->superAdmin())->post(route('admin.userpanel.store'), [
            'name' => 'Karyawan PGO Baru',
            'email' => 'pgo.baru@sig.id',
            'usertype' => 'pgo',
        ]);

        $response->assertRedirect(route('admin.userpanel.index'));

        $created = User::where('email', 'pgo.baru@sig.id')->firstOrFail();
        $this->assertTrue(Hash::check(UserPanelController::DEFAULT_PASSWORD, $created->password));
        $this->assertFalse(Hash::check('password', $created->password));
    }

    public function test_regular_admin_cannot_create_user_in_user_panel(): void
    {
        $adminRole = Role::firstOrCreate(['name' => 'Admin']);
        $admin = User::factory()->create([
            'usertype' => 'admin',
            'role_id' => $adminRole->id,
        ]);

        $this->actingAs($admin)->post(route('admin.userpanel.store'), [
            'name' => 'Tidak Boleh',
            'email' => 'forbidden@sig.id',
            'usertype' => 'pgo',
        ])->assertForbidden();

        $this->assertDatabaseMissing('users', ['email' => 'forbidden@sig.id']);
    }

    public static function invalidPasswords(): array
    {
        return [
            'kurang dari 8 karakter' => ['Ab1#xyz'],
            'tanpa huruf besar' => ['@ohs123st'],
            'tanpa huruf kecil' => ['@OHS123ST'],
            'tanpa angka' => ['@OhsTonasa'],
            'tanpa simbol' => ['Ohs123st'],
        ];
    }

    #[DataProvider('invalidPasswords')]
    public function test_password_complexity_rejects_non_compliant_passwords(string $weakPassword): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from('/profile')
            ->put('/password', [
                'current_password' => 'password',
                'password' => $weakPassword,
                'password_confirmation' => $weakPassword,
            ])
            ->assertSessionHasErrorsIn('updatePassword', 'password');
    }
}
