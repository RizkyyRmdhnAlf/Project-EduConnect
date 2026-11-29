<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AssistanceOfferController extends Controller
{
    /**
     * Display the current volunteer's submitted offers.
     */
    public function index(Request $request): View
    {
        /** @var User $user */
        $user = $request->user();
        $offers = $user->submittedOffers()
            ->whereNotNull('report_id')
            ->with('report')
            ->latest()
            ->paginate(10);

        return view('assistance-offers.index', compact('offers'));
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
     * Store a new offer for the selected report.
     */
    public function store(Request $request, Report $report): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();
        $validated = $request->validate([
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
                    ->whereIn('offer_status', ['Diajukan', 'Dalam proses'])
                    ->exists();

                if ($hasActiveOffer) {
                    return 'duplicate';
                }

                $user->submittedOffers()->create([
                    'report_id' => $lockedReport->getKey(),
                    'help_type' => $validated['help_type'],
                    'offer_description' => $validated['offer_description'],
                    'supporting_info' => $validated['supporting_info'] ?? null,
                    'offer_status' => 'Diajukan',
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
            return to_route('reports.show', $report)
                ->with('error', 'Laporan ini tidak lagi membutuhkan bantuan.');
        }

        if ($result === 'duplicate') {
            return to_route('reports.show', $report)
                ->with('error', 'Anda masih memiliki penawaran aktif untuk laporan ini.');
        }

        return to_route('reports.show', $report)
            ->with('success', 'Penawaran bantuan berhasil dikirim.');
    }
}
