<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\AssistanceOffer;
use App\Models\AuditLog;
use App\Models\LearningLocation;
use App\Models\LearningNeed;
use App\Models\Report;
use App\Models\User;
use App\Models\Verification;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AdminDashboardController extends Controller
{
    /**
     * Display the administrator summary and platform reports.
     */
    public function index(): View
    {
        $roleTotals = User::query()
            ->selectRaw('role, COUNT(*) as total')
            ->groupBy('role')
            ->pluck('total', 'role');
        $userRoleCounts = collect(UserRole::cases())
            ->mapWithKeys(static fn (UserRole $role): array => [
                $role->value => (int) $roleTotals->get($role->value, 0),
            ])
            ->all();

        $reportStatusLabels = [
            Report::STATUS_MENUNGGU => 'Menunggu',
            Report::STATUS_DALAM_PROSES => 'Dalam Proses',
            Report::STATUS_SELESAI => 'Selesai',
            Report::STATUS_DITOLAK => 'Ditolak',
        ];
        $reportStatusTotals = Report::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');
        $reportStatusCounts = collect($reportStatusLabels)
            ->mapWithKeys(static fn (string $label, string $status): array => [
                $status => (int) $reportStatusTotals->get($status, 0),
            ])
            ->all();

        $stats = [
            'locations_count' => LearningLocation::query()->count(),
            'pending_locations_count' => LearningLocation::query()->where('publication_status', 'Menunggu')->count(),
            'users_count' => User::query()->count(),
            'active_users_count' => User::query()->where('account_status', User::ACCOUNT_STATUS_ACTIVE)->count(),
            'pending_managers_count' => User::query()
                ->where('role', UserRole::Pengelola->value)
                ->where('account_status', User::ACCOUNT_STATUS_PENDING_VERIFICATION)
                ->count(),
            'needs_count' => LearningNeed::query()->count(),
            'pending_needs_count' => LearningNeed::query()->where('need_status', 'Diajukan')->count(),
            'offers_count' => AssistanceOffer::query()->count(),
            'pending_offers_count' => AssistanceOffer::query()
                ->whereIn('offer_status', [AssistanceOffer::STATUS_DIAJUKAN, AssistanceOffer::STATUS_DALAM_PROSES])
                ->count(),
            'reports_count' => Report::query()->count(),
            'pending_reports_count' => $reportStatusCounts[Report::STATUS_MENUNGGU],
        ];

        $pendingManagerAccountsUrl = route('admin.accounts.index', [
            'role' => UserRole::Pengelola->value,
            'account_status' => User::ACCOUNT_STATUS_PENDING_VERIFICATION,
        ]);
        $importantNotifications = collect([
            [
                'title' => 'Akun Pengelola menunggu verifikasi',
                'count' => $stats['pending_managers_count'],
                'url' => $pendingManagerAccountsUrl,
                'action' => 'Tinjau akun',
            ],
            [
                'title' => 'Tempat belajar menunggu verifikasi',
                'count' => $stats['pending_locations_count'],
                'url' => route('admin.locations.index'),
                'action' => 'Tinjau tempat',
            ],
            [
                'title' => 'Laporan pendidikan menunggu',
                'count' => $stats['pending_reports_count'],
                'url' => route('reports.index', ['status' => Report::STATUS_MENUNGGU]),
                'action' => 'Tinjau laporan',
            ],
            [
                'title' => 'Laporan kebutuhan menunggu moderasi',
                'count' => $stats['pending_needs_count'],
                'url' => route('admin.needs.index'),
                'action' => 'Tinjau kebutuhan',
            ],
            [
                'title' => 'Tawaran bantuan perlu tindak lanjut',
                'count' => $stats['pending_offers_count'],
                'url' => route('admin.offers.index'),
                'action' => 'Tinjau tawaran',
            ],
        ])->filter(static fn (array $notification): bool => $notification['count'] > 0)->values();

        $managerPendingAccounts = User::query()
            ->where('role', UserRole::Pengelola->value)
            ->where('account_status', User::ACCOUNT_STATUS_PENDING_VERIFICATION)
            ->latest()
            ->take(5)
            ->get(['id', 'display_name', 'email', 'institution', 'created_at']);

        $activityActionLabels = [
            'user_login' => 'Masuk ke dashboard',
            'verify_location' => 'Menyetujui tempat belajar',
            'reject_location' => 'Menolak verifikasi tempat belajar',
            'admin_create_user' => 'Membuat akun pengguna',
            'admin_update_user' => 'Memperbarui akun pengguna',
            'admin_delete_user' => 'Menghapus akun pengguna',
            'admin_update_need_status' => 'Memperbarui status laporan kebutuhan',
            'admin_update_offer_status' => 'Memperbarui status tawaran bantuan',
            'update_report_status' => 'Memperbarui status laporan',
        ];
        $adminActivities = AuditLog::query()
            ->whereHas('actor', static fn (Builder $query): Builder => $query->where('role', UserRole::Admin->value))
            ->with('actor:id,display_name')
            ->latest()
            ->take(8)
            ->get()
            ->map(static function (AuditLog $activity) use ($activityActionLabels): array {
                return [
                    'actor' => $activity->actor?->display_name ?? 'Administrator',
                    'action' => $activityActionLabels[$activity->action] ?? Str::headline($activity->action),
                    'created_at' => $activity->created_at,
                ];
            });

        $today = now();
        $activityTotals = AuditLog::query()
            ->whereBetween('created_at', [$today->copy()->subDays(6)->startOfDay(), $today->copy()->endOfDay()])
            ->selectRaw('DATE(created_at) as activity_date, COUNT(*) as total')
            ->groupBy('activity_date')
            ->pluck('total', 'activity_date');
        $maxActivityTotal = max(1, (int) $activityTotals->max());
        $activityChart = collect(range(6, 0))
            ->map(static function (int $daysAgo) use ($today, $activityTotals, $maxActivityTotal): array {
                $date = $today->copy()->subDays($daysAgo)->startOfDay();
                $total = (int) $activityTotals->get($date->toDateString(), 0);

                return [
                    'date' => $date->toDateString(),
                    'label' => $date->format('d/m'),
                    'total' => $total,
                    'height' => $total === 0 ? 2 : max(8, (int) round(($total / $maxActivityTotal) * 100)),
                ];
            })
            ->all();

        return view('dashboard.admin', [
            'currentPage' => 'summary',
            'title' => 'Ringkasan',
            'stats' => $stats,
            'userRoleCounts' => $userRoleCounts,
            'reportStatusLabels' => $reportStatusLabels,
            'reportStatusCounts' => $reportStatusCounts,
            'importantNotifications' => $importantNotifications,
            'pendingManagerAccountsUrl' => $pendingManagerAccountsUrl,
            'managerPendingAccounts' => $managerPendingAccounts,
            'adminActivities' => $adminActivities,
            'activityChart' => $activityChart,
            'activityTotal' => array_sum(array_column($activityChart, 'total')),
            'roles' => UserRole::cases(),
        ]);
    }

    /**
     * Display learning locations for verification.
     */
    public function locations(Request $request): View
    {
        $filters = $request->validate([
            'location_search' => ['nullable', 'string', 'max:100'],
            'location_status' => ['nullable', Rule::in(['Menunggu', 'Terverifikasi', 'Ditolak', 'Semua'])],
        ]);
        $locationSearch = trim($filters['location_search'] ?? '');
        $locationStatus = $filters['location_status'] ?? 'Menunggu';
        $locationsQuery = LearningLocation::query()->with('owner');

        if ($locationStatus !== 'Semua') {
            $locationsQuery->where('publication_status', $locationStatus);
        }

        if ($locationSearch !== '') {
            $locationsQuery->where(function (Builder $query) use ($locationSearch): void {
                $query->where('name', 'like', "%{$locationSearch}%")
                    ->orWhere('category', 'like', "%{$locationSearch}%")
                    ->orWhere('location', 'like', "%{$locationSearch}%")
                    ->orWhere('public_address', 'like', "%{$locationSearch}%")
                    ->orWhereHas('owner', function (Builder $ownerQuery) use ($locationSearch): void {
                        $ownerQuery->where('display_name', 'like', "%{$locationSearch}%")
                            ->orWhere('email', 'like', "%{$locationSearch}%");
                    });
            });
        }

        return view('dashboard.admin', [
            'currentPage' => 'locations',
            'title' => 'Verifikasi tempat belajar',
            'pendingLocationsCount' => LearningLocation::query()
                ->where('publication_status', 'Menunggu')
                ->count(),
            'locations' => $locationsQuery
                ->latest()
                ->paginate(10, ['*'], 'tempat')
                ->withQueryString(),
            'locationFilters' => [
                'search' => $locationSearch,
                'status' => $locationStatus,
            ],
        ]);
    }

    /**
     * Display and filter user accounts.
     */
    public function accounts(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'role' => ['nullable', Rule::in(array_map(
                static fn (UserRole $role): string => $role->value,
                UserRole::cases()
            ))],
            'account_status' => ['nullable', Rule::in([
                User::ACCOUNT_STATUS_ACTIVE,
                User::ACCOUNT_STATUS_PENDING_VERIFICATION,
                'suspended',
            ])],
        ]);

        $accountSearch = trim($filters['search'] ?? '');
        $accountsQuery = User::query();

        if ($accountSearch !== '') {
            $accountsQuery->where(function (Builder $query) use ($accountSearch): void {
                $query->where('display_name', 'like', "%{$accountSearch}%")
                    ->orWhere('email', 'like', "%{$accountSearch}%");
            });
        }

        if (! empty($filters['role'])) {
            $accountsQuery->where('role', $filters['role']);
        }

        if (! empty($filters['account_status'])) {
            $accountsQuery->where('account_status', $filters['account_status']);
        }

        return view('dashboard.admin', [
            'currentPage' => 'accounts',
            'title' => 'Manajemen akun',
            'accounts' => $accountsQuery
                ->orderBy('display_name')
                ->paginate(8, ['*'], 'akun')
                ->withQueryString(),
            'accountFilters' => [
                'search' => $accountSearch,
                'role' => $filters['role'] ?? '',
                'account_status' => $filters['account_status'] ?? '',
            ],
            'roles' => UserRole::cases(),
        ]);
    }

    /**
     * Display learning need reports for moderation.
     */
    public function needs(): View
    {
        return view('dashboard.admin', [
            'currentPage' => 'needs',
            'title' => 'Laporan kebutuhan',
            'needs' => LearningNeed::query()
                ->with(['reporter', 'assistanceOffers.volunteer'])
                ->latest()
                ->paginate(6, ['*'], 'kebutuhan')
                ->withQueryString(),
        ]);
    }

    /**
     * Display assistance offers for follow-up.
     */
    public function offers(): View
    {
        return view('dashboard.admin', [
            'currentPage' => 'offers',
            'title' => 'Tawaran bantuan',
            'offers' => AssistanceOffer::query()
                ->with(['need', 'volunteer'])
                ->latest()
                ->paginate(6, ['*'], 'bantuan')
                ->withQueryString(),
        ]);
    }

    /**
     * Record an administrator's verification decision for a learning location.
     */
    public function verifyLocation(Request $request, LearningLocation $learningLocation): RedirectResponse
    {
        $validated = $request->validate([
            'decision' => ['required', Rule::in(['Terverifikasi', 'Ditolak'])],
            'reason' => ['nullable', 'required_if:decision,Ditolak', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($request, $learningLocation, $validated): void {
            $location = LearningLocation::query()
                ->lockForUpdate()
                ->findOrFail($learningLocation->id);

            if ($location->publication_status !== 'Menunggu') {
                throw ValidationException::withMessages([
                    'decision' => 'Pengajuan tempat belajar ini sudah diproses.',
                ]);
            }

            $location->update(['publication_status' => $validated['decision']]);

            $owner = $location->owner;
            if ($validated['decision'] === 'Terverifikasi' && $owner?->isPendingVerification()) {
                $owner->update(['account_status' => User::ACCOUNT_STATUS_ACTIVE]);
            }

            Verification::query()->create([
                'target_type' => 'learning_location',
                'target_id' => $location->id,
                'admin_id' => $request->user()->id,
                'decision' => $validated['decision'],
                'reason' => $validated['reason'] ?? null,
                'verified_at' => now(),
            ]);

            AuditLog::query()->create([
                'actor_id' => $request->user()->id,
                'action' => $validated['decision'] === 'Terverifikasi' ? 'verify_location' : 'reject_location',
                'target_type' => 'learning_location',
                'target_id' => $location->id,
            ]);
        });

        return redirect()->to(route('admin.locations.index'))
            ->with('status', 'Keputusan verifikasi tempat belajar berhasil disimpan.');
    }

    /**
     * Create an account on behalf of the administrator.
     */
    public function storeAccount(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'display_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(array_map(static fn (UserRole $role): string => $role->value, UserRole::cases()))],
            'account_status' => ['required', Rule::in(['active', 'suspended'])],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        DB::transaction(function () use ($request, $validated): void {
            $account = User::query()->create([
                'display_name' => $validated['display_name'],
                'email' => $validated['email'],
                'role' => $validated['role'],
                'account_status' => $validated['account_status'],
                'password_hash' => $validated['password'],
            ]);

            AuditLog::query()->create([
                'actor_id' => $request->user()->id,
                'action' => 'admin_create_user',
                'target_type' => 'user',
                'target_id' => $account->id,
            ]);
        });

        return redirect()->to(route('admin.accounts.index'))
            ->with('status', 'Akun baru berhasil dibuat.');
    }

    /**
     * Show the account edit form.
     */
    public function editAccount(User $account): View
    {
        return view('dashboard.admin-account-edit', [
            'account' => $account,
            'roles' => UserRole::cases(),
        ]);
    }

    /**
     * Update an account's profile, role, status, or password.
     */
    public function updateAccount(Request $request, User $account): RedirectResponse
    {
        $validated = $request->validate([
            'display_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($account->id)],
            'role' => ['required', Rule::in(array_map(static fn (UserRole $role): string => $role->value, UserRole::cases()))],
            'account_status' => ['required', Rule::in(['active', 'suspended'])],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if ($request->user()->is($account) && $validated['account_status'] !== 'active') {
            return back()->withErrors([
                'account_status' => 'Anda tidak dapat menonaktifkan akun yang sedang digunakan.',
            ])->withInput();
        }

        if ($request->user()->is($account) && $validated['role'] !== UserRole::Admin->value) {
            return back()->withErrors([
                'role' => 'Anda tidak dapat mengubah peran akun administrator yang sedang digunakan.',
            ])->withInput();
        }

        DB::transaction(function () use ($request, $account, $validated): void {
            $account->fill([
                'display_name' => $validated['display_name'],
                'email' => $validated['email'],
                'role' => $validated['role'],
                'account_status' => $validated['account_status'],
            ]);

            if (($validated['password'] ?? '') !== '') {
                $account->password_hash = $validated['password'];
            }

            $account->save();

            AuditLog::query()->create([
                'actor_id' => $request->user()->id,
                'action' => 'admin_update_user',
                'target_type' => 'user',
                'target_id' => $account->id,
            ]);
        });

        return redirect()->to(route('admin.accounts.index'))
            ->with('status', 'Perubahan akun berhasil disimpan.');
    }

    /**
     * Delete an account, except for the administrator's own account.
     */
    public function deleteAccount(Request $request, User $account): RedirectResponse
    {
        if ($request->user()->is($account)) {
            return redirect()->to(route('admin.accounts.index'))
                ->withErrors(['account' => 'Anda tidak dapat menghapus akun yang sedang digunakan.']);
        }

        DB::transaction(function () use ($request, $account): void {
            AuditLog::query()->create([
                'actor_id' => $request->user()->id,
                'action' => 'admin_delete_user',
                'target_type' => 'user',
                'target_id' => $account->id,
            ]);

            $account->delete();
        });

        return redirect()->to(route('admin.accounts.index'))
            ->with('status', 'Akun berhasil dihapus.');
    }

    /**
     * Update the moderation status of a reported learning need.
     */
    public function updateNeedStatus(Request $request, LearningNeed $learningNeed): RedirectResponse
    {
        $validated = $request->validate([
            'need_status' => ['required', Rule::in(['Diajukan', 'Dipublikasikan', 'Dalam proses', 'Selesai', 'Ditutup'])],
        ]);

        DB::transaction(function () use ($request, $learningNeed, $validated): void {
            if ($learningNeed->need_status === $validated['need_status']) {
                return;
            }

            $learningNeed->update($validated);

            AuditLog::query()->create([
                'actor_id' => $request->user()->id,
                'action' => 'admin_update_need_status',
                'target_type' => 'learning_need',
                'target_id' => $learningNeed->id,
            ]);
        });

        return redirect()->to(route('admin.needs.index'))
            ->with('status', 'Status laporan kebutuhan berhasil diperbarui.');
    }

    /**
     * Update the status of an assistance offer.
     */
    public function updateOfferStatus(Request $request, AssistanceOffer $assistanceOffer): RedirectResponse
    {
        $validated = $request->validate([
            'offer_status' => ['required', Rule::in(['Diajukan', 'Dalam proses', 'Diterima', 'Ditolak', 'Selesai'])],
        ]);

        DB::transaction(function () use ($request, $assistanceOffer, $validated): void {
            if ($assistanceOffer->offer_status === $validated['offer_status']) {
                return;
            }

            $assistanceOffer->update($validated);

            AuditLog::query()->create([
                'actor_id' => $request->user()->id,
                'action' => 'admin_update_offer_status',
                'target_type' => 'assistance_offer',
                'target_id' => $assistanceOffer->id,
            ]);
        });

        return redirect()->to(route('admin.offers.index'))
            ->with('status', 'Status tawaran bantuan berhasil diperbarui.');
    }
}
