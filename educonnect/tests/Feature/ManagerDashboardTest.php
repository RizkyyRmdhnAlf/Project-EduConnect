<?php

namespace Tests\Feature;

use App\Models\LearningLocation;
use App\Models\LearningNeed;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class ManagerDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_manager_dashboard_shows_overview_and_dedicated_interaction_pages(): void
    {
        $manager = User::factory()->pengelola()->create();

        $this->actingAs($manager)
            ->get(route('dashboard'))
            ->assertRedirect(route('dashboard.pengelola'));

        $this->get(route('dashboard.pengelola'))
            ->assertOk()
            ->assertSee('Dashboard Pengelola Tempat Belajar')
            ->assertSee('Tambah Tempat Belajar')
            ->assertSee('Ajukan Kebutuhan Bantuan');

        $this->get(route('manager.locations.index'))
            ->assertOk()
            ->assertSee('Kelola Tempat Belajar');

        $this->get(route('manager.locations.create'))
            ->assertOk()
            ->assertSee('Tambah tempat belajar')
            ->assertSee('Jadwal belajar')
            ->assertSee('Harga / keterangan biaya');

        $this->get(route('manager.needs.index'))
            ->assertOk()
            ->assertSee('Ajukan kebutuhan bantuan');
    }

    public function test_manager_locations_page_displays_place_photo_map_schedule_and_price(): void
    {
        $manager = User::factory()->pengelola()->create();
        LearningLocation::query()->create([
            'owner_id' => $manager->id,
            'name' => 'Rumah Baca Pelita',
            'slug' => 'rumah-baca-pelita',
            'category' => 'Rumah Belajar',
            'description' => 'Ruang baca dan belajar untuk warga sekitar.',
            'location' => 'Kota Jambi',
            'public_address' => 'Jl. Pendidikan No. 10',
            'latitude' => -1.6105,
            'longitude' => 103.6131,
            'cost_info' => 'Rp10.000 per kunjungan',
            'is_free' => false,
            'schedule' => 'Senin-Sabtu, 09.00-17.00',
            'image' => '/storage/learning-places/rumah-baca.jpg',
            'publication_status' => 'Terverifikasi',
        ]);

        $this->actingAs($manager)
            ->get(route('manager.locations.index'))
            ->assertOk()
            ->assertSee('/storage/learning-places/rumah-baca.jpg', false)
            ->assertSee('https://www.openstreetmap.org/export/embed.html?', false)
            ->assertSee('Senin-Sabtu, 09.00-17.00')
            ->assertSee('Rp10.000 per kunjungan');
    }

    public function test_manager_can_add_a_place_with_photo_schedule_and_price(): void
    {
        Storage::fake('public');
        $manager = User::factory()->pengelola()->create();

        $this->actingAs($manager)
            ->post(route('manager.locations.store'), [
                'name' => 'Rumah Baca Pelita Baru',
                'category' => 'Rumah Belajar',
                'description' => 'Ruang baca dan belajar untuk warga sekitar.',
                'location' => 'Kota Jambi',
                'public_address' => 'Jl. Pendidikan No. 10',
                'schedule' => 'Senin-Sabtu, 09.00-17.00',
                'is_free' => '0',
                'cost_info' => 'Rp10.000 per kunjungan',
                'latitude' => '-1.6105',
                'longitude' => '103.6131',
                'image' => UploadedFile::fake()->create('rumah-baca.jpg', 100, 'image/jpeg'),
            ])
            ->assertRedirect(route('manager.locations.index'));

        $location = LearningLocation::query()->where('owner_id', $manager->id)->firstOrFail();
        $this->assertSame('Menunggu', $location->publication_status);
        $this->assertSame('Senin-Sabtu, 09.00-17.00', $location->schedule);
        $this->assertSame('Rp10.000 per kunjungan', $location->cost_info);
        $this->assertFalse($location->is_free);
        Storage::disk('public')->assertExists(Str::after($location->image, '/storage/'));
    }

    public function test_manager_can_replace_photo_and_update_schedule_and_price(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('learning-places/old.jpg', 'old-photo');

        $manager = User::factory()->pengelola()->create();
        $location = LearningLocation::query()->create([
            'owner_id' => $manager->id,
            'name' => 'Ruang Belajar Kota',
            'slug' => 'ruang-belajar-kota',
            'category' => 'Ruang Belajar',
            'description' => 'Ruang belajar komunitas.',
            'location' => 'Kota Jambi',
            'public_address' => 'Jl. Belajar No. 1',
            'cost_info' => 'Gratis',
            'is_free' => true,
            'schedule' => 'Senin-Jumat',
            'image' => '/storage/learning-places/old.jpg',
            'publication_status' => 'Terverifikasi',
        ]);

        $this->actingAs($manager)
            ->put(route('manager.locations.update', $location), [
                'schedule' => 'Senin-Sabtu, 08.00-16.00',
                'is_free' => '0',
                'cost_info' => 'Rp5.000 per hari',
                'image' => UploadedFile::fake()->create('new-photo.jpg', 100, 'image/jpeg'),
            ])
            ->assertRedirect(route('manager.locations.index'));

        $location->refresh();
        $this->assertSame('Menunggu', $location->publication_status);
        $this->assertSame('Senin-Sabtu, 08.00-16.00', $location->schedule);
        $this->assertSame('Rp5.000 per hari', $location->cost_info);
        Storage::disk('public')->assertMissing('learning-places/old.jpg');
        Storage::disk('public')->assertExists(Str::after($location->image, '/storage/'));
    }

    public function test_manager_can_report_a_support_need_and_see_its_status(): void
    {
        $manager = User::factory()->pengelola()->create();

        $this->actingAs($manager)
            ->post(route('manager.needs.store'), [
                'title' => 'Relawan pengajar matematika',
                'category' => 'Relawan pengajar',
                'description' => 'Membutuhkan relawan untuk kelas matematika setiap akhir pekan.',
                'area_label' => 'Kota Jambi',
            ])
            ->assertRedirect(route('manager.needs.index'));

        $need = LearningNeed::query()->where('reporter_id', $manager->id)->firstOrFail();
        $this->assertSame('Diajukan', $need->need_status);

        $this->get(route('manager.needs.index'))
            ->assertOk()
            ->assertSee('Relawan pengajar matematika')
            ->assertSee('Diajukan');
    }

    public function test_manager_cannot_update_another_managers_location(): void
    {
        $manager = User::factory()->pengelola()->create();
        $otherManager = User::factory()->pengelola()->create();
        $location = LearningLocation::query()->create([
            'owner_id' => $otherManager->id,
            'name' => 'Lokasi Milik Pengelola Lain',
            'slug' => 'lokasi-milik-pengelola-lain',
            'category' => 'Ruang Belajar',
            'description' => 'Deskripsi tempat belajar.',
            'location' => 'Kota Jambi',
            'public_address' => 'Jl. Merdeka No. 1',
            'cost_info' => 'Gratis',
        ]);

        $this->actingAs($manager)
            ->put(route('manager.locations.update', $location), ['is_free' => '1'])
            ->assertNotFound();

        $this->assertDatabaseHas('learning_locations', [
            'id' => $location->id,
            'owner_id' => $otherManager->id,
        ]);
    }

    public function test_non_manager_cannot_access_the_manager_dashboard(): void
    {
        $student = User::factory()->pelajar()->create();

        $this->actingAs($student)
            ->get(route('dashboard.pengelola'))
            ->assertForbidden();

        $this->actingAs($student)
            ->get(route('manager.locations.index'))
            ->assertForbidden();

        $this->actingAs($student)
            ->get(route('manager.locations.create'))
            ->assertForbidden();

        $this->actingAs($student)
            ->get(route('manager.needs.index'))
            ->assertForbidden();
    }
}
