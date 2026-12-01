<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\AssistanceOffer;
use App\Models\LearningLocation;
use App\Models\LearningNeed;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_displays_management_sections(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('dashboard.admin'))
            ->assertOk()
            ->assertSee('Verifikasi tempat belajar')
            ->assertSee('Manajemen akun')
            ->assertSee('Laporan kebutuhan belajar')
            ->assertSee('Tawaran bantuan dan status');
    }

    public function test_admin_location_review_displays_the_place_photo_and_map(): void
    {
        $admin = User::factory()->admin()->create();
        LearningLocation::query()->create([
            'owner_id' => $admin->id,
            'name' => 'Ruang Belajar Uji',
            'slug' => 'ruang-belajar-uji',
            'category' => 'Perpustakaan',
            'description' => 'Tempat belajar untuk pengujian.',
            'location' => 'Kota Jambi',
            'public_address' => 'Jalan Belajar 1',
            'latitude' => -1.6105,
            'longitude' => 103.6131,
            'cost_info' => 'Gratis',
            'image' => '/storage/learning-places/ruang-belajar.jpg',
            'publication_status' => 'Menunggu',
        ]);

        $this->actingAs($admin)
            ->get(route('dashboard.admin'))
            ->assertOk()
            ->assertSee('/storage/learning-places/ruang-belajar.jpg', false)
            ->assertSee('https://www.openstreetmap.org/export/embed.html?', false)
            ->assertSee('Foto tempat belajar', false)
            ->assertSee('Peta lokasi', false);
    }

    public function test_admin_can_verify_a_learning_location_and_record_the_decision(): void
    {
        $admin = User::factory()->admin()->create();
        $location = LearningLocation::query()->create([
            'owner_id' => $admin->id,
            'name' => 'Ruang Belajar Uji',
            'slug' => 'ruang-belajar-uji',
            'category' => 'Perpustakaan',
            'description' => 'Tempat belajar untuk pengujian.',
            'location' => 'Kota Jambi',
            'public_address' => 'Jalan Belajar 1',
            'cost_info' => 'Gratis',
            'publication_status' => 'Menunggu',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.locations.verify', $location), [
                'decision' => 'Terverifikasi',
                'reason' => 'Informasi lokasi sudah diperiksa.',
            ])
            ->assertRedirect(route('dashboard.admin').'#tempat-belajar');

        $this->assertDatabaseHas('learning_locations', [
            'id' => $location->id,
            'publication_status' => 'Terverifikasi',
        ]);
        $this->assertDatabaseHas('verifications', [
            'target_id' => $location->id,
            'admin_id' => $admin->id,
            'decision' => 'Terverifikasi',
            'reason' => 'Informasi lokasi sudah diperiksa.',
        ]);
    }

    public function test_admin_can_create_update_and_delete_accounts_but_not_delete_self(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.accounts.store'), [
                'display_name' => 'Akun Baru',
                'email' => 'baru@example.test',
                'role' => UserRole::Pelajar->value,
                'account_status' => 'active',
                'password' => 'secure-pass-123',
                'password_confirmation' => 'secure-pass-123',
            ])
            ->assertRedirect(route('dashboard.admin').'#akun');

        $account = User::query()->where('email', 'baru@example.test')->firstOrFail();

        $this->put(route('admin.accounts.update', $account), [
            'display_name' => 'Akun Diperbarui',
            'email' => 'baru@example.test',
            'role' => UserRole::Relawan->value,
            'account_status' => 'suspended',
            'password' => '',
            'password_confirmation' => '',
        ])->assertRedirect(route('dashboard.admin').'#akun');

        $this->assertDatabaseHas('users', [
            'id' => $account->id,
            'display_name' => 'Akun Diperbarui',
            'role' => UserRole::Relawan->value,
            'account_status' => 'suspended',
        ]);

        $this->delete(route('admin.accounts.destroy', $account))
            ->assertRedirect(route('dashboard.admin').'#akun');
        $this->assertDatabaseMissing('users', ['id' => $account->id]);

        $this->delete(route('admin.accounts.destroy', $admin))
            ->assertSessionHasErrors('account');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_admin_can_update_need_and_assistance_offer_statuses(): void
    {
        $admin = User::factory()->admin()->create();
        $reporter = User::factory()->pelajar()->create();
        $volunteer = User::factory()->relawan()->create();
        $need = LearningNeed::query()->create([
            'reporter_id' => $reporter->id,
            'title' => 'Bantuan belajar',
            'category' => 'Pendampingan',
            'description' => 'Membutuhkan pendampingan.',
            'area_label' => 'Kota Jambi',
            'need_status' => 'Diajukan',
        ]);
        $offer = AssistanceOffer::query()->create([
            'need_id' => $need->id,
            'volunteer_id' => $volunteer->id,
            'offer_description' => 'Siap membantu belajar.',
            'offer_status' => 'Diajukan',
        ]);

        $this->actingAs($admin)
            ->patch(route('admin.needs.status', $need), ['need_status' => 'Dipublikasikan'])
            ->assertRedirect(route('dashboard.admin').'#laporan');
        $this->patch(route('admin.offers.status', $offer), ['offer_status' => 'Dalam proses'])
            ->assertRedirect(route('dashboard.admin').'#bantuan');

        $this->assertDatabaseHas('learning_needs', ['id' => $need->id, 'need_status' => 'Dipublikasikan']);
        $this->assertDatabaseHas('assistance_offers', ['id' => $offer->id, 'offer_status' => 'Dalam proses']);
    }

    public function test_non_admin_cannot_access_admin_dashboard_actions(): void
    {
        $pelajar = User::factory()->pelajar()->create();

        $this->actingAs($pelajar)
            ->get(route('dashboard.admin'))
            ->assertForbidden();
    }
}
