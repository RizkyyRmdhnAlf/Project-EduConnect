<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\AssistanceOffer;
use App\Models\AuditLog;
use App\Models\LearningLocation;
use App\Models\Report;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Throwable;

class DashboardController extends Controller
{
    /**
     * Display the role-aware dashboard overview.
     */
    public function index(Request $request): View|RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        $role = $user->role instanceof UserRole ? $user->role : UserRole::from((string) $user->role);

        if ($role === UserRole::Pengelola && ! $request->routeIs('dashboard.pelajar', 'dashboard.relawan')) {
            return redirect()->route('dashboard.pengelola');
        }

        if ($role === UserRole::Admin && ! $request->routeIs('dashboard.pelajar', 'dashboard.relawan')) {
            return redirect()->route('dashboard.admin');
        }

        if ($role === UserRole::Pelajar || $request->routeIs('dashboard.pelajar')) {
            return $this->renderStudentDashboard($user);
        }

        $stats = [
            'locations_count' => 0,
            'needs_count' => 0,
            'offers_count' => 0,
            'users_count' => 0,
            'audit_logs_count' => 0,
        ];

        try {
            $stats['locations_count'] = LearningLocation::query()->count();
            $stats['needs_count'] = $role === UserRole::Relawan
                ? Report::query()->whereIn('status', [Report::STATUS_MENUNGGU, Report::STATUS_DALAM_PROSES])->count()
                : Report::query()->count();
            $stats['offers_count'] = $role === UserRole::Relawan
                ? $user->submittedOffers()->count()
                : AssistanceOffer::query()->count();
            $stats['users_count'] = User::query()->count();
            $stats['audit_logs_count'] = AuditLog::query()->count();
        } catch (Throwable) {
            // Keep zero defaults if tables are not yet migrated.
        }

        if ($role === UserRole::Relawan) {
            return view('dashboard.volunteer', [
                'user' => $user,
                'stats' => $stats,
            ]);
        }

        return view('dashboard.index', [
            'user' => $user,
            'role' => $role,
            'stats' => $stats,
            'menuItems' => $this->getMenuForRole($role),
        ]);
    }

    /**
     * Build data and render the dedicated Student (Pelajar) dashboard.
     */
    private function renderStudentDashboard(User $user): View
    {
        $studentStats = [
            'my_reports_total' => 0,
            'my_reports_processing' => 0,
            'my_reports_completed' => 0,
            'open_offers_count' => 0,
            'locations_count' => 0,
        ];

        $myReports = collect();
        $openOffers = collect();
        $recommendedLocations = collect();

        try {
            $reportsQuery = $user->submittedReports();

            $studentStats['my_reports_total'] = (clone $reportsQuery)->count();
            $studentStats['my_reports_processing'] = (clone $reportsQuery)
                ->where('status', Report::STATUS_DALAM_PROSES)
                ->count();
            $studentStats['my_reports_completed'] = (clone $reportsQuery)
                ->where('status', Report::STATUS_SELESAI)
                ->count();

            $myReports = $user->submittedReports()
                ->withCount('assistanceOffers')
                ->latest()
                ->take(5)
                ->get();

            $openOffersQuery = AssistanceOffer::query()
                ->whereNull('report_id')
                ->whereNull('need_id')
                ->where('offer_status', AssistanceOffer::STATUS_DIAJUKAN)
                ->whereNull('recipient_id');

            $studentStats['open_offers_count'] = (clone $openOffersQuery)->count();

            $openOffers = $openOffersQuery
                ->with('volunteer')
                ->latest()
                ->take(3)
                ->get();

            $studentStats['locations_count'] = LearningLocation::query()
                ->where('publication_status', 'Terverifikasi')
                ->count();

            $recommendedLocations = LearningLocation::query()
                ->where('publication_status', 'Terverifikasi')
                ->latest()
                ->take(3)
                ->get();
        } catch (Throwable) {
            // Keep safe empty collections and zero counts if tables are unavailable.
        }

        return view('dashboard.student', [
            'user' => $user,
            'studentStats' => $studentStats,
            'myReports' => $myReports,
            'openOffers' => $openOffers,
            'recommendedLocations' => $recommendedLocations,
        ]);
    }

    /**
     * Get the sidebar navigation items according to the user's role.
     *
     * @return list<array{label: string, href: string, badge: ?string, active: bool}>
     */
    private function getMenuForRole(UserRole $role): array
    {
        return match ($role) {
            UserRole::Pelajar => [
                ['label' => 'Ringkasan', 'href' => route('dashboard.pelajar'), 'badge' => null, 'active' => true],
                ['label' => 'Tempat Belajar', 'href' => route('learning-places.index'), 'badge' => null, 'active' => false],
                ['label' => 'Ajukan Kebutuhan', 'href' => route('reports.create'), 'badge' => null, 'active' => false],
                ['label' => 'Laporan & Status', 'href' => route('reports.index'), 'badge' => null, 'active' => false],
                ['label' => 'Penawaran Bantuan', 'href' => route('assistance-offers.public'), 'badge' => null, 'active' => false],
            ],
            UserRole::Relawan => [
                ['label' => 'Ringkasan', 'href' => route('dashboard.relawan'), 'badge' => null, 'active' => true],
                ['label' => 'Kebutuhan Tersedia', 'href' => route('relawan.needs.index'), 'badge' => null, 'active' => false],
                ['label' => 'Penawaran', 'href' => route('assistance-offers.index'), 'badge' => null, 'active' => false],
                ['label' => 'Aktivitas', 'href' => route('relawan.activity.index'), 'badge' => null, 'active' => false],
                ['label' => 'Profil', 'href' => route('relawan.profile.show'), 'badge' => null, 'active' => false],
            ],
            UserRole::Pengelola => [
                ['label' => 'Ringkasan', 'href' => route('dashboard'), 'badge' => null, 'active' => true],
                ['label' => 'Tempat Belajar Saya', 'href' => route('learning-places.index'), 'badge' => null, 'active' => false],
                ['label' => 'Tambah Tempat', 'href' => route('dashboard.pengelola'), 'badge' => null, 'active' => false],
                ['label' => 'Status Verifikasi', 'href' => route('dashboard.pengelola'), 'badge' => 'Terverifikasi', 'active' => false],
                ['label' => 'Laporan Masuk', 'href' => route('reports.index'), 'badge' => null, 'active' => false],
                ['label' => 'Profil', 'href' => route('dashboard'), 'badge' => null, 'active' => false],
            ],
            UserRole::Admin => [
                ['label' => 'Ringkasan', 'href' => route('dashboard'), 'badge' => null, 'active' => true],
                ['label' => 'Verifikasi Tempat', 'href' => route('learning-places.index'), 'badge' => 'Admin', 'active' => false],
                ['label' => 'Manajemen Pengguna', 'href' => route('dashboard.admin'), 'badge' => null, 'active' => false],
                ['label' => 'Moderasi Konten', 'href' => route('dashboard.admin'), 'badge' => null, 'active' => false],
                ['label' => 'Laporan Kebutuhan', 'href' => route('reports.index'), 'badge' => null, 'active' => false],
                ['label' => 'Audit Log', 'href' => route('dashboard.admin'), 'badge' => null, 'active' => false],
            ],
        };
    }
}
