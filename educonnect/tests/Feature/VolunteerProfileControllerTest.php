<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class VolunteerProfileControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_shows_the_signed_in_volunteers_saved_information(): void
    {
        $relawan = User::factory()->relawan()->create([
            'display_name' => 'Ayu Pratama',
            'email' => 'ayu@educonnect.id',
            'location' => 'Kota Jambi',
            'institution' => 'Komunitas Belajar',
            'bio' => 'Relawan pengajar matematika.',
            'profile_photo_path' => 'profile-photos/ayu.png',
        ]);

        $this->actingAs($relawan)
            ->get(route('relawan.profile.show'))
            ->assertOk()
            ->assertSee('Ayu Pratama')
            ->assertSee('ayu@educonnect.id')
            ->assertSee('Kota Jambi')
            ->assertSee('Komunitas Belajar')
            ->assertSee('Relawan pengajar matematika.')
            ->assertSee('Relawan')
            ->assertSee('storage/profile-photos/ayu.png');
    }

    public function test_relawan_can_update_their_own_profile_and_store_a_photo(): void
    {
        Storage::fake('public');
        $relawan = User::factory()->relawan()->create([
            'email_verified_at' => now(),
        ]);

        $this->actingAs($relawan)
            ->patch(route('relawan.profile.update'), [
                'display_name' => 'Ayu Pratama',
                'email' => 'ayu.updated@educonnect.id',
                'location' => 'Bandung',
                'institution' => 'Komunitas Mengajar',
                'bio' => 'Siap mengajar sains.',
                'role' => 'admin',
                'profile_photo' => UploadedFile::fake()->image('profile.png'),
            ])
            ->assertRedirect(route('relawan.profile.show'))
            ->assertSessionHas('success', 'Profil berhasil diperbarui.');

        $relawan->refresh();
        $this->assertSame('Ayu Pratama', $relawan->display_name);
        $this->assertSame('ayu.updated@educonnect.id', $relawan->email);
        $this->assertSame('Bandung', $relawan->location);
        $this->assertSame('Komunitas Mengajar', $relawan->institution);
        $this->assertSame('Siap mengajar sains.', $relawan->bio);
        $this->assertSame('relawan', $relawan->role->value);
        $this->assertNull($relawan->email_verified_at);
        $this->assertNotNull($relawan->profile_photo_path);
        Storage::disk('public')->assertExists($relawan->profile_photo_path);
    }

    public function test_profile_update_rejects_duplicate_email_and_keeps_saved_values(): void
    {
        $relawan = User::factory()->relawan()->create([
            'display_name' => 'Ayu Pratama',
        ]);
        User::factory()->pelajar()->create([
            'email' => 'taken@educonnect.id',
        ]);

        $this->actingAs($relawan)
            ->from(route('relawan.profile.edit'))
            ->patch(route('relawan.profile.update'), [
                'display_name' => 'Nama Baru',
                'email' => 'taken@educonnect.id',
            ])
            ->assertRedirect(route('relawan.profile.edit'))
            ->assertSessionHasErrors([
                'email' => 'Email sudah digunakan oleh akun lain.',
            ]);

        $this->assertSame('Ayu Pratama', $relawan->fresh()->display_name);
        $this->assertDatabaseMissing('users', ['email' => 'taken@educonnect.id', 'display_name' => 'Nama Baru']);
    }

    public function test_profile_update_requires_a_valid_name_and_email(): void
    {
        $relawan = User::factory()->relawan()->create();

        $this->actingAs($relawan)
            ->from(route('relawan.profile.edit'))
            ->patch(route('relawan.profile.update'), [
                'display_name' => '',
                'email' => 'not-an-email',
            ])
            ->assertRedirect(route('relawan.profile.edit'))
            ->assertSessionHasErrors([
                'display_name' => 'Nama wajib diisi.',
                'email' => 'Email harus berformat valid.',
            ]);
    }
}
