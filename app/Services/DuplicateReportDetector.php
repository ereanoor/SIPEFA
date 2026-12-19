<?php

namespace App\Services;

use App\Models\Report;
use App\Models\ReportUpdate;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class DuplicateReportDetector
{
    /**
     * Mencari laporan aktif (baru/diproses) dengan lokasi dan kategori yang sama
     * dalam rentang hari terakhir secara deterministik.
     *
     * @return Collection<int, Report>
     */
    public function findSimilarActiveReports(
        int $locationId,
        string $category,
        ?int $excludeReportId = null,
        ?int $windowDays = null
    ): Collection {
        if (! in_array($category, Report::CATEGORIES, true)) {
            return new Collection;
        }

        $days = $windowDays ?? (int) config('sipefa.duplicate_window_days', 7);
        $cutoff = Carbon::now()->subDays(max(1, $days));

        return Report::query()
            ->with('location')
            ->where('location_id', $locationId)
            ->where('category', $category)
            ->whereIn('status', Report::ACTIVE_STATUSES)
            ->where('created_at', '>=', $cutoff)
            ->when(
                $excludeReportId !== null,
                fn ($query) => $query->whereKeyNot($excludeReportId)
            )
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();
    }

    /**
     * Mengubah koleksi laporan menjadi array ringkas untuk UI dan respons JSON.
     *
     * @param  Collection<int, Report>  $reports
     * @return array<int, array<string, mixed>>
     */
    public function formatMatches(Collection $reports): array
    {
        return $reports->map(function (Report $report): array {
            return [
                'id' => $report->id,
                'title' => $report->title,
                'status' => $report->status,
                'status_label' => Report::STATUS_LABELS[$report->status] ?? ucfirst($report->status),
                'created_at' => $report->created_at?->format('d M Y, H:i') ?? '-',
                'location' => $report->location?->full_name,
                'url' => route('reports.show', $report),
            ];
        })->values()->all();
    }

    /**
     * Menandai laporan sebagai duplikat dari laporan induk, mengubah status menjadi
     * "ditolak", dan mencatat riwayat penggabungan secara atomik.
     */
    public function markAsDuplicate(Report $duplicateReport, Report $primaryReport, User $actor): Report
    {
        return DB::transaction(function () use ($duplicateReport, $primaryReport, $actor): Report {
            $duplicateReport->update([
                'duplicate_of' => $primaryReport->id,
                'status' => Report::STATUS_DITOLAK,
            ]);

            ReportUpdate::create([
                'report_id' => $duplicateReport->id,
                'user_id' => $actor->id,
                'status' => Report::STATUS_DITOLAK,
                'note' => "Digabung ke laporan #{$primaryReport->id}",
            ]);

            return $duplicateReport->refresh();
        });
    }
}
