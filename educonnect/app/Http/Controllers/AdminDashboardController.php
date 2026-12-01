<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\AssistanceOffer;
use App\Models\AuditLog;
use App\Models\LearningLocation;
use App\Models\LearningNeed;
use App\Models\User;
use App\Models\Verification;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminDashboardController extends Controller
{
    /**
     * Display administration tools and platform reports.
     */
    public function index(): View
    {
        return view('dashboard.admin', [
            'stats' => [
                'locations_count' => LearningLocation::query()->count(),
                'pending_locations_count' => LearningLocation::query()->where('publication_status', 'Menunggu')->count(),
                'users_count' => User::query()->count(),
                'needs_count' => LearningNeed::query()->count(),
                'offers_count' => AssistanceOffer::query()->count(),
            ],
            'locations' => LearningLocation::query()
                ->with('owner')
                ->latest()
                ->paginate(6, ['*'], 'tempat')
                ->withQueryString(),
            'accounts' => User::query()
                ->orderBy('display_name')
                ->paginate(8, ['*'], 'akun')
                ->withQueryString(),
            'needs' => LearningNeed::query()
                ->with(['reporter', 'assistanceOffers.volunteer'])
                ->latest()
                ->paginate(6, ['*'], 'kebutuhan')
                ->withQueryString(),
            'offers' => AssistanceOffer::query()
                ->with(['need', 'volunteer'])
                ->latest()
                ->paginate(6, ['*'], 'bantuan')
                ->withQueryString(),
            'roles' => UserRole::cases(),
        ]);
    }

    /**
     * Record an administrator's verification decision for a learning location.
     */
    public function verifyLocation(Request $request, LearningLocation $learningLocation): RedirectResponse
    {
        $validated = $request->validate([
            'decision' => ['required', Rule::in(['Terverifikasi', 'Ditolak'])],
            'reason' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($request, $learningLocation, $validated): void {
            $learningLocation->update(['publication_status' => $validated['decision']]);

            $owner = $learningLocation->owner;
            if ($validated['decision'] === 'Terverifikasi' && $owner?->isPendingVerification()) {
                $owner->update(['account_status' => User::ACCOUNT_STATUS_ACTIVE]);
            }

            Verification::query()->create([
                'target_type' => 'learning_location',
                'target_id' => $learningLocation->id,
                'admin_id' => $request->user()->id,
                'decision' => $validated['decision'],
                'reason' => $validated['reason'] ?? null,
                'verified_at' => now(),
            ]);

            AuditLog::query()->create([
                'actor_id' => $request->user()->id,
                'action' => $validated['decision'] === 'Terverifikasi' ? 'verify_location' : 'reject_location',
                'target_type' => 'learning_location',
                'target_id' => $learningLocation->id,
            ]);
        });

        return redirect()->to(route('dashboard.admin').'#tempat-belajar')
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

        return redirect()->to(route('dashboard.admin').'#akun')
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

        return redirect()->to(route('dashboard.admin').'#akun')
            ->with('status', 'Perubahan akun berhasil disimpan.');
    }

    /**
     * Delete an account, except for the administrator's own account.
     */
    public function deleteAccount(Request $request, User $account): RedirectResponse
    {
        if ($request->user()->is($account)) {
            return redirect()->to(route('dashboard.admin').'#akun')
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

        return redirect()->to(route('dashboard.admin').'#akun')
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

        $learningNeed->update($validated);

        return redirect()->to(route('dashboard.admin').'#laporan')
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

        $assistanceOffer->update($validated);

        return redirect()->to(route('dashboard.admin').'#bantuan')
            ->with('status', 'Status tawaran bantuan berhasil diperbarui.');
    }
}
