<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\AssistanceOffer;
use App\Models\LearningLocation;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class AuthAndRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_and_registration_pages_can_be_rendered(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Masuk ke Akun EduConnect');

        $this->get('/registrasi')
            ->assertOk()
            ->assertSee('Buat Akun EduConnect Anda')
            ->assertSee('Pelajar / Siswa')
            ->assertSee('Relawan / Komunitas')
            ->assertSee('Pengelola Tempat Belajar')
            ->assertDontSee('value="admin"', false)
            ->assertSee('location-picker-map')
            ->assertSee('name="place_image"', false);
    }

    public function test_relawan_registration_creates_an_active_hashed_account_and_logs_them_in(): void
    {
        $response = $this->post('/registrasi', [
            'role' => 'relawan',
            'display_name' => 'Bima Sakti',
            'email' => 'bima@educonnect.id',
            'location' => 'Yogyakarta',
            'institution' => 'Komunitas Mengajar Jogja',
            'bio' => 'Siap mengajar fisika dan matematika.',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $user = User::query()->where('email', 'bima@educonnect.id')->firstOrFail();

        $response->assertRedirect(route('dashboard.relawan'));
        $this->assertAuthenticatedAs($user);
        $this->assertTrue(Str::isUuid($user->id));
        $this->assertSame('Bima Sakti', $user->display_name);
        $this->assertSame(UserRole::Relawan, $user->role);
        $this->assertSame(User::ACCOUNT_STATUS_ACTIVE, $user->account_status);
        $this->assertTrue(Hash::check('password123', $user->password_hash));
    }

    public function test_pelajar_registration_creates_an_active_hashed_account_and_logs_them_in(): void
    {
        $response = $this->post('/registrasi', [
            'role' => 'pelajar',
            'display_name' => 'Nadia Putri',
            'email' => 'nadia@educonnect.id',
            'location' => 'Kota Jambi',
            'institution' => 'SMAN 1 Kota Jambi',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $user = User::query()->where('email', 'nadia@educonnect.id')->firstOrFail();

        $response->assertRedirect(route('dashboard.pelajar'));
        $this->assertAuthenticatedAs($user);
        $this->assertSame(UserRole::Pelajar, $user->role);
        $this->assertSame(User::ACCOUNT_STATUS_ACTIVE, $user->account_status);
        $this->assertTrue(Hash::check('password123', $user->password_hash));
    }

    public function test_pengelola_registration_waits_for_verification_before_login(): void
    {
        $response = $this->post('/registrasi', [
            'role' => 'pengelola',
            'display_name' => 'Budi Santoso',
            'email' => 'budi@educonnect.id',
            'location' => 'Jakarta Selatan',
            'institution' => 'Rumah Baca Pelita',
            'place_address' => 'Jl. Pendidikan No. 10, Jakarta Selatan',
            'latitude' => '-6.2441',
            'longitude' => '106.8002',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response
            ->assertRedirect(route('login'))
            ->assertSessionHas('status', 'Pendaftaran berhasil. Akun Pengelola Anda berstatus Menunggu Verifikasi dan dapat digunakan setelah disetujui administrator.');
        $this->assertGuest();

        $user = User::query()->where('email', 'budi@educonnect.id')->firstOrFail();

        $this->assertSame(User::ACCOUNT_STATUS_PENDING_VERIFICATION, $user->account_status);
        $this->assertTrue(Hash::check('password123', $user->password_hash));

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Menunggu Verifikasi');

        $this->post('/login', [
            'email' => 'budi@educonnect.id',
            'password' => 'password123',
        ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors([
                'email' => 'Akun Pengelola Anda berstatus Menunggu Verifikasi. Anda dapat masuk setelah administrator menyetujui pendaftaran.',
            ]);

        $this->assertGuest();
    }

    public function test_pengelola_registration_creates_a_pending_place_with_photo_and_map_coordinates(): void
    {
        Storage::fake('public');

        $this->post('/registrasi', [
            'role' => 'pengelola',
            'display_name' => 'Budi Santoso',
            'email' => 'budi@educonnect.id',
            'location' => 'Kota Jambi',
            'institution' => 'Rumah Baca Pelita',
            'bio' => 'Ruang baca dan diskusi warga.',
            'place_address' => 'Jl. Pendidikan No. 10, Kota Jambi',
            'latitude' => '-1.6105',
            'longitude' => '103.6131',
            'place_image' => UploadedFile::fake()->create('rumah-baca.jpg', 100, 'image/jpeg'),
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('login'));

        $owner = User::query()->where('email', 'budi@educonnect.id')->firstOrFail();
        $learningLocation = LearningLocation::query()->where('owner_id', $owner->id)->firstOrFail();

        $this->assertGuest();
        $this->assertSame(User::ACCOUNT_STATUS_PENDING_VERIFICATION, $owner->account_status);
        $this->assertSame('Rumah Baca Pelita', $learningLocation->name);
        $this->assertSame('Menunggu', $learningLocation->publication_status);
        $this->assertSame(-1.6105, (float) $learningLocation->latitude);
        $this->assertSame(103.6131, (float) $learningLocation->longitude);
        $this->assertStringStartsWith('/storage/learning-places/', $learningLocation->image);
        Storage::disk('public')->assertExists(Str::after($learningLocation->image, '/storage/'));
    }

    public function test_pengelola_registration_requires_a_selected_map_location(): void
    {
        $this->from('/registrasi')->post('/registrasi', [
            'role' => 'pengelola',
            'display_name' => 'Budi Santoso',
            'email' => 'budi@educonnect.id',
            'location' => 'Kota Jambi',
            'institution' => 'Rumah Baca Pelita',
            'place_address' => 'Jl. Pendidikan No. 10, Kota Jambi',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])
            ->assertRedirect('/registrasi')
            ->assertSessionHasErrors(['latitude', 'longitude']);

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'budi@educonnect.id']);
    }

    public function test_user_cannot_self_register_as_admin(): void
    {
        $response = $this->from('/registrasi')->post('/registrasi', [
            'role' => 'admin',
            'display_name' => 'Attacker Admin',
            'email' => 'attacker@educonnect.id',
            'location' => 'Jakarta',
            'institution' => 'Internal',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/registrasi');
        $response->assertSessionHasErrors('role');
        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'attacker@educonnect.id']);
    }

    public function test_user_can_login_and_logout(): void
    {
        $user = User::factory()->pelajar()->create([
            'email' => 'siswa@educonnect.id',
            'password_hash' => 'secret1234',
        ]);

        $this->post('/login', [
            'email' => 'siswa@educonnect.id',
            'password' => 'secret1234',
        ])->assertRedirect(route('dashboard.pelajar'));

        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_role_middleware_enforces_role_permissions(): void
    {
        $pelajar = User::factory()->pelajar()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($pelajar)
            ->get('/dashboard')
            ->assertOk();

        $this->actingAs($pelajar)
            ->get('/dashboard/admin')
            ->assertForbidden()
            ->assertSee('Halaman Ini Membutuhkan Izin Khusus');

        $this->actingAs($admin)
            ->get('/dashboard/admin')
            ->assertOk();
    }

    public function test_student_dashboard_displays_real_reports_open_offers_and_verified_places(): void
    {
        $pelajar = User::factory()->pelajar()->create([
            'display_name' => 'Nadia Putri',
            'institution' => 'SMAN 1 Kota Jambi',
            'location' => 'Kota Jambi',
        ]);
        $relawan = User::factory()->relawan()->create([
            'display_name' => 'Raka Pratama',
        ]);

        $pelajar->submittedReports()->create([
            'title' => 'Kebutuhan modul UTBK Matematika',
            'category' => 'Buku',
            'description' => 'Membutuhkan modul latihan soal matematika untuk kelas 12.',
            'location' => 'Telanaipura, Kota Jambi',
            'status' => Report::STATUS_DALAM_PROSES,
        ]);

        AssistanceOffer::query()->create([
            'volunteer_id' => $relawan->id,
            'title' => 'Bimbingan Bahasa Inggris Akhir Pekan',
            'help_type' => 'Bimbingan Belajar',
            'location' => 'Kota Jambi',
            'offer_description' => 'Siap mendampingi latihan speaking setiap Sabtu pagi.',
            'offer_status' => AssistanceOffer::STATUS_DIAJUKAN,
        ]);

        LearningLocation::query()->create([
            'name' => 'Dinas Perpustakaan dan Arsip Provinsi Jambi',
            'slug' => 'perpustakaan-daerah-provinsi-jambi',
            'category' => 'Perpustakaan',
            'location' => 'Telanaipura, Kota Jambi',
            'city' => 'Kota Jambi',
            'public_address' => 'Jl. Raden Poerboyo Kolopaking, Telanaipura',
            'description' => 'Perpustakaan umum provinsi dengan akses gratis.',
            'cost_info' => 'Gratis',
            'is_free' => true,
            'publication_status' => 'Terverifikasi',
        ]);

        $this->actingAs($pelajar)
            ->get(route('dashboard.pelajar'))
            ->assertOk()
            ->assertSee('Dashboard Siswa - EduConnect')
            ->assertSee('Halo, Nadia Putri')
            ->assertSee('Kebutuhan modul UTBK Matematika')
            ->assertSee('Bimbingan Bahasa Inggris Akhir Pekan')
            ->assertSee('Terima Bantuan')
            ->assertSee('Dinas Perpustakaan dan Arsip Provinsi Jambi')
            ->assertDontSee('Area Administrator')
            ->assertDontSee('Area Pengelola Tempat');

        // Pastikan siswa tetap berada di dalam layout dashboard siswa saat mengakses laporan & penawaran
        $report = $pelajar->submittedReports()->firstOrFail();

        $this->actingAs($pelajar)
            ->get(route('reports.create'))
            ->assertOk()
            ->assertSee('Dashboard Siswa')
            ->assertSee('Ruang Siswa');

        $this->actingAs($pelajar)
            ->get(route('reports.index'))
            ->assertOk()
            ->assertSee('Dashboard Siswa')
            ->assertSee('Ruang Siswa');

        $this->actingAs($pelajar)
            ->get(route('reports.show', $report))
            ->assertOk()
            ->assertSee('Dashboard Siswa')
            ->assertSee('Ruang Siswa');

        $this->actingAs($pelajar)
            ->get(route('assistance-offers.public'))
            ->assertOk()
            ->assertSee('Dashboard Siswa')
            ->assertSee('Ruang Siswa');
    }

    public function test_pending_pengelola_cannot_access_the_pengelola_dashboard(): void
    {
        $pengelola = User::factory()->pengelola()->create([
            'account_status' => User::ACCOUNT_STATUS_PENDING_VERIFICATION,
        ]);

        $this->actingAs($pengelola)
            ->get(route('dashboard.pengelola'))
            ->assertForbidden()
            ->assertSee('Menunggu Verifikasi');
    }

    #[DataProvider('activeRoleDashboardRoutes')]
    public function test_login_redirects_active_users_to_their_role_dashboard(string $role, string $dashboardRoute): void
    {
        $user = User::factory()->create([
            'role' => $role,
            'email' => $role.'@educonnect.id',
            'password_hash' => 'secret1234',
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'secret1234',
        ])->assertRedirect(route($dashboardRoute));

        $this->assertAuthenticatedAs($user);
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function activeRoleDashboardRoutes(): array
    {
        return [
            'pelajar' => ['pelajar', 'dashboard.pelajar'],
            'relawan' => ['relawan', 'dashboard.relawan'],
            'admin' => ['admin', 'dashboard.admin'],
        ];
    }
}
