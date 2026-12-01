<?php

namespace Tests\Feature;

use App\Models\AssistanceOffer;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AssistanceOfferTest extends TestCase
{
    use RefreshDatabase;

    public function test_relawan_can_submit_an_offer_and_view_their_offer_history(): void
    {
        $relawan = User::factory()->relawan()->create();
        $report = $this->createReport();

        $this->actingAs($relawan)
            ->get(route('reports.show', $report))
            ->assertOk()
            ->assertSee('Tawarkan Bantuan');

        $this->get(route('reports.offers.create', $report))
            ->assertOk()
            ->assertSee('name="help_type"', false)
            ->assertSee('name="offer_description"', false)
            ->assertSee('name="supporting_info"', false);

        $this->post(route('reports.offers.store', $report), [
            'help_type' => 'Bimbingan matematika',
            'offer_description' => 'Saya siap mendampingi belajar setiap akhir pekan.',
            'supporting_info' => 'Tersedia setiap hari Sabtu.',
        ])
            ->assertRedirect(route('reports.show', $report))
            ->assertSessionHas('success', 'Penawaran bantuan berhasil dikirim.');

        $offer = AssistanceOffer::query()->firstOrFail();
        $this->assertSame($report->id, $offer->report_id);
        $this->assertSame($relawan->id, $offer->volunteer_id);
        $this->assertSame('Diajukan', $offer->offer_status);
        $this->assertTrue($offer->report->is($report));
        $this->assertTrue($offer->volunteer->is($relawan));

        $this->get(route('assistance-offers.index'))
            ->assertOk()
            ->assertSee('Penawaran Saya')
            ->assertSee('Bimbingan matematika')
            ->assertSee($report->title);

        $this->get(route('reports.show', $report))
            ->assertOk()
            ->assertSee('Penawaran Anda sudah dikirim')
            ->assertDontSee('Tawarkan Bantuan');
    }

    public function test_relawan_cannot_submit_a_second_active_offer_for_the_same_report(): void
    {
        $relawan = User::factory()->relawan()->create();
        $report = $this->createReport();

        $this->actingAs($relawan)->post(route('reports.offers.store', $report), [
            'help_type' => 'Buku pelajaran',
            'offer_description' => 'Saya dapat menyediakan buku pelajaran baru.',
        ])->assertRedirect(route('reports.show', $report));

        $this->post(route('reports.offers.store', $report), [
            'help_type' => 'Alat tulis',
            'offer_description' => 'Saya juga dapat memberikan alat tulis.',
        ])
            ->assertRedirect(route('reports.show', $report))
            ->assertSessionHas('error', 'Anda masih memiliki penawaran aktif untuk laporan ini.');

        $this->assertDatabaseCount('assistance_offers', 1);
    }

    public function test_only_relawan_can_access_offer_routes(): void
    {
        $report = $this->createReport();
        $offerData = [
            'help_type' => 'Buku',
            'offer_description' => 'Saya siap menyediakan buku pelajaran.',
        ];

        $this->get(route('reports.offers.create', $report))
            ->assertRedirect(route('login'));
        $this->post(route('reports.offers.store', $report), $offerData)
            ->assertRedirect(route('login'));

        $this->actingAs(User::factory()->pelajar()->create())
            ->get(route('reports.offers.create', $report))
            ->assertForbidden();

        $this->actingAs(User::factory()->admin()->create())
            ->post(route('reports.offers.store', $report), $offerData)
            ->assertForbidden();

        $this->assertDatabaseCount('assistance_offers', 0);
    }

    public function test_offer_form_validates_required_fields(): void
    {
        $report = $this->createReport();

        $this->actingAs(User::factory()->relawan()->create())
            ->from(route('reports.offers.create', $report))
            ->post(route('reports.offers.store', $report), [
                'help_type' => '',
                'offer_description' => 'Singkat',
            ])
            ->assertRedirect(route('reports.offers.create', $report))
            ->assertSessionHasErrors([
                'help_type' => 'Jenis bantuan wajib dipilih atau diisi.',
                'offer_description' => 'Deskripsi bantuan minimal 10 karakter.',
            ]);

        $this->assertDatabaseCount('assistance_offers', 0);
    }

    public function test_completed_and_rejected_reports_cannot_receive_offers(): void
    {
        $relawan = User::factory()->relawan()->create();

        foreach (['Selesai', 'Ditolak'] as $status) {
            $report = $this->createReport(['status' => $status]);

            $this->actingAs($relawan)
                ->get(route('reports.show', $report))
                ->assertOk()
                ->assertDontSee('Tawarkan Bantuan');

            $this->post(route('reports.offers.store', $report), [
                'help_type' => 'Buku',
                'offer_description' => 'Saya siap menyediakan buku pelajaran.',
            ])
                ->assertRedirect(route('reports.show', $report))
                ->assertSessionHas('error', 'Laporan ini tidak lagi membutuhkan bantuan.');
        }

        $this->assertDatabaseCount('assistance_offers', 0);
    }

    public function test_an_inactive_previous_offer_does_not_prevent_a_new_offer(): void
    {
        $relawan = User::factory()->relawan()->create();
        $report = $this->createReport();

        AssistanceOffer::query()->create([
            'report_id' => $report->id,
            'volunteer_id' => $relawan->id,
            'help_type' => 'Buku',
            'offer_description' => 'Penawaran lama yang sudah ditolak.',
            'offer_status' => 'Ditolak',
        ]);

        $this->actingAs($relawan)
            ->post(route('reports.offers.store', $report), [
                'help_type' => 'Bimbingan belajar',
                'offer_description' => 'Saya siap membantu belajar setiap minggu.',
            ])
            ->assertRedirect(route('reports.show', $report))
            ->assertSessionHas('success');

        $this->assertDatabaseCount('assistance_offers', 2);
    }

    public function test_relawan_can_submit_a_standalone_offer_and_other_roles_can_accept_it(): void
    {
        $relawan = User::factory()->relawan()->create();
        $pelajar = User::factory()->pelajar()->create();

        $this->actingAs($relawan)
            ->get(route('assistance-offers.index'))
            ->assertOk()
            ->assertSee('Tawarkan Bantuan Baru')
            ->assertDontSee('Status Bantuan:')
            ->assertDontSee('Status Laporan:');

        $this->post(route('assistance-offers.store'), [
            'title' => 'Bimbingan Matematika Gratis Akhir Pekan',
            'help_type' => 'Bimbingan Belajar',
            'location' => 'Telanaipura, Kota Jambi',
            'offer_description' => 'Saya siap membimbing pelajar SMA setiap hari Sabtu pagi secara gratis.',
            'supporting_info' => 'Lokasi fleksibel di perpustakaan daerah.',
        ])
            ->assertRedirect(route('assistance-offers.index'))
            ->assertSessionHas('success');

        $offer = AssistanceOffer::query()->whereNull('report_id')->firstOrFail();

        $this->assertNull($offer->report_id);
        $this->assertNull($offer->need_id);
        $this->assertSame('Bimbingan Matematika Gratis Akhir Pekan', $offer->title);
        $this->assertSame('Telanaipura, Kota Jambi', $offer->location);
        $this->assertSame(AssistanceOffer::STATUS_DIAJUKAN, $offer->offer_status);

        // Role lain (Pelajar) melihat dan menerima bantuan mandiri
        $this->actingAs($pelajar)
            ->get(route('assistance-offers.public'))
            ->assertOk()
            ->assertSee('Bimbingan Matematika Gratis Akhir Pekan')
            ->assertSee('Terima Bantuan');

        $this->actingAs($pelajar)
            ->from(route('assistance-offers.public'))
            ->post(route('assistance-offers.accept', $offer))
            ->assertRedirect(route('assistance-offers.public'))
            ->assertSessionHas('success');

        $offer->refresh();
        $this->assertSame($pelajar->id, $offer->recipient_id);
        $this->assertSame(AssistanceOffer::STATUS_DALAM_PROSES, $offer->offer_status);

        // Role lain tidak dapat menerima ulang penawaran yang sudah diterima
        $this->actingAs(User::factory()->pengelola()->create())
            ->from(route('assistance-offers.public'))
            ->post(route('assistance-offers.accept', $offer))
            ->assertRedirect(route('assistance-offers.public'))
            ->assertSessionHas('error');

        // Pelajar penerima dapat menandai bantuan selesai
        $this->actingAs($pelajar)
            ->from(route('assistance-offers.public'))
            ->patch(route('assistance-offers.update-status', $offer), [
                'offer_status' => AssistanceOffer::STATUS_SELESAI,
            ])
            ->assertRedirect(route('assistance-offers.public'))
            ->assertSessionHas('success');

        $this->assertSame(AssistanceOffer::STATUS_SELESAI, $offer->fresh()->offer_status);

        // Pelajar tidak boleh mempublikasikan penawaran relawan
        $this->actingAs($pelajar)
            ->post(route('assistance-offers.store'), [
                'title' => 'Tidak diizinkan',
                'help_type' => 'Buku',
                'location' => 'Kota Jambi',
                'offer_description' => 'Mencoba akses tanpa role relawan.',
            ])
            ->assertForbidden();
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function createReport(array $attributes = []): Report
    {
        return Report::query()->create(array_merge([
            'title' => 'Bantuan buku untuk siswa',
            'category' => 'Perlengkapan',
            'description' => 'Siswa membutuhkan buku pelajaran tambahan.',
            'location' => 'Yogyakarta',
            'status' => 'Menunggu',
        ], $attributes));
    }
}
