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
     * Show verification requests, assistance reports, and account management.
     */
    public function index(): View
    {
        $locations = LearningLocation::query()->with('owner');
        $needs = LearningNeed::query()->with(['reporter', 'assistanceOffers.volunteer']);

        return view('dashboard.admin', [
            'stats' => [
                'pending_locations' => (clone $locations)->where('publication_status', 'Menunggu')->count(),
                'locations' => (clone $locations)->count(),
                'needs' => (clone $needs)->count(),
                'users' => User::query()->count(),
            ],
            'locations' => (clone $locations)->latest()->paginate(8, ['*'], 'tempat')->withQueryString(),
            'needs' => (clone $needs)->latest()->paginate(8, ['*'], 'laporan')->withQueryString(),
            'users' => User::query()->orderBy('display_name')->paginate(10, ['*'], 'akun')->withQueryString(),
            'roles' => UserRole::cases(),
        ]);
    }

    /**
     * Record an administrator's decision for a learning location.
     */
    public function verifyLocation(Request $request, LearningLocation $learningLocation): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['Terverifikasi', 'Ditolak'])],
            'reason' => ['nullable', 'required_if:status,Ditolak', 'string', 'max:1000'],
        ]);

        /** @var User $admin */
        $admin = $request->user();

        DB::transaction(function () use ($learningLocation, $validated, $admin): void {
            $learningLocation->update(['publication_status' => $validated['status']]);

            Verification::query()->create([
                'target_type' => 'learning_location',
                'target_id' => $learningLocation->id,
                'admin_id' => $admin->id,
                'decision' => $validated['status'],
                'reason' => $validated['reason'] ?? null,
                'verified_at' => now(),
            ]);

            AuditLog::query()->create([
                'actor_id' => $admin->id,
                'action' => $validated['status'] === 'Terverifikasi' ? 'admin_verify_location' : 'admin_reject_location',
                'target_type' => 'learning_location',
                'target_id' => $learningLocation->id,
            ]);
        });

        return redirect()->to(route('dashboard.admin').'#verifikasi')
            ->with('status', 'Status tempat belajar berhasil diperbarui.');
    }

    /**
     * Update the moderation status of a reported assistance need.
     */
    public function updateNeedStatus(Request $request, LearningNeed $learningNeed): RedirectResponse
    {
        $validated = $request->validate([
            'need_status' => ['required', Rule::in(['Diajukan', 'Ditinjau', 'Dalam proses', 'Selesai', 'Ditolak'])],
        ]);

        /** @var User $admin */
        $admin = $request->user();

        DB::transaction(function () use ($learningNeed, $validated, $admin): void {
            $learningNeed->update(['need_status' => $validated['need_status']]);

            AuditLog::query()->create([
                'actor_id' => $admin->id,
                'action' => 'admin_update_need_status',
                'target_type' => 'learning_need',
                'target_id' => $learningNeed->id,
            ]);
        });

        return redirect()->to(route('dashboard.admin').'#laporan-bantuan')
            ->with('status', 'Status laporan bantuan berhasil diperbarui.');
    }

    /**
     * Create an account from the administrator dashboard.
     */
    public function storeUser(Request $request): RedirectResponse
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
        ]);

        $validated = $request->validate([
            'display_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'role' => ['required', Rule::in($this->roleValues())],
            'account_status' => ['required', Rule::in(['active', 'suspended'])],
            'location' => ['nullable', 'string', 'max:120'],
            'institution' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        /** @var User $admin */
        $admin = $request->user();

        DB::transaction(function () use ($validated, $admin): void {
            $account = User::query()->create([
                'display_name' => $validated['display_name'],
                'email' => strtolower(trim($validated['email'])),
                'role' => $validated['role'],
                'account_status' => $validated['account_status'],
                'location' => $validated['location'] ?? null,
                'institution' => $validated['institution'] ?? null,
                'bio' => $validated['bio'] ?? null,
                'password_hash' => $validated['password'],
            ]);

            $this->recordAccountAudit($admin, 'admin_create_user', $account);
        });

        return redirect()->to(route('dashboard.admin').'#akun')
            ->with('status', 'Akun berhasil dibuat.');
    }

    /**
     * Update an account's profile, role, status, or password.
     */
    public function updateUser(Request $request, User $account): RedirectResponse
    {
        $request->merge([
            'email' => strtolower(trim((string) $request->input('email'))),
        ]);

        $validated = $request->validate([
            'display_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($account->id)],
            'role' => ['required', Rule::in($this->roleValues())],
            'account_status' => ['required', Rule::in(['active', 'suspended'])],
            'location' => ['nullable', 'string', 'max:120'],
            'institution' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        /** @var User $admin */
        $admin = $request->user();
        $currentRole = $account->role instanceof UserRole ? $account->role->value : (string) $account->role;
        if (
            $account->is($admin)
            && ($validated['role'] !== $currentRole || $validated['account_status'] !== 'active')
        ) {
            return back()->withErrors([
                'account' => 'Peran dan status akun administrator yang sedang digunakan tidak dapat diubah.',
            ])->withInput();
        }

        DB::transaction(function () use ($account, $validated, $admin): void {
            $account->fill([
                'display_name' => $validated['display_name'],
                'email' => strtolower(trim($validated['email'])),
                'role' => $validated['role'],
                'account_status' => $validated['account_status'],
                'location' => $validated['location'] ?? null,
                'institution' => $validated['institution'] ?? null,
                'bio' => $validated['bio'] ?? null,
            ]);

            if ($validated['password'] ?? false) {
                $account->password_hash = $validated['password'];
            }

            $account->save();
            $this->recordAccountAudit($admin, 'admin_update_user', $account);
        });

        return redirect()->to(route('dashboard.admin').'#akun')
            ->with('status', 'Perubahan akun berhasil disimpan.');
    }

    /**
     * Delete an account and the related records configured to cascade in the schema.
     */
    public function destroyUser(Request $request, User $account): RedirectResponse
    {
        /** @var User $admin */
        $admin = $request->user();
        if ($account->is($admin)) {
            return back()->withErrors([
                'account' => 'Anda tidak dapat menghapus akun administrator yang sedang digunakan.',
            ]);
        }

        DB::transaction(function () use ($account, $admin): void {
            $targetId = $account->id;
            $account->delete();

            AuditLog::query()->create([
                'actor_id' => $admin->id,
                'action' => 'admin_delete_user',
                'target_type' => 'user',
                'target_id' => $targetId,
            ]);
        });

        return redirect()->to(route('dashboard.admin').'#akun')
            ->with('status', 'Akun berhasil dihapus.');
    }

    /**
     * @return list<string>
     */
    private function roleValues(): array
    {
        return array_map(static fn (UserRole $role): string => $role->value, UserRole::cases());
    }

    private function recordAccountAudit(User $admin, string $action, User $account): void
    {
        AuditLog::query()->create([
            'actor_id' => $admin->id,
            'action' => $action,
            'target_type' => 'user',
            'target_id' => $account->id,
        ]);
    }
}
