<?php

namespace App\Http\Controllers;

use App\Models\AssistanceOffer;
use App\Models\AuditLog;
use App\Models\NeedCategory;
use App\Models\Report;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use RuntimeException;
use Throwable;

class ReportController extends Controller
{
    /**
     * Show the form for creating a report.
     */
    public function create(): View
    {
        $categories = NeedCategory::query()
            ->orderBy('id')
            ->get();

        return view('reports.create', compact('categories'));
    }

    /**
     * Display a listing of reports.
     */
    public function index(Request $request): View
    {
        // Query daftar laporan beserta jumlah penawaran bantuan
        $query = Report::query()->withCount('assistanceOffers');

        // Pencarian berdasarkan judul, deskripsi, dan lokasi
        $query->when($request->filled('search'), function ($q) use ($request) {
            $search = $request->search;

            $q->where(function ($subQuery) use ($search) {
                $subQuery->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        });

        // Filter berdasarkan kategori
        $query->when($request->filled('category'), function ($q) use ($request) {
            $q->where('category', $request->category);
        });

        // Filter berdasarkan status
        $query->when($request->filled('status'), function ($q) use ($request) {
            $q->where('status', $request->status);
        });

        // Pagination dan pengurutan laporan terbaru
        $reports = $query->latest()
            ->paginate(9)
            ->withQueryString();

        // Statistik seluruh laporan
        $statistics = [
            'total' => Report::count(),
            'waiting' => Report::where('status', 'Menunggu')->count(),
            'processing' => Report::where('status', 'Dalam Proses')->count(),
            'completed' => Report::where('status', 'Selesai')->count(),
            'rejected' => Report::where('status', 'Ditolak')->count(),
        ];

        // Mengambil daftar kategori yang tersedia
        $categories = Report::query()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $view = $request->routeIs('relawan.needs.index')
            ? 'volunteer.needs'
            : 'reports.index';

        return view($view, compact('reports', 'statistics', 'categories'));
    }

    /**
     * Store a newly created report.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (! ($user instanceof User)) {
            return redirect()->guest(route('login'));
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category' => [
                'required',
                'string',
                'max:255',
                Rule::exists('need_categories', 'name'),
            ],
            'description' => ['required', 'string', 'min:10', 'max:1500'],
            'location' => ['required', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'title.required' => 'Judul laporan wajib diisi.',
            'title.max' => 'Judul laporan maksimal 150 karakter.',
            'category.required' => 'Kategori kebutuhan wajib diisi.',
            'category.max' => 'Kategori maksimal 255 karakter.',
            'category.exists' => 'Kategori yang dipilih tidak tersedia.',
            'description.required' => 'Deskripsi kebutuhan wajib diisi.',
            'description.min' => 'Deskripsi kebutuhan minimal 10 karakter.',
            'description.max' => 'Deskripsi kebutuhan maksimal 1500 karakter.',
            'location.required' => 'Lokasi kebutuhan wajib diisi.',
            'location.max' => 'Lokasi maksimal 255 karakter.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.mimes' => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran foto maksimal 5 MB.',
        ]);

        $imagePath = null;

        if (isset($validated['image'])) {
            $imagePath = $validated['image']->store('reports', 'public');

            if ($imagePath === false) {
                return back()
                    ->withInput()
                    ->with('error', 'Foto laporan gagal disimpan. Silakan coba kembali.');
            }
        }

        try {
            $user->submittedReports()->create([
                'title' => $validated['title'],
                'category' => $validated['category'],
                'description' => $validated['description'],
                'location' => $validated['location'],
                'image' => $imagePath,
                'status' => 'Menunggu',
            ]);
        } catch (QueryException $exception) {
            report($exception);

            if ($imagePath !== null && ! Storage::disk('public')->delete($imagePath)) {
                report(new RuntimeException('Foto laporan gagal dibersihkan setelah penyimpanan laporan gagal.'));
            }

            return back()
                ->withInput()
                ->with('error', 'Laporan gagal disimpan. Silakan coba kembali.');
        }

        return to_route('reports.index')
            ->with('success', 'Laporan kebutuhan pendidikan berhasil dikirim.');
    }

    /**
     * Display the specified report.
     */
    public function show(Report $report, Request $request): View
    {
        $report->load([
            'reporter',
            'assistanceOffers' => fn ($query) => $query->with('volunteer')->latest(),
        ]);

        $imageUrl = null;
        $hasActiveOffer = false;

        if ($report->image) {
            $imageUrl = Str::startsWith($report->image, ['http://', 'https://', '/'])
                ? $report->image
                : asset('storage/'.$report->image);
        }

        $user = $request->user();
        $canManageReport = $report->canBeManagedBy($user);

        if ($user instanceof User && $user->hasRole('relawan')) {
            $hasActiveOffer = $report->assistanceOffers
                ->where('volunteer_id', $user->getKey())
                ->whereIn('offer_status', [AssistanceOffer::STATUS_DIAJUKAN, AssistanceOffer::STATUS_DALAM_PROSES])
                ->isNotEmpty();
        }

        return view('reports.show', compact('report', 'imageUrl', 'hasActiveOffer', 'canManageReport'));
    }

    /**
     * Update the status of a report and cascade status updates to related offers.
     */
    public function updateStatus(Request $request, Report $report): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        if (! $report->canBeManagedBy($user)) {
            abort(403, 'Anda tidak memiliki izin untuk mengubah status laporan ini.');
        }

        $allowedStatuses = $user->hasRole('admin')
            ? [Report::STATUS_MENUNGGU, Report::STATUS_DALAM_PROSES, Report::STATUS_SELESAI, Report::STATUS_DITOLAK]
            : [Report::STATUS_SELESAI];

        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in($allowedStatuses)],
        ], [
            'status.required' => 'Status laporan wajib dipilih.',
            'status.in' => 'Perubahan status laporan tidak diizinkan untuk peran Anda.',
        ]);

        $newStatus = $validated['status'];

        DB::transaction(function () use ($report, $user, $newStatus): void {
            $lockedReport = Report::query()
                ->lockForUpdate()
                ->findOrFail($report->getKey());

            $lockedReport->forceFill(['status' => $newStatus])->save();

            if ($newStatus === Report::STATUS_DITOLAK) {
                $lockedReport->assistanceOffers()
                    ->whereIn('offer_status', [AssistanceOffer::STATUS_DIAJUKAN, AssistanceOffer::STATUS_DALAM_PROSES])
                    ->update(['offer_status' => AssistanceOffer::STATUS_DITOLAK]);
            } elseif ($newStatus === Report::STATUS_SELESAI) {
                $lockedReport->assistanceOffers()
                    ->where('offer_status', AssistanceOffer::STATUS_DALAM_PROSES)
                    ->update(['offer_status' => AssistanceOffer::STATUS_SELESAI]);
            }

            try {
                AuditLog::query()->create([
                    'actor_id' => $user->getKey(),
                    'action' => 'update_report_status',
                    'target_type' => 'report',
                    'target_id' => null,
                ]);
            } catch (Throwable) {
                // Keep status update succeeding even if audit log insert fails.
            }
        });

        return to_route('reports.show', $report)
            ->with('success', "Status laporan berhasil diperbarui menjadi \"{$newStatus}\".");
    }
}
