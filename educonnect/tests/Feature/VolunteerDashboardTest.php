<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VolunteerDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_relawan_can_open_each_dashboard_page_and_see_consistent_navigation(): void
    {
        $relawan = User::factory()->relawan()->create();

        $this->actingAs($relawan)
            ->get(route('dashboard.relawan'))
            ->assertOk()
            ->assertSee('Ringkasan')
            ->assertSee('Kebutuhan Tersedia')
            ->assertSee('Penawaran')
            ->assertSee('Aktivitas')
            ->assertSee('Profil')
            ->assertSee(route('dashboard.relawan'), false)
            ->assertSee(route('relawan.needs.index'), false)
            ->assertSee(route('assistance-offers.index'), false)
            ->assertSee(route('relawan.activity.index'), false)
            ->assertSee(route('relawan.profile.show'), false);

        foreach ([
            'relawan.needs.index',
            'assistance-offers.index',
            'relawan.activity.index',
            'relawan.profile.show',
            'relawan.profile.edit',
        ] as $routeName) {
            $this->get(route($routeName))->assertOk();
        }
    }

    public function test_guest_and_non_relawan_cannot_access_relawan_pages(): void
    {
        $this->get(route('relawan.activity.index'))
            ->assertRedirect(route('login'));

        $this->actingAs(User::factory()->pelajar()->create())
            ->get(route('relawan.profile.show'))
            ->assertForbidden();

        $this->actingAs(User::factory()->admin()->create())
            ->get(route('relawan.needs.index'))
            ->assertForbidden();
    }
}
