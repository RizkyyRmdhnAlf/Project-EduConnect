<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\AssistanceOffer;
use App\Models\AuditLog;
use App\Models\LearningLocation;
use App\Models\LearningNeed;
use App\Models\Report;
use App\Models\User;
use App\Models\Verification;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_navigation_opens_distinct_server_rendered_pages(): void
    {
        $admin = User::factory()->admin()->create();

        $pageRoutes = [
            'dashboard.admin' => 'ringkasan',
            'admin.locations.index' => 'tempat-belajar',
            'admin.accounts.index' => 'akun',
            'admin.needs.index' => 'laporan',
            'admin.offers.index' => 'bantuan',
        ];
        $routeUrls = [];

        foreach ($pageRoutes as $routeName => $sectionId) {
            $routeUrls[] = route($routeName);
            $response = $this->actingAs($admin)
                ->get(route($routeName))
                ->assertOk()
                ->assertSee('id="'.$sectionId.'"', false)
                ->assertSee('href="'.route($routeName).'"', false)
                ->assertSee('aria-current="page"', false);

            foreach (array_diff($pageRoutes, [$sectionId]) as $otherSectionId) {
                $response->assertDontSee('id="'.$otherSectionId.'"', false);
            }
        }

        $this->assertCount(count($pageRoutes), array_unique($routeUrls));
    }

    public function test_admin_profile_menu_uses_existing_logo_and_named_routes(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->get(route('dashboard.admin'));

        $response->assertOk()
            ->assertSee('src="'.asset('favicon.svg').'"', false)
            ->assertSee('action="'.route('logout').'"', false);

        $this->assertMatchesRegularExpression(
            '/<a\s+href="'.preg_quote(route('profile.show'), '/').'"\s+role="menuitem"/',
            $response->getContent()
        );
    }

    public function test_admin_dashboard_shows_live_summary_counts(): void
    {
        $admin = User::factory()->admin()->create();
        $reporter = User::factory()->pelajar()->create();
        $volunteer = User::factory()->relawan()->create();

        LearningLocation::query()->create([
            'owner_id' => $admin->id,
            'name' => 'Ruang Belajar Ringkasan',
            'slug' => 'ruang-belajar-ringkasan',
            'category' => 'Perpustakaan',
            'description' => 'Tempat belajar untuk ringkasan.',
            'location' => 'Kota Jambi',
            'public_address' => 'Jalan Belajar 2',
            'cost_info' => 'Gratis',
            'publication_status' => 'Menunggu',
        ]);
        $need = LearningNeed::query()->create([
            'reporter_id' => $reporter->id,
            'title' => 'Laporan ringkasan',
            'category' => 'Buku',
            'description' => 'Membutuhkan buku belajar.',
            'area_label' => 'Kota Jambi',
            'need_status' => 'Diajukan',
        ]);
        AssistanceOffer::query()->create([
            'need_id' => $need->id,
            'volunteer_id' => $volunteer->id,
            'offer_description' => 'Siap membantu.',
            'offer_status' => AssistanceOffer::STATUS_DIAJUKAN,
        ]);

        $this->actingAs($admin)
            ->get(route('dashboard.admin'))
            ->assertOk()
            ->assertSee('1 menunggu verifikasi')
            ->assertSee('3 akun aktif')
            ->assertSee('1 menunggu moderasi')
            ->assertSee('1 perlu tindak lanjut');
    }

    public function test_admin_dashboard_shows_database_backed_platform_insights(): void
    {
        $admin = User::factory()->admin()->create();
        $pelajar = User::factory()->pelajar()->create();
        $volunteer = User::factory()->relawan()->create();
        $pendingManager = User::factory()->pengelola()->create([
            'account_status' => User::ACCOUNT_STATUS_PENDING_VERIFICATION,
            'institution' => 'Ruang Belajar Menunggu',
        ]);
        $learningNeed = LearningNeed::query()->create([
            'reporter_id' => $pelajar->id,
            'title' => 'Laporan untuk notifikasi',
            'category' => 'Buku',
            'description' => 'Membutuhkan buku belajar.',
            'area_label' => 'Kota Jambi',
            'need_status' => 'Diajukan',
        ]);
        LearningLocation::query()->create([
            'owner_id' => $pendingManager->id,
            'name' => 'Ruang Belajar Menunggu',
            'slug' => 'ruang-belajar-menunggu',
            'category' => 'Ruang Belajar',
            'description' => 'Tempat belajar yang menunggu verifikasi.',
            'location' => 'Kota Jambi',
            'public_address' => 'Jalan Belajar 3',
            'cost_info' => 'Gratis',
            'publication_status' => 'Menunggu',
        ]);
        AssistanceOffer::query()->create([
            'need_id' => $learningNeed->id,
            'volunteer_id' => $volunteer->id,
            'offer_description' => 'Siap membantu.',
            'offer_status' => AssistanceOffer::STATUS_DIAJUKAN,
        ]);

        foreach ([
            Report::STATUS_MENUNGGU,
            Report::STATUS_MENUNGGU,
            Report::STATUS_DALAM_PROSES,
            Report::STATUS_SELESAI,
            Report::STATUS_DITOLAK,
        ] as $status) {
            Report::query()->create([
                'title' => 'Laporan '.$status,
                'category' => 'Fasilitas belajar',
                'description' => 'Deskripsi laporan untuk pengujian.',
                'location' => 'Kota Jambi',
                'status' => $status,
            ]);
        }

        $this->actingAs($admin)
            ->get(route('dashboard.admin'))
            ->assertOk()
            ->assertSee('Aktivitas platform')
            ->assertSee('Pengguna berdasarkan role')
            ->assertSee('Laporan berdasarkan status')
            ->assertSee('Akun Pengelola menunggu verifikasi')
            ->assertSee('Riwayat aktivitas Admin')
            ->assertSee($pendingManager->email)
            ->assertViewHas('userRoleCounts', fn (array $counts): bool => $counts[UserRole::Pelajar->value] === 1
                && $counts[UserRole::Relawan->value] === 1
                && $counts[UserRole::Pengelola->value] === 1
                && $counts[UserRole::Admin->value] === 1)
            ->assertViewHas('reportStatusCounts', fn (array $counts): bool => $counts[Report::STATUS_MENUNGGU] === 2
                && $counts[Report::STATUS_DALAM_PROSES] === 1
                && $counts[Report::STATUS_SELESAI] === 1
                && $counts[Report::STATUS_DITOLAK] === 1)
            ->assertViewHas('managerPendingAccounts', fn (Collection $accounts): bool => $accounts->contains(
                fn (User $account): bool => $account->is($pendingManager)
            ))
            ->assertViewHas('importantNotifications', fn (Collection $notifications): bool => $notifications->contains(
                fn (array $notification): bool => $notification['title'] === 'Laporan pendidikan menunggu'
                    && $notification['count'] === 2
            ));
    }

    public function test_admin_dashboard_builds_activity_chart_and_history_from_audit_logs(): void
    {
        $this->travelTo(new \DateTimeImmutable('2026-04-15 12:00:00'));

        $admin = User::factory()->admin()->create();
        $manager = User::factory()->pengelola()->create();

        foreach ([
            [$admin, 'user_login', now()->subDays(2)],
            [$admin, 'verify_location', now()->subDays(2)],
            [$admin, 'admin_delete_user', now()->subDays(8)],
            [$manager, 'manager_create_location', now()],
        ] as [$actor, $action, $createdAt]) {
            $activity = AuditLog::query()->create([
                'actor_id' => $actor->id,
                'action' => $action,
                'target_type' => 'user',
            ]);
            $activity->forceFill(['created_at' => $createdAt, 'updated_at' => $createdAt])->save();
        }

        $this->actingAs($admin)
            ->get(route('dashboard.admin'))
            ->assertOk()
            ->assertViewHas('activityChart', fn (array $chart): bool => collect($chart)
                ->firstWhere('date', '2026-04-13')['total'] === 2)
            ->assertViewHas('activityTotal', fn (int $total): bool => $total === 3)
            ->assertViewHas('adminActivities', fn (Collection $activities): bool => $activities->count() === 3
                && $activities->contains(fn (array $activity): bool => $activity['action'] === 'Menyetujui tempat belajar')
                && $activities->contains(fn (array $activity): bool => $activity['action'] === 'Masuk ke dashboard')
                && $activities->doesntContain(fn (array $activity): bool => $activity['actor'] === $manager->display_name));
    }

    public function test_admin_can_search_accounts_by_name_or_email(): void
    {
        $admin = User::factory()->admin()->create();
        $account = User::factory()->relawan()->create([
            'display_name' => 'Akun Dicari',
            'email' => 'akun.dicari@example.test',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.accounts.index', ['search' => 'Akun Dicari']))
            ->assertOk()
            ->assertSee('akun.dicari@example.test')
            ->assertSee('Akun Dicari');

        $this->get(route('admin.accounts.index', ['search' => $account->email]))
            ->assertOk()
            ->assertSee('akun.dicari@example.test');
    }

    public function test_admin_can_filter_accounts_by_role_and_status(): void
    {
        $admin = User::factory()->admin()->create();
        $activeVolunteer = User::factory()->relawan()->create([
            'display_name' => 'Akun Filter',
            'email' => 'aktif-relawan@example.test',
            'account_status' => 'active',
        ]);
        User::factory()->pelajar()->create([
            'display_name' => 'Akun Filter',
            'email' => 'pelajar@example.test',
            'account_status' => 'active',
        ]);
        User::factory()->relawan()->create([
            'display_name' => 'Akun Filter',
            'email' => 'nonaktif-relawan@example.test',
            'account_status' => 'suspended',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.accounts.index', [
                'search' => 'Akun Filter',
                'role' => UserRole::Relawan->value,
                'account_status' => 'active',
            ]))
            ->assertOk()
            ->assertSee($activeVolunteer->email)
            ->assertDontSee('pelajar@example.test')
            ->assertDontSee('nonaktif-relawan@example.test');
    }

    public function test_admin_location_review_displays_the_place_photo_and_map(): void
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
            'latitude' => -1.6105,
            'longitude' => 103.6131,
            'cost_info' => 'Gratis',
            'image' => '/storage/learning-places/ruang-belajar.jpg',
            'publication_status' => 'Menunggu',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.locations.index'))
            ->assertOk()
            ->assertSee('/storage/learning-places/ruang-belajar.jpg', false)
            ->assertSee('href="/storage/learning-places/ruang-belajar.jpg"', false)
            ->assertSee('https://www.openstreetmap.org/export/embed.html?', false)
            ->assertSee('marker=-1.6105,103.6131', false)
            ->assertSee('Foto tempat belajar', false)
            ->assertSee('Peta lokasi', false)
            ->assertSee('Klik foto untuk melihat ukuran penuh')
            ->assertSee($location->created_at->format('d/m/Y H:i'));
    }

    public function test_admin_location_queue_defaults_to_pending_and_paginates_ten_items(): void
    {
        $admin = User::factory()->admin()->create();

        foreach (range(1, 11) as $number) {
            LearningLocation::query()->create([
                'owner_id' => $admin->id,
                'name' => 'Tempat Menunggu '.$number,
                'slug' => 'tempat-menunggu-'.$number,
                'category' => 'Ruang Belajar',
                'description' => 'Tempat belajar untuk pengujian.',
                'location' => 'Kota Jambi',
                'public_address' => 'Jalan Belajar '.$number,
                'cost_info' => 'Gratis',
                'publication_status' => 'Menunggu',
            ]);
        }

        $verifiedLocation = LearningLocation::query()->create([
            'owner_id' => $admin->id,
            'name' => 'Tempat Sudah Disetujui',
            'slug' => 'tempat-sudah-disetujui',
            'category' => 'Ruang Belajar',
            'description' => 'Tempat yang telah diverifikasi.',
            'location' => 'Kota Jambi',
            'public_address' => 'Jalan Selesai',
            'cost_info' => 'Gratis',
            'publication_status' => 'Terverifikasi',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.locations.index'))
            ->assertOk()
            ->assertSee('11 menunggu verifikasi')
            ->assertDontSee($verifiedLocation->name)
            ->assertViewHas('locationFilters', fn (array $filters): bool => $filters['status'] === 'Menunggu')
            ->assertViewHas('locations', fn (LengthAwarePaginator $locations): bool => $locations->total() === 11
                && $locations->perPage() === 10
                && $locations->count() === 10);

        $this->get(route('admin.locations.index', ['tempat' => 2]))
            ->assertOk()
            ->assertViewHas('locations', fn (LengthAwarePaginator $locations): bool => $locations->currentPage() === 2
                && $locations->count() === 1);

        $this->get(route('admin.locations.index', ['location_search' => 'Tempat Menunggu 11']))
            ->assertOk()
            ->assertViewHas('locations', fn (LengthAwarePaginator $locations): bool => $locations->total() === 1
                && $locations->count() === 1);
    }

    public function test_admin_can_view_reviewed_locations_without_decision_actions(): void
    {
        $admin = User::factory()->admin()->create();
        $pendingLocation = LearningLocation::query()->create([
            'owner_id' => $admin->id,
            'name' => 'Ruang Menunggu',
            'slug' => 'ruang-menunggu',
            'category' => 'Ruang Belajar',
            'description' => 'Tempat belajar yang menunggu verifikasi.',
            'location' => 'Kota Jambi',
            'public_address' => 'Jalan Menunggu',
            'cost_info' => 'Gratis',
            'publication_status' => 'Menunggu',
        ]);
        $verifiedLocation = LearningLocation::query()->create([
            'owner_id' => $admin->id,
            'name' => 'Ruang Disetujui',
            'slug' => 'ruang-disetujui',
            'category' => 'Ruang Belajar',
            'description' => 'Tempat belajar yang telah disetujui.',
            'location' => 'Kota Jambi',
            'public_address' => 'Jalan Disetujui',
            'cost_info' => 'Gratis',
            'publication_status' => 'Terverifikasi',
        ]);
        $rejectedLocation = LearningLocation::query()->create([
            'owner_id' => $admin->id,
            'name' => 'Ruang Ditolak',
            'slug' => 'ruang-ditolak',
            'category' => 'Ruang Belajar',
            'description' => 'Tempat belajar yang telah ditolak.',
            'location' => 'Kota Jambi',
            'public_address' => 'Jalan Ditolak',
            'cost_info' => 'Gratis',
            'publication_status' => 'Ditolak',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.locations.index', ['location_status' => 'Semua']))
            ->assertOk()
            ->assertSee($pendingLocation->name)
            ->assertSee($verifiedLocation->name)
            ->assertSee($rejectedLocation->name)
            ->assertSee('id="location-verification-form-'.$pendingLocation->id.'"', false)
            ->assertSee('>Setujui</button>', false)
            ->assertSee('>Tolak</button>', false)
            ->assertDontSee('id="location-verification-form-'.$verifiedLocation->id.'"', false)
            ->assertDontSee('id="location-verification-form-'.$rejectedLocation->id.'"', false);
    }

    public function test_admin_can_verify_a_learning_location_and_record_the_decision(): void
    {
        $admin = User::factory()->admin()->create();
        $manager = User::factory()->pengelola()->create([
            'account_status' => User::ACCOUNT_STATUS_PENDING_VERIFICATION,
        ]);
        $location = LearningLocation::query()->create([
            'owner_id' => $manager->id,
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
            ])
            ->assertRedirect(route('admin.locations.index'));

        $this->assertDatabaseHas('learning_locations', [
            'id' => $location->id,
            'publication_status' => 'Terverifikasi',
        ]);
        $this->assertDatabaseHas('verifications', [
            'target_id' => $location->id,
            'admin_id' => $admin->id,
            'decision' => 'Terverifikasi',
            'reason' => null,
        ]);
        $this->assertDatabaseHas('users', [
            'id' => $manager->id,
            'account_status' => User::ACCOUNT_STATUS_ACTIVE,
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $admin->id,
            'action' => 'verify_location',
            'target_type' => 'learning_location',
            'target_id' => $location->id,
        ]);
    }

    public function test_admin_must_provide_a_reason_when_rejecting_a_learning_location(): void
    {
        $admin = User::factory()->admin()->create();
        $location = LearningLocation::query()->create([
            'owner_id' => $admin->id,
            'name' => 'Ruang Belajar Ditolak',
            'slug' => 'ruang-belajar-ditolak',
            'category' => 'Perpustakaan',
            'description' => 'Tempat belajar untuk pengujian.',
            'location' => 'Kota Jambi',
            'public_address' => 'Jalan Belajar 4',
            'cost_info' => 'Gratis',
            'publication_status' => 'Menunggu',
        ]);

        $this->actingAs($admin)
            ->from(route('admin.locations.index'))
            ->post(route('admin.locations.verify', $location), [
                'decision' => 'Ditolak',
                'reason' => '',
            ])
            ->assertRedirect(route('admin.locations.index'))
            ->assertSessionHasErrors('reason');

        $this->assertDatabaseHas('learning_locations', [
            'id' => $location->id,
            'publication_status' => 'Menunggu',
        ]);
        $this->assertDatabaseMissing('verifications', ['target_id' => $location->id]);
        $this->assertDatabaseMissing('audit_logs', [
            'target_type' => 'learning_location',
            'target_id' => $location->id,
            'action' => 'reject_location',
        ]);
    }

    public function test_admin_can_reject_a_learning_location_and_store_the_decision_reason(): void
    {
        $admin = User::factory()->admin()->create();
        $location = LearningLocation::query()->create([
            'owner_id' => $admin->id,
            'name' => 'Ruang Belajar Tidak Sesuai',
            'slug' => 'ruang-belajar-tidak-sesuai',
            'category' => 'Perpustakaan',
            'description' => 'Tempat belajar untuk pengujian.',
            'location' => 'Kota Jambi',
            'public_address' => 'Jalan Belajar 5',
            'cost_info' => 'Gratis',
            'publication_status' => 'Menunggu',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.locations.verify', $location), [
                'decision' => 'Ditolak',
                'reason' => 'Alamat tempat belajar belum dapat diverifikasi.',
            ])
            ->assertRedirect(route('admin.locations.index'));

        $this->assertDatabaseHas('learning_locations', [
            'id' => $location->id,
            'publication_status' => 'Ditolak',
        ]);
        $this->assertDatabaseHas('verifications', [
            'target_type' => 'learning_location',
            'target_id' => $location->id,
            'admin_id' => $admin->id,
            'decision' => 'Ditolak',
            'reason' => 'Alamat tempat belajar belum dapat diverifikasi.',
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $admin->id,
            'action' => 'reject_location',
            'target_type' => 'learning_location',
            'target_id' => $location->id,
        ]);
    }

    public function test_admin_cannot_record_a_second_decision_for_a_processed_location(): void
    {
        $admin = User::factory()->admin()->create();
        $location = LearningLocation::query()->create([
            'owner_id' => $admin->id,
            'name' => 'Ruang Sudah Diproses',
            'slug' => 'ruang-sudah-diproses',
            'category' => 'Perpustakaan',
            'description' => 'Tempat belajar untuk pengujian.',
            'location' => 'Kota Jambi',
            'public_address' => 'Jalan Belajar 6',
            'cost_info' => 'Gratis',
            'publication_status' => 'Terverifikasi',
        ]);
        Verification::query()->create([
            'target_type' => 'learning_location',
            'target_id' => $location->id,
            'admin_id' => $admin->id,
            'decision' => 'Terverifikasi',
            'reason' => null,
            'verified_at' => now(),
        ]);

        $this->actingAs($admin)
            ->from(route('admin.locations.index'))
            ->post(route('admin.locations.verify', $location), [
                'decision' => 'Ditolak',
                'reason' => 'Perubahan keputusan.',
            ])
            ->assertRedirect(route('admin.locations.index'))
            ->assertSessionHasErrors('decision');

        $this->assertDatabaseHas('learning_locations', [
            'id' => $location->id,
            'publication_status' => 'Terverifikasi',
        ]);
        $this->assertDatabaseCount('verifications', 1);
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
            ->assertRedirect(route('admin.accounts.index'));

        $account = User::query()->where('email', 'baru@example.test')->firstOrFail();

        $this->put(route('admin.accounts.update', $account), [
            'display_name' => 'Akun Diperbarui',
            'email' => 'baru@example.test',
            'role' => UserRole::Relawan->value,
            'account_status' => 'suspended',
            'password' => '',
            'password_confirmation' => '',
        ])->assertRedirect(route('admin.accounts.index'));

        $this->assertDatabaseHas('users', [
            'id' => $account->id,
            'display_name' => 'Akun Diperbarui',
            'role' => UserRole::Relawan->value,
            'account_status' => 'suspended',
        ]);

        $this->delete(route('admin.accounts.destroy', $account))
            ->assertRedirect(route('admin.accounts.index'));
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
            ->assertRedirect(route('admin.needs.index'));
        $this->patch(route('admin.offers.status', $offer), ['offer_status' => 'Dalam proses'])
            ->assertRedirect(route('admin.offers.index'));

        $this->assertDatabaseHas('learning_needs', ['id' => $need->id, 'need_status' => 'Dipublikasikan']);
        $this->assertDatabaseHas('assistance_offers', ['id' => $offer->id, 'offer_status' => 'Dalam proses']);
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $admin->id,
            'action' => 'admin_update_need_status',
            'target_type' => 'learning_need',
            'target_id' => $need->id,
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'actor_id' => $admin->id,
            'action' => 'admin_update_offer_status',
            'target_type' => 'assistance_offer',
            'target_id' => $offer->id,
        ]);

        $this->patch(route('admin.needs.status', $need), ['need_status' => 'Dipublikasikan'])
            ->assertRedirect(route('admin.needs.index'));
        $this->patch(route('admin.offers.status', $offer), ['offer_status' => 'Dalam proses'])
            ->assertRedirect(route('admin.offers.index'));
        $this->assertDatabaseCount('audit_logs', 2);
    }

    public function test_non_admin_cannot_access_admin_dashboard_actions(): void
    {
        $pelajar = User::factory()->pelajar()->create();

        $this->actingAs($pelajar);

        foreach ([
            'dashboard.admin',
            'admin.locations.index',
            'admin.accounts.index',
            'admin.needs.index',
            'admin.offers.index',
        ] as $routeName) {
            $this->get(route($routeName))->assertForbidden();
        }
    }
}
