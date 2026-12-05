<?php

namespace Tests\Feature;

use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VolunteerActivityControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_activity_lists_the_signed_in_volunteers_offers_and_related_report_only(): void
    {
        $relawan = User::factory()->relawan()->create();
        $otherRelawan = User::factory()->relawan()->create();
        $report = Report::query()->create([
            'title' => 'Buku untuk perpustakaan desa',
            'category' => 'Perlengkapan',
            'description' => 'Buku bacaan dibutuhkan untuk perpustakaan desa.',
            'location' => 'Kota Jambi',
            'status' => Report::STATUS_MENUNGGU,
        ]);

        $relawan->submittedOffers()->create([
            'report_id' => $report->id,
            'help_type' => 'Donasi buku',
            'offer_description' => 'Saya akan mengirimkan buku bacaan.',
            'offer_status' => 'Diajukan',
        ]);

        $otherRelawan->submittedOffers()->create([
            'help_type' => 'Bimbingan belajar',
            'offer_description' => 'Penawaran milik relawan lain.',
            'offer_status' => 'Diajukan',
        ]);

        $this->actingAs($relawan)
            ->get(route('relawan.activity.index'))
            ->assertOk()
            ->assertSee('Saya akan mengirimkan buku bacaan.')
            ->assertSee('Buku untuk perpustakaan desa')
            ->assertSee('Kota Jambi')
            ->assertSee('Laporan terkait')
            ->assertDontSee('Penawaran milik relawan lain.');
    }
}
