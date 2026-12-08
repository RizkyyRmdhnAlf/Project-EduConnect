<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_profile_routes(): void
    {
        $this->get(route('profile.show'))->assertRedirect(route('login'));
        $this->get(route('profile.edit'))->assertRedirect(route('login'));
        $this->patch(route('profile.update'), [
            'display_name' => 'Tamu',
            'email' => 'tamu@educonnect.id',
        ])->assertRedirect(route('login'));
    }

    public function test_pelajar_pengelola_and_admin_can_view_profile_summary_and_update_their_profiles(): void
    {
        Storage::fake('public');

        $roles = [
            ['factory' => 'pelajar', 'dashboard' => 'dashboard.pelajar', 'section' => 'Informasi Siswa', 'edit_title' => 'Profil Siswa'],
            ['factory' => 'pengelola', 'dashboard' => 'dashboard.pengelola', 'section' => 'Informasi Pengelola', 'edit_title' => 'Profil Pengelola'],
            ['factory' => 'admin', 'dashboard' => 'dashboard.admin', 'section' => 'Informasi Administrator', 'edit_title' => 'Profil Administrator'],
        ];

        foreach ($roles as $index => $roleCase) {
            $user = User::factory()->{$roleCase['factory']}()->create([
                'display_name' => 'Nama Awal '.$index,
                'email' => "awal{$index}@educonnect.id",
            ]);

            $this->actingAs($user)
                ->get(route($roleCase['dashboard']))
                ->assertOk()
                ->assertSee(route('profile.show'));

            $this->actingAs($user)
                ->get(route('profile.show'))
                ->assertOk()
                ->assertSee($roleCase['section'])
                ->assertSee('Tentang saya')
                ->assertSee('Edit Profil')
                ->assertSee(route('profile.edit'));

            $this->actingAs($user)
                ->get(route('profile.edit'))
                ->assertOk()
                ->assertSee($roleCase['edit_title'])
                ->assertSee('Perbarui Informasi Profil');

            $photo = UploadedFile::fake()->image("avatar-{$index}.jpg", 200, 200);

            $this->actingAs($user)
                ->patch(route('profile.update'), [
                    'display_name' => 'Nama Baru '.$index,
                    'email' => "baru{$index}@educonnect.id",
                    'location' => 'Kota Jambi',
                    'institution' => 'Institusi '.$index,
                    'bio' => 'Bio diperbarui '.$index,
                    'profile_photo' => $photo,
                ])
                ->assertRedirect(route('profile.show'))
                ->assertSessionHas('success', 'Profil berhasil diperbarui.');

            $user->refresh();

            $this->assertSame('Nama Baru '.$index, $user->display_name);
            $this->assertSame("baru{$index}@educonnect.id", $user->email);
            $this->assertSame('Kota Jambi', $user->location);
            $this->assertSame('Institusi '.$index, $user->institution);
            $this->assertSame('Bio diperbarui '.$index, $user->bio);
            $this->assertNotNull($user->profile_photo_path);
            Storage::disk('public')->assertExists($user->profile_photo_path);
        }
    }

    public function test_admin_profile_uses_admin_navigation_and_marks_profile_as_active(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('profile.show'))
            ->assertOk()
            ->assertSee('Navigasi Admin')
            ->assertSee('id="admin-profile-trigger"', false)
            ->assertSee('id="admin-profile-menu"', false)
            ->assertSee('href="'.route('dashboard.admin').'"', false)
            ->assertSee('href="'.route('admin.locations.index').'"', false)
            ->assertSee('href="'.route('profile.show').'"', false)
            ->assertSee('aria-current="page"', false)
            ->assertSee('Kembali ke Dashboard Admin');
    }

    public function test_relawan_visiting_shared_profile_routes_is_redirected_to_volunteer_profile(): void
    {
        $relawan = User::factory()->relawan()->create();

        $this->actingAs($relawan)
            ->get(route('profile.show'))
            ->assertRedirect(route('relawan.profile.show'));

        $this->actingAs($relawan)
            ->get(route('profile.edit'))
            ->assertRedirect(route('relawan.profile.edit'));
    }

    public function test_profile_update_rejects_duplicate_email_from_another_account(): void
    {
        User::factory()->pelajar()->create([
            'email' => 'terpakai@educonnect.id',
        ]);

        $student = User::factory()->pelajar()->create([
            'email' => 'siswa@educonnect.id',
        ]);

        $this->actingAs($student)
            ->from(route('profile.edit'))
            ->patch(route('profile.update'), [
                'display_name' => 'Siswa Uji',
                'email' => 'terpakai@educonnect.id',
            ])
            ->assertRedirect(route('profile.edit'))
            ->assertSessionHasErrors([
                'email' => 'Email sudah digunakan oleh akun lain.',
            ]);
    }
}
