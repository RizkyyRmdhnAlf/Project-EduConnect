<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\AssistanceOffer;
use App\Models\LearningLocation;
use App\Models\LearningNeed;
use App\Models\User;
use App\Models\Verification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_shows_verification_accounts_and_assistance_reports(): void
    {
        $admin = User::factory()->admin()->create();
        $manager = User::factory()->pengelola()->create();
        $volunteer = User::factory()->relawan()->create();
        $location = $this->createLocation($manager);
        $need = LearningNeed::query()->create([
            'reporter_id' => $manager->id,
            'title' => 'Butuh buku bacaan',
            'category' => 'Buku dan alat belajar',
            'description' => 'Membutuhkan buku bacaan untuk ruang belajar.',
            'area_label' => 'Kota Jambi',
            'need_status' => 'Diajukan',
        ]);
        AssistanceOffer::query()->create([
            'need_id' => $need->id,
            'volunteer_id' => $volunteer->id,
            'offer_description' => 'Saya dapat menyumbangkan buku.',
            'offer_status' => 'Diajukan',
        ]);

        $this->actingAs($admin)
            ->get(route('dashboard.admin'))
            ->assertOk()
            ->assertSee('Dashboard Admin')
            ->assertSee($location->name)
            ->assertSee('Verifikasi')
            ->assertSee('Butuh buku bacaan')
            ->assertSee('Diajukan')
            ->assertSee('Saya dapat menyumbangkan buku.')
            ->assertSee('Manajemen akun')
            ->assertSee($manager->email);
    }

    public function test_admin_can_verify_or_reject_a_location_and_change_need_status(): void
    {
        $admin = User::factory()->admin()->create();
        $manager = User::factory()->pengelola()->create();
        $location = $this->createLocation($manager);
        $need = LearningNeed::query()->create([
            'reporter_id' => $manager->id,
            'title' => 'Butuh relawan',
            'category' => 'Relawan pengajar',
            'description' => 'Membutuhkan relawan untuk kelas akhir pekan.',
            'area_label' => 'Kota Jambi',
            'need_status' => 'Diajukan',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.locations.verify', $location), [
                'status' => 'Ditolak',
                'reason' => 'Mohon lengkapi informasi alamat.',
            ])
            ->assertRedirect(route('dashboard.admin').'#verifikasi');

        $this->assertSame('Ditolak', $location->fresh()->publication_status);
        $this->assertDatabaseHas('verifications', [
            'target_type' => 'learning_location',
            'target_id' => $location->id,
            'admin_id' => $admin->id,
            'decision' => 'Ditolak',
            'reason' => 'Mohon lengkapi informasi alamat.',
        ]);

        $this->post(route('admin.locations.verify', $location), [
            'status' => 'Terverifikasi',
        ])->assertRedirect(route('dashboard.admin').'#verifikasi');

        $this->assertSame('Terverifikasi', $location->fresh()->publication_status);
        $this->assertSame(2, Verification::query()->where('target_id', $location->id)->count());

        $this->patch(route('admin.needs.update', $need), [
            'need_status' => 'Dalam proses',
        ])->assertRedirect(route('dashboard.admin').'#laporan-bantuan');

        $this->assertSame('Dalam proses', $need->fresh()->need_status);
    }

    public function test_admin_can_create_update_and_delete_accounts_but_cannot_delete_self(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.users.store'), [
                'display_name' => 'Akun Baru',
                'email' => 'baru@educonnect.id',
                'role' => UserRole::Relawan->value,
                'account_status' => 'active',
                'location' => 'Bandung',
                'institution' => 'Komunitas',
                'password' => 'password123',
                'password_confirmation' => 'password123',
            ])
            ->assertRedirect(route('dashboard.admin').'#akun');

        $account = User::query()->where('email', 'baru@educonnect.id')->firstOrFail();
        $this->put(route('admin.users.update', $account), [
            'display_name' => 'Akun Diperbarui',
            'email' => 'baru@educonnect.id',
            'role' => UserRole::Pengelola->value,
            'account_status' => 'suspended',
            'location' => 'Yogyakarta',
            'institution' => 'Rumah Baca',
            'password' => '',
            'password_confirmation' => '',
        ])->assertRedirect(route('dashboard.admin').'#akun');

        $this->assertSame('Akun Diperbarui', $account->fresh()->display_name);
        $this->assertSame(UserRole::Pengelola, $account->fresh()->role);
        $this->assertSame('suspended', $account->fresh()->account_status);

        $this->delete(route('admin.users.destroy', $account))
            ->assertRedirect(route('dashboard.admin').'#akun');
        $this->assertDatabaseMissing('users', ['id' => $account->id]);

        $this->delete(route('admin.users.destroy', $admin))
            ->assertSessionHasErrors('account');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_non_admin_cannot_use_admin_dashboard_actions(): void
    {
        $student = User::factory()->pelajar()->create();

        $this->actingAs($student)
            ->get(route('dashboard.admin'))
            ->assertForbidden();

        $this->actingAs($student)
            ->post(route('admin.users.store'), [])
            ->assertForbidden();
    }

    private function createLocation(User $owner): LearningLocation
    {
        return LearningLocation::query()->create([
            'owner_id' => $owner->id,
            'name' => 'Rumah Belajar Pelita',
            'slug' => 'rumah-belajar-pelita',
            'category' => 'Ruang Belajar',
            'description' => 'Tempat belajar untuk warga sekitar.',
            'location' => 'Kota Jambi',
            'public_address' => 'Jl. Pendidikan No. 10',
            'latitude' => -1.6105,
            'longitude' => 103.6131,
            'cost_info' => 'Gratis',
            'is_free' => true,
            'image' => '/storage/learning-places/pelita.jpg',
            'publication_status' => 'Menunggu',
        ]);
    }
}
