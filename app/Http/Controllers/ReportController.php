<?php

namespace App\Http\Controllers;

use App\Http\Requests\MarkDuplicateReportRequest;
use App\Http\Requests\StoreReportRequest;
use App\Http\Requests\UpdateReportRequest;
use App\Http\Requests\UpdateReportStatusRequest;
use App\Models\Location;
use App\Models\Report;
use App\Models\ReportUpdate;
use App\Models\User;
use App\Notifications\NewReportSubmittedNotification;
use App\Services\DuplicateReportDetector;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct(
        private readonly DuplicateReportDetector $duplicateDetector
    ) {}

    /**
     * Menampilkan daftar laporan (pelapor melihat miliknya sendiri; petugas melihat semua + filter).
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Report::class);

        $user = $request->user();
        $filters = [
            'search' => trim((string) $request->query('search', '')),
            'status' => $request->query('status'),
            'priority' => $request->query('priority'),
            'location_id' => $request->query('location_id'),
            'category' => $request->query('category'),
        ];

        $reports = Report::query()
            ->with(['user', 'location'])
            ->when(! $user->isPetugas(), fn ($query) => $query->where('user_id', $user->id))
            ->when(
                $filters['search'] !== '',
                fn ($query) => $query->where(function ($subQuery) use ($filters) {
                    $subQuery->where('title', 'like', "%{$filters['search']}%")
                        ->orWhere('description', 'like', "%{$filters['search']}%");
                })
            )
            ->when(
                in_array($filters['status'], Report::STATUSES, true),
                fn ($query) => $query->where('status', $filters['status'])
            )
            ->when(
                in_array($filters['priority'], Report::PRIORITIES, true),
                fn ($query) => $query->where('priority', $filters['priority'])
            )
            ->when(
                in_array($filters['category'], Report::CATEGORIES, true),
                fn ($query) => $query->where('category', $filters['category'])
            )
            ->when(
                filled($filters['location_id']) && ctype_digit((string) $filters['location_id']),
                fn ($query) => $query->where('location_id', (int) $filters['location_id'])
            )
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        $locations = Location::orderBy('building')->orderBy('room')->get();

        return view('reports.index', compact('reports', 'locations', 'filters'));
    }

    /**
     * Form pembuatan laporan baru oleh pelapor.
     */
    public function create(): View
    {
        Gate::authorize('create', Report::class);

        $locations = Location::orderBy('building')->orderBy('room')->get();

        return view('reports.create', compact('locations'));
    }

    /**
     * Memeriksa potensi laporan ganda secara real-time saat pelapor mengisi form.
     */
    public function checkDuplicates(Request $request): JsonResponse
    {
        Gate::authorize('create', Report::class);

        $locationId = $request->query('location_id');
        $category = (string) $request->query('category', '');

        if (! filled($locationId) || ! ctype_digit((string) $locationId) || ! in_array($category, Report::CATEGORIES, true)) {
            return response()->json(['matches' => []]);
        }

        $matches = $this->duplicateDetector->findSimilarActiveReports(
            (int) $locationId,
            $category
        );

        return response()->json([
            'matches' => $this->duplicateDetector->formatMatches($matches),
        ]);
    }

    /**
     * Menyimpan laporan baru dan mencatat riwayat awal di report_updates.
     */
    public function store(StoreReportRequest $request): RedirectResponse
    {
        Gate::authorize('create', Report::class);

        $validated = $request->validated();

        if (! $request->boolean('force_submit')) {
            $similarReports = $this->duplicateDetector->findSimilarActiveReports(
                (int) $validated['location_id'],
                (string) $validated['category']
            );

            if ($similarReports->isNotEmpty()) {
                return redirect()
                    ->route('reports.create')
                    ->withInput()
                    ->with('duplicate_warning', true)
                    ->with('duplicate_candidates', $this->duplicateDetector->formatMatches($similarReports));
            }
        }

        $reportData = Arr::only($validated, [
            'title',
            'description',
            'location_id',
            'category',
            'priority',
        ]);

        if ($request->hasFile('photo')) {
            $reportData['photo_path'] = $request->file('photo')->store('reports', 'public');
        }

        $report = DB::transaction(function () use ($request, $reportData) {
            $report = Report::create([
                ...$reportData,
                'user_id' => $request->user()->id,
                'status' => Report::STATUS_BARU,
            ]);

            ReportUpdate::create([
                'report_id' => $report->id,
                'user_id' => $request->user()->id,
                'status' => Report::STATUS_BARU,
                'note' => 'Laporan dibuat oleh pelapor (Menunggu Verifikasi).',
            ]);

            return $report;
        });

        $petugasUsers = User::where('role', User::ROLE_PETUGAS)->get();
        if ($petugasUsers->isNotEmpty()) {
            Notification::send($petugasUsers, new NewReportSubmittedNotification($report));
        }

        return redirect()
            ->route('reports.show', $report)
            ->with('success', 'Laporan fasilitas rusak berhasil dikirim dan berstatus Menunggu Verifikasi.');
    }

    /**
     * Menampilkan detail laporan beserta riwayat tindak lanjutnya.
     */
    public function show(Request $request, Report $report): View
    {
        Gate::authorize('view', $report);

        $report->load([
            'user',
            'location',
            'reportUpdates.user',
            'duplicateOf.location',
            'duplicates.user',
        ]);

        $mergeCandidates = collect();
        if ($request->user()->isPetugas() && ! $report->isFinalStatus()) {
            $mergeCandidates = Report::query()
                ->with('location')
                ->whereKeyNot($report->id)
                ->whereNull('duplicate_of')
                ->whereIn('status', Report::ACTIVE_STATUSES)
                ->orderByRaw('CASE WHEN location_id = ? AND category = ? THEN 0 WHEN location_id = ? THEN 1 ELSE 2 END', [
                    $report->location_id,
                    $report->category,
                    $report->location_id,
                ])
                ->latest('id')
                ->limit(30)
                ->get();
        }

        return view('reports.show', compact('report', 'mergeCandidates'));
    }

    /**
     * Form edit laporan milik pelapor selama status masih "baru".
     */
    public function edit(Report $report): View
    {
        Gate::authorize('update', $report);

        $locations = Location::orderBy('building')->orderBy('room')->get();

        return view('reports.edit', compact('report', 'locations'));
    }

    /**
     * Memperbarui laporan milik pelapor selama status masih "baru".
     */
    public function update(UpdateReportRequest $request, Report $report): RedirectResponse
    {
        Gate::authorize('update', $report);

        $validated = $request->validated();
        $reportData = Arr::only($validated, [
            'title',
            'description',
            'location_id',
            'category',
            'priority',
        ]);

        if ($request->hasFile('photo')) {
            if ($report->photo_path) {
                Storage::disk('public')->delete($report->photo_path);
            }
            $reportData['photo_path'] = $request->file('photo')->store('reports', 'public');
        } elseif ($request->boolean('remove_photo') && $report->photo_path) {
            Storage::disk('public')->delete($report->photo_path);
            $reportData['photo_path'] = null;
        }

        $report->update($reportData);

        return redirect()
            ->route('reports.show', $report)
            ->with('success', 'Laporan berhasil diperbarui.');
    }

    /**
     * Membatalkan (menghapus) laporan milik pelapor selama status masih "baru".
     */
    public function destroy(Report $report): RedirectResponse
    {
        Gate::authorize('delete', $report);

        if ($report->photo_path) {
            Storage::disk('public')->delete($report->photo_path);
        }

        $report->delete();

        return redirect()
            ->route('reports.index')
            ->with('success', 'Laporan berhasil dibatalkan.');
    }

    /**
     * Memperbarui status, prioritas, dan catatan tindak lanjut oleh petugas.
     */
    public function updateStatus(UpdateReportStatusRequest $request, Report $report): RedirectResponse
    {
        Gate::authorize('updateStatus', $report);

        $validated = $request->validated();
        $newStatus = $validated['status'];
        $newPriority = $validated['priority'];
        $note = trim((string) ($validated['note'] ?? ''));

        if ($note === '') {
            if ($report->status !== $newStatus) {
                $note = 'Status diubah menjadi '.(Report::STATUS_LABELS[$newStatus] ?? $newStatus).'.';
            } elseif ($report->priority !== $newPriority) {
                $note = 'Prioritas diubah menjadi '.(Report::PRIORITY_LABELS[$newPriority] ?? $newPriority).'.';
            } else {
                $note = 'Tindak lanjut diperbarui oleh petugas.';
            }
        }

        DB::transaction(function () use ($request, $report, $newStatus, $newPriority, $note) {
            $report->update([
                'status' => $newStatus,
                'priority' => $newPriority,
            ]);

            ReportUpdate::create([
                'report_id' => $report->id,
                'user_id' => $request->user()->id,
                'status' => $newStatus,
                'note' => $note,
            ]);
        });

        return redirect()
            ->route('reports.show', $report)
            ->with('success', 'Status dan riwayat tindak lanjut berhasil diperbarui.');
    }

    /**
     * Menandai laporan sebagai duplikat dari laporan lain oleh petugas.
     */
    public function markDuplicate(MarkDuplicateReportRequest $request, Report $report): RedirectResponse
    {
        Gate::authorize('markDuplicate', $report);

        $targetReport = Report::findOrFail((int) $request->validated('duplicate_of'));
        $this->duplicateDetector->markAsDuplicate($report, $targetReport, $request->user());

        return redirect()
            ->route('reports.show', $report)
            ->with('success', "Laporan #{$report->id} ditandai sebagai duplikat dan digabung ke laporan #{$targetReport->id}.");
    }
}
