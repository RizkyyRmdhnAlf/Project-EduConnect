<?php

namespace App\Http\Controllers;

use App\Models\AssistanceOffer;
use App\Models\AuditLog;
use App\Models\LearningLocation;
use App\Models\LearningNeed;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use RuntimeException;
use Throwable;

class ManagerDashboardController extends Controller
{
    /**
     * @var list<string>
     */
    private const PLACE_CATEGORIES = [
        'Perpustakaan',
        'Rumah Belajar',
        'Ruang Belajar',
        'Pusat Komunitas',
        'Lainnya',
    ];

    /**
     * @var list<string>
     */
    private const NEED_CATEGORIES = [
        'Relawan pengajar',
        'Buku dan alat belajar',
        'Fasilitas belajar',
        'Akses internet',
        'Lainnya',
    ];

    /**
     * Show the manager's dashboard overview with summary statistics and recent items.
     */
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();
        $locations = LearningLocation::query()->where('owner_id', $user->id);
        $needs = LearningNeed::query()->where('reporter_id', $user->id);

        return view('dashboard.manager', [
            'user' => $user,
            'stats' => [
                'locations_count' => (clone $locations)->count(),
                'pending_locations_count' => (clone $locations)->where('publication_status', 'Menunggu')->count(),
                'needs_count' => (clone $needs)->count(),
                'offers_count' => AssistanceOffer::query()
                    ->whereHas('need', fn (Builder $query): Builder => $query->where('reporter_id', $user->id))
                    ->count(),
            ],
            'recentLocations' => (clone $locations)->latest()->take(3)->get(),
            'recentNeeds' => (clone $needs)
                ->withCount('assistanceOffers')
                ->latest()
                ->take(3)
                ->get(),
        ]);
    }

    /**
     * Show the dedicated page for managing the manager's owned learning locations.
     */
    public function locations(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();

        $locations = LearningLocation::query()
            ->where('owner_id', $user->id)
            ->latest()
            ->paginate(5, ['*'], 'tempat')
            ->withQueryString();

        return view('dashboard.manager.locations', [
            'user' => $user,
            'locations' => $locations,
        ]);
    }

    /**
     * Show the dedicated page for registering a new learning location.
     */
    public function createLocation(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();

        return view('dashboard.manager.create-location', [
            'user' => $user,
            'placeCategories' => self::PLACE_CATEGORIES,
        ]);
    }

    /**
     * Show the dedicated page for submitting and tracking community support needs.
     */
    public function needs(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();

        $needs = LearningNeed::query()
            ->where('reporter_id', $user->id)
            ->with(['assistanceOffers.volunteer'])
            ->latest()
            ->paginate(6, ['*'], 'laporan')
            ->withQueryString();

        return view('dashboard.manager.needs', [
            'user' => $user,
            'needs' => $needs,
            'needCategories' => self::NEED_CATEGORIES,
        ]);
    }

    /**
     * Create a learning location owned by the authenticated manager.
     */
    public function storeLocation(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->locationRules());
        $imagePath = $this->storeImage($request);
        $isFree = (bool) $validated['is_free'];

        /** @var User $owner */
        $owner = $request->user();

        try {
            DB::transaction(function () use ($validated, $imagePath, $isFree, $owner): void {
                $location = LearningLocation::query()->create([
                    'owner_id' => $owner->id,
                    'name' => $validated['name'],
                    'slug' => Str::slug($validated['name']).'-'.Str::lower(Str::random(8)),
                    'category' => $validated['category'],
                    'description' => $validated['description'],
                    'location' => $validated['location'],
                    'city' => $validated['location'],
                    'public_address' => $validated['public_address'],
                    'latitude' => $validated['latitude'] ?? null,
                    'longitude' => $validated['longitude'] ?? null,
                    'cost_info' => $isFree ? 'Gratis' : $validated['cost_info'],
                    'is_free' => $isFree,
                    'schedule' => $validated['schedule'] ?? null,
                    'image' => $this->imageUrl($imagePath),
                    'publication_status' => 'Menunggu',
                ]);

                AuditLog::query()->create([
                    'actor_id' => $owner->id,
                    'action' => 'manager_create_location',
                    'target_type' => 'learning_location',
                    'target_id' => $location->id,
                ]);
            });
        } catch (Throwable $exception) {
            $this->deleteStoredImage($imagePath);
            throw $exception;
        }

        return redirect()->route('manager.locations.index')
            ->with('status', 'Tempat belajar berhasil didaftarkan dan menunggu verifikasi admin.');
    }

    /**
     * Update the photo, schedule, or access price for an owned location.
     */
    public function updateLocation(Request $request, LearningLocation $learningLocation): RedirectResponse
    {
        /** @var User $owner */
        $owner = $request->user();
        abort_unless($learningLocation->owner_id === $owner->id, 404);

        $validated = $request->validate($this->locationRules(false));
        $imagePath = $this->storeImage($request);
        $oldImagePath = $this->storedImagePath($learningLocation->image);
        $isFree = (bool) $validated['is_free'];

        try {
            DB::transaction(function () use ($learningLocation, $validated, $imagePath, $isFree, $owner): void {
                $learningLocation->fill([
                    'schedule' => $validated['schedule'] ?? null,
                    'cost_info' => $isFree ? 'Gratis' : $validated['cost_info'],
                    'is_free' => $isFree,
                ]);

                if ($imagePath !== null) {
                    $learningLocation->image = $this->imageUrl($imagePath);
                }

                if ($learningLocation->isDirty(['schedule', 'cost_info', 'is_free', 'image'])) {
                    $learningLocation->publication_status = 'Menunggu';
                }

                $learningLocation->save();
                AuditLog::query()->create([
                    'actor_id' => $owner->id,
                    'action' => 'manager_update_location',
                    'target_type' => 'learning_location',
                    'target_id' => $learningLocation->id,
                ]);
            });
        } catch (Throwable $exception) {
            $this->deleteStoredImage($imagePath);
            throw $exception;
        }

        if ($imagePath !== null && $oldImagePath !== null) {
            Storage::disk('public')->delete($oldImagePath);
        }

        return redirect()->route('manager.locations.index')
            ->with('status', 'Informasi tempat belajar berhasil disimpan. Perubahan menunggu verifikasi admin.');
    }

    /**
     * Submit a support need for the manager's learning community.
     */
    public function storeNeed(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', Rule::in(self::NEED_CATEGORIES)],
            'description' => ['required', 'string', 'min:10', 'max:1500'],
            'area_label' => ['required', 'string', 'max:255'],
        ]);

        /** @var User $owner */
        $owner = $request->user();

        DB::transaction(function () use ($validated, $owner): void {
            $need = LearningNeed::query()->create([
                ...$validated,
                'reporter_id' => $owner->id,
                'need_status' => 'Diajukan',
            ]);

            AuditLog::query()->create([
                'actor_id' => $owner->id,
                'action' => 'manager_report_need',
                'target_type' => 'learning_need',
                'target_id' => $need->id,
            ]);
        });

        return redirect()->route('manager.needs.index')
            ->with('status', 'Laporan kebutuhan bantuan berhasil dikirim.');
    }

    /**
     * @return array<string, list<mixed>>
     */
    private function locationRules(bool $creating = true): array
    {
        $rules = [
            'is_free' => ['required', 'boolean'],
            'cost_info' => ['required_if:is_free,0', 'nullable', 'string', 'max:2000'],
            'schedule' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ];

        if (! $creating) {
            return $rules;
        }

        return [
            ...$rules,
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', Rule::in(self::PLACE_CATEGORIES)],
            'description' => ['required', 'string', 'max:5000'],
            'location' => ['required', 'string', 'max:120'],
            'public_address' => ['required', 'string', 'max:1200'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ];
    }

    private function storeImage(Request $request): ?string
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        $path = $request->file('image')->store('learning-places', 'public');
        if (! is_string($path)) {
            throw new RuntimeException('Foto tempat belajar gagal disimpan.');
        }

        return $path;
    }

    private function imageUrl(?string $path): ?string
    {
        return $path === null ? null : '/storage/'.$path;
    }

    private function storedImagePath(?string $image): ?string
    {
        if ($image === null || ! Str::startsWith($image, '/storage/learning-places/')) {
            return null;
        }

        return Str::after($image, '/storage/');
    }

    private function deleteStoredImage(?string $path): void
    {
        if ($path !== null) {
            Storage::disk('public')->delete($path);
        }
    }
}
