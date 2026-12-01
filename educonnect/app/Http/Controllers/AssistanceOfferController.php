<?php

namespace App\Http\Controllers;

use App\Models\AssistanceOffer;
use App\Models\AuditLog;
use App\Models\Report;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Throwable;

class AssistanceOfferController extends Controller
{
    /**
     * Display the current volunteer's submitted offers (standalone and report-linked).
     */
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();
        $offers = $user->submittedOffers()
            ->whereNull('need_id')
            ->with(['report', 'recipient'])
            ->latest()
            ->paginate(10);

        return view('assistance-offers.index', compact('offers'));
    }

    /**
     * Display public standalone offers from volunteers that other roles can accept.
     */
    public function publicIndex(): View
    {
        $offers = AssistanceOffer::query()
            ->whereNull('report_id')
            ->whereNull('need_id')
            ->with(['volunteer', 'recipient'])
            ->latest()
            ->paginate(10);

        return view('assistance-offers.public', compact('offers'));
    }

    /**
     * Show the offer form for an education report.
     */
    public function create(Report $report): View|RedirectResponse
    {
        if (! $report->needsAssistance()) {
            return to_route('reports.show', $report)
                ->with('error', 'Laporan ini tidak lagi membutuhkan bantuan.');
        }

        return view('assistance-offers.create', compact('report'));
    }

    /**
     * Store a new offer for the selected report from the report detail flow.
     */
    public function store(Request $request, Report $report): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        $validated = $this->validateOfferFields($request);

        return $this->persistOfferAndRedirect($user, $report, $validated, route('reports.show', $report));
    }

    /**
     * Store a standalone volunteer assistance offer without requiring a report.
     */
    public function storeStandalone(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'help_type' => ['required', 'string', 'max:100'],
            'location' => ['required', 'string', 'max:255'],
            'offer_description' => ['required', 'string', 'min:10', 'max:2000'],
            'supporting_info' => ['nullable', 'string', 'max:1000'],
        ], [
            'title.required' => 'Judul penawaran bantuan wajib diisi.',
            'title.max' => 'Judul penawaran maksimal 150 karakter.',
            'help_type.required' => 'Jenis bantuan wajib dipilih atau diisi.',
            'help_type.max' => 'Jenis bantuan maksimal 100 karakter.',
            'location.required' => 'Lokasi atau jangkauan bantuan wajib diisi.',
            'location.max' => 'Lokasi maksimal 255 karakter.',
            'offer_description.required' => 'Deskripsi bantuan wajib diisi.',
            'offer_description.min' => 'Deskripsi bantuan minimal 10 karakter.',
            'offer_description.max' => 'Deskripsi bantuan maksimal 2000 karakter.',
            'supporting_info.max' => 'Informasi pendukung maksimal 1000 karakter.',
        ]);

        try {
            $offer = $user->submittedOffers()->create([
                'report_id' => null,
                'need_id' => null,
                'title' => $validated['title'],
                'help_type' => $validated['help_type'],
                'location' => $validated['location'],
                'offer_description' => $validated['offer_description'],
                'supporting_info' => $validated['supporting_info'] ?? null,
                'offer_status' => AssistanceOffer::STATUS_DIAJUKAN,
            ]);

            try {
                AuditLog::query()->create([
                    'actor_id' => $user->getKey(),
                    'action' => 'create_standalone_offer',
                    'target_type' => 'assistance_offer',
                    'target_id' => $offer->getKey(),
                ]);
            } catch (Throwable) {
                // Keep offer creation succeeding even if audit log insert fails.
            }
        } catch (QueryException $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Penawaran bantuan gagal dikirim. Silakan coba kembali.');
        }

        return to_route('assistance-offers.index')
            ->with('success', 'Penawaran bantuan berhasil dipublikasikan dan kini dapat diterima oleh pengguna lain.');
    }

    /**
     * Accept a standalone assistance offer as Pelajar, Pengelola, or Admin.
     */
    public function accept(Request $request, AssistanceOffer $offer): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        if (! $offer->isStandalone()) {
            return back()->with('error', 'Penawaran ini terhubung dengan laporan tertentu dan dikelola dari halaman laporan.');
        }

        if ((string) $offer->volunteer_id === (string) $user->getKey()) {
            abort(403, 'Anda tidak dapat menerima penawaran bantuan milik Anda sendiri.');
        }

        $accepted = DB::transaction(function () use ($offer, $user): bool {
            $lockedOffer = AssistanceOffer::query()
                ->lockForUpdate()
                ->findOrFail($offer->getKey());

            if (! $lockedOffer->canBeAcceptedBy($user)) {
                return false;
            }

            $lockedOffer->forceFill([
                'recipient_id' => $user->getKey(),
                'offer_status' => AssistanceOffer::STATUS_DALAM_PROSES,
            ])->save();

            try {
                AuditLog::query()->create([
                    'actor_id' => $user->getKey(),
                    'action' => 'accept_standalone_offer',
                    'target_type' => 'assistance_offer',
                    'target_id' => $lockedOffer->getKey(),
                ]);
            } catch (Throwable) {
                // Keep acceptance succeeding even if audit log insert fails.
            }

            return true;
        });

        if (! $accepted) {
            return back()->with('error', 'Penawaran bantuan ini sudah diterima pengguna lain atau tidak lagi tersedia.');
        }

        return back()->with('success', 'Penawaran bantuan berhasil Anda terima dan kini berstatus "Dalam proses".');
    }

    /**
     * Update an assistance offer's status and synchronize the linked report status.
     */
    public function updateStatus(Request $request, AssistanceOffer $offer): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        $offer->load('report');

        $isVolunteerOwner = (string) $offer->volunteer_id === (string) $user->getKey();
        $isRecipient = $offer->recipient_id !== null && (string) $offer->recipient_id === (string) $user->getKey();
        $canManageReport = $offer->report?->canBeManagedBy($user) ?? $user->hasRole('admin');

        if (! $isVolunteerOwner && ! $isRecipient && ! $canManageReport) {
            abort(403, 'Anda tidak memiliki izin untuk memperbarui status penawaran bantuan ini.');
        }

        $allowedTransitions = $offer->allowedTransitionsFor($user);

        if ($allowedTransitions === []) {
            return back()->with('error', 'Status penawaran bantuan ini sudah final dan tidak dapat diubah lagi.');
        }

        $validated = $request->validate([
            'offer_status' => ['required', 'string', Rule::in($allowedTransitions)],
        ], [
            'offer_status.required' => 'Status bantuan baru wajib dipilih.',
            'offer_status.in' => 'Perubahan status bantuan tidak diizinkan untuk alur saat ini.',
        ]);

        $newStatus = $validated['offer_status'];

        $updatedReportStatus = DB::transaction(function () use ($offer, $user, $newStatus): ?string {
            $lockedOffer = AssistanceOffer::query()
                ->lockForUpdate()
                ->findOrFail($offer->getKey());

            $lockedReport = $lockedOffer->report_id !== null
                ? Report::query()->lockForUpdate()->find($lockedOffer->report_id)
                : null;

            $lockedOffer->setRelation('report', $lockedReport);

            if (! in_array($newStatus, $lockedOffer->allowedTransitionsFor($user), true)) {
                return null;
            }

            $lockedOffer->forceFill(['offer_status' => $newStatus])->save();

            if ($lockedReport instanceof Report) {
                $lockedReport->syncStatusFromOffers();
            }

            try {
                AuditLog::query()->create([
                    'actor_id' => $user->getKey(),
                    'action' => 'update_offer_status',
                    'target_type' => 'assistance_offer',
                    'target_id' => $lockedOffer->getKey(),
                ]);
            } catch (Throwable) {
                // Keep status update succeeding even if audit log insert fails.
            }

            return $lockedReport?->status ?? $newStatus;
        });

        if ($updatedReportStatus === null) {
            return back()->with('error', 'Status penawaran bantuan sudah berubah sebelumnya. Silakan muat ulang halaman.');
        }

        $message = $offer->isStandalone()
            ? "Status bantuan diperbarui menjadi \"{$newStatus}\"."
            : "Status bantuan diperbarui menjadi \"{$newStatus}\" dan status laporan tersinkronisasi ({$updatedReportStatus}).";

        return back()->with('success', $message);
    }

    /**
     * Validate standard assistance offer form fields.
     *
     * @return array<string, mixed>
     */
    private function validateOfferFields(Request $request): array
    {
        return $request->validate([
            'help_type' => ['required', 'string', 'max:100'],
            'offer_description' => ['required', 'string', 'min:10', 'max:2000'],
            'supporting_info' => ['nullable', 'string', 'max:1000'],
        ], [
            'help_type.required' => 'Jenis bantuan wajib dipilih atau diisi.',
            'help_type.max' => 'Jenis bantuan maksimal 100 karakter.',
            'offer_description.required' => 'Deskripsi bantuan wajib diisi.',
            'offer_description.min' => 'Deskripsi bantuan minimal 10 karakter.',
            'offer_description.max' => 'Deskripsi bantuan maksimal 2000 karakter.',
            'supporting_info.max' => 'Informasi pendukung maksimal 1000 karakter.',
        ]);
    }

    /**
     * Persist an offer inside a transaction and return the appropriate redirect response.
     *
     * @param  array<string, mixed>  $validated
     */
    private function persistOfferAndRedirect(User $user, Report $report, array $validated, string $redirectUrl): RedirectResponse
    {
        try {
            $result = DB::transaction(function () use ($report, $user, $validated): string {
                $lockedReport = Report::query()
                    ->lockForUpdate()
                    ->findOrFail($report->getKey());

                if (! $lockedReport->needsAssistance()) {
                    return 'closed';
                }

                $hasActiveOffer = $lockedReport->assistanceOffers()
                    ->where('volunteer_id', $user->getKey())
                    ->whereIn('offer_status', [AssistanceOffer::STATUS_DIAJUKAN, AssistanceOffer::STATUS_DALAM_PROSES])
                    ->exists();

                if ($hasActiveOffer) {
                    return 'duplicate';
                }

                $user->submittedOffers()->create([
                    'report_id' => $lockedReport->getKey(),
                    'help_type' => $validated['help_type'],
                    'offer_description' => $validated['offer_description'],
                    'supporting_info' => $validated['supporting_info'] ?? null,
                    'offer_status' => AssistanceOffer::STATUS_DIAJUKAN,
                ]);

                return 'created';
            });
        } catch (QueryException $exception) {
            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Penawaran bantuan gagal dikirim. Silakan coba kembali.');
        }

        if ($result === 'closed') {
            return redirect($redirectUrl)
                ->with('error', 'Laporan ini tidak lagi membutuhkan bantuan.');
        }

        if ($result === 'duplicate') {
            return redirect($redirectUrl)
                ->with('error', 'Anda masih memiliki penawaran aktif untuk laporan ini.');
        }

        return redirect($redirectUrl)
            ->with('success', 'Penawaran bantuan berhasil dikirim.');
    }
}
