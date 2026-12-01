<?php

namespace Tests\Feature;

use App\Models\AssistanceOffer;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportOfferStatusSyncTest extends TestCase
{
    use RefreshDatabase;

    public function test_accepting_and_completing_an_offer_synchronizes_report_status(): void
    {
        $pelajar = User::factory()->pelajar()->create();
        $relawan = User::factory()->relawan()->create();

        $report = $pelajar->submittedReports()->create([
            'title' => 'Butuh buku latihan UTBK',
            'category' => 'Buku',
            'description' => 'Membutuhkan buku latihan soal UTBK untuk kelompok belajar.',
            'location' => 'Kota Jambi',
            'status' => Report::STATUS_MENUNGGU,
        ]);

        $offer = AssistanceOffer::query()->create([
            'report_id' => $report->id,
            'volunteer_id' => $relawan->id,
            'help_type' => 'Donasi Buku',
            'offer_description' => 'Saya memiliki 10 buku latihan UTBK siap disalurkan.',
            'offer_status' => AssistanceOffer::STATUS_DIAJUKAN,
        ]);

        // Pelajar menerima & memproses penawaran -> status laporan otomatis menjadi "Dalam Proses"
        $this->actingAs($pelajar)
            ->from(route('reports.show', $report))
            ->patch(route('assistance-offers.update-status', $offer), [
                'offer_status' => AssistanceOffer::STATUS_DALAM_PROSES,
            ])
            ->assertRedirect(route('reports.show', $report))
            ->assertSessionHas('success');

        $this->assertSame(AssistanceOffer::STATUS_DALAM_PROSES, $offer->fresh()->offer_status);
        $this->assertSame(Report::STATUS_DALAM_PROSES, $report->fresh()->status);

        // Relawan menandai bantuan selesai -> status laporan otomatis menjadi "Selesai"
        $this->actingAs($relawan)
            ->from(route('assistance-offers.index'))
            ->patch(route('assistance-offers.update-status', $offer), [
                'offer_status' => AssistanceOffer::STATUS_SELESAI,
            ])
            ->assertRedirect(route('assistance-offers.index'))
            ->assertSessionHas('success');

        $this->assertSame(AssistanceOffer::STATUS_SELESAI, $offer->fresh()->offer_status);
        $this->assertSame(Report::STATUS_SELESAI, $report->fresh()->status);

        $this->actingAs($pelajar)
            ->get(route('reports.show', $report))
            ->assertOk()
            ->assertSee('Donasi Buku')
            ->assertSee('Selesai');
    }

    public function test_cancelling_the_only_in_progress_offer_reverts_report_back_to_waiting(): void
    {
        $pelajar = User::factory()->pelajar()->create();
        $relawan = User::factory()->relawan()->create();

        $report = $pelajar->submittedReports()->create([
            'title' => 'Pendampingan belajar bahasa Inggris',
            'category' => 'Bimbingan Belajar',
            'description' => 'Membutuhkan relawan pengajar bahasa Inggris akhir pekan.',
            'location' => 'Muaro Jambi',
            'status' => Report::STATUS_DALAM_PROSES,
        ]);

        $offer = AssistanceOffer::query()->create([
            'report_id' => $report->id,
            'volunteer_id' => $relawan->id,
            'help_type' => 'Bimbingan Belajar',
            'offer_description' => 'Siap mengajar setiap hari Sabtu pagi.',
            'offer_status' => AssistanceOffer::STATUS_DALAM_PROSES,
        ]);

        $this->actingAs($relawan)
            ->from(route('assistance-offers.index'))
            ->patch(route('assistance-offers.update-status', $offer), [
                'offer_status' => AssistanceOffer::STATUS_DIBATALKAN,
            ])
            ->assertRedirect(route('assistance-offers.index'))
            ->assertSessionHas('success');

        $this->assertSame(AssistanceOffer::STATUS_DIBATALKAN, $offer->fresh()->offer_status);
        $this->assertSame(Report::STATUS_MENUNGGU, $report->fresh()->status);
    }

    public function test_unauthorized_users_cannot_update_offer_status(): void
    {
        $pelajarOwner = User::factory()->pelajar()->create();
        $otherPelajar = User::factory()->pelajar()->create();
        $relawan = User::factory()->relawan()->create();

        $report = $pelajarOwner->submittedReports()->create([
            'title' => 'Akses internet ruang belajar',
            'category' => 'Internet',
            'description' => 'Membutuhkan bantuan kuota internet untuk belajar bersama.',
            'location' => 'Kota Jambi',
            'status' => Report::STATUS_MENUNGGU,
        ]);

        $offer = AssistanceOffer::query()->create([
            'report_id' => $report->id,
            'volunteer_id' => $relawan->id,
            'help_type' => 'Kuota Internet',
            'offer_description' => 'Siap membantu pengadaan paket data bulanan.',
            'offer_status' => AssistanceOffer::STATUS_DIAJUKAN,
        ]);

        $this->actingAs($otherPelajar)
            ->patch(route('assistance-offers.update-status', $offer), [
                'offer_status' => AssistanceOffer::STATUS_DALAM_PROSES,
            ])
            ->assertForbidden();

        $this->assertSame(AssistanceOffer::STATUS_DIAJUKAN, $offer->fresh()->offer_status);
    }

    public function test_admin_rejecting_report_also_rejects_pending_offers(): void
    {
        $admin = User::factory()->admin()->create();
        $pelajar = User::factory()->pelajar()->create();
        $relawan = User::factory()->relawan()->create();

        $report = $pelajar->submittedReports()->create([
            'title' => 'Laporan duplikat',
            'category' => 'Lainnya',
            'description' => 'Laporan ini merupakan duplikat dari laporan sebelumnya.',
            'location' => 'Kota Jambi',
            'status' => Report::STATUS_MENUNGGU,
        ]);

        $offer = AssistanceOffer::query()->create([
            'report_id' => $report->id,
            'volunteer_id' => $relawan->id,
            'help_type' => 'Alat Tulis',
            'offer_description' => 'Siap menyumbangkan paket alat tulis.',
            'offer_status' => AssistanceOffer::STATUS_DIAJUKAN,
        ]);

        $this->actingAs($admin)
            ->patch(route('reports.update-status', $report), [
                'status' => Report::STATUS_DITOLAK,
            ])
            ->assertRedirect(route('reports.show', $report))
            ->assertSessionHas('success');

        $this->assertSame(Report::STATUS_DITOLAK, $report->fresh()->status);
        $this->assertSame(AssistanceOffer::STATUS_DITOLAK, $offer->fresh()->offer_status);
    }
}
