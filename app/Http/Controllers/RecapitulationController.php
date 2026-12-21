<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\Report;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class RecapitulationController extends Controller
{
    /**
     * Menampilkan halaman rekapitulasi riwayat kerusakan untuk pengelola/petugas.
     */
    public function index(Request $request): View
    {
        $filters = $this->extractFilters($request);
        $reports = $this->buildFilteredQuery($filters)
            ->with(['user', 'location'])
            ->latest('id')
            ->get();

        $totalReports = $reports->count();
        $completedCount = $reports->where('status', Report::STATUS_SELESAI)->count();
        $activeCount = $reports->whereIn('status', Report::ACTIVE_STATUSES)->count();
        $rejectedCount = $reports->where('status', Report::STATUS_DITOLAK)->count();
        $mergedCount = $reports->whereNotNull('duplicate_of')->count();
        $completionRate = $totalReports > 0 ? (int) round(($completedCount / $totalReports) * 100) : 0;

        $byLocation = $reports
            ->groupBy('location_id')
            ->map(function ($group) {
                $first = $group->first();

                return [
                    'location' => $first->location?->full_name ?? 'Lokasi tidak diketahui',
                    'total' => $group->count(),
                    'aktif' => $group->whereIn('status', Report::ACTIVE_STATUSES)->count(),
                    'selesai' => $group->where('status', Report::STATUS_SELESAI)->count(),
                    'ditolak' => $group->where('status', Report::STATUS_DITOLAK)->count(),
                ];
            })
            ->sortByDesc('total')
            ->values();

        $byCategory = $reports
            ->groupBy('category')
            ->map(function ($group, $category) {
                return [
                    'category' => $category,
                    'label' => Report::CATEGORY_LABELS[$category] ?? ucfirst((string) $category),
                    'total' => $group->count(),
                    'aktif' => $group->whereIn('status', Report::ACTIVE_STATUSES)->count(),
                    'selesai' => $group->where('status', Report::STATUS_SELESAI)->count(),
                ];
            })
            ->sortByDesc('total')
            ->values();

        $locations = Location::orderBy('building')->orderBy('room')->get();

        return view('recapitulation.index', compact(
            'reports',
            'locations',
            'filters',
            'totalReports',
            'completedCount',
            'activeCount',
            'rejectedCount',
            'mergedCount',
            'completionRate',
            'byLocation',
            'byCategory'
        ));
    }

    /**
     * Mengekspor rekapitulasi riwayat kerusakan ke format CSV untuk pengelola.
     */
    public function export(Request $request): StreamedResponse
    {
        $filters = $this->extractFilters($request);
        $reports = $this->buildFilteredQuery($filters)
            ->with(['user', 'location'])
            ->latest('id')
            ->get();

        $filename = 'sipefa-rekap-kerusakan-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($reports): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            // UTF-8 BOM agar karakter terbaca rapi saat dibuka di Microsoft Excel
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'ID Tiket',
                'Tanggal Lapor',
                'Gedung',
                'Ruangan',
                'Judul Laporan',
                'Kategori',
                'Prioritas',
                'Status',
                'Pelapor',
                'Bukti Foto',
                'Digabung Ke Tiket',
            ]);

            foreach ($reports as $report) {
                fputcsv($handle, [
                    '#'.$report->id,
                    $report->created_at?->format('Y-m-d H:i') ?? '-',
                    $report->location?->building ?? '-',
                    $report->location?->room ?? '-',
                    $report->title,
                    Report::CATEGORY_LABELS[$report->category] ?? $report->category,
                    Report::PRIORITY_LABELS[$report->priority] ?? $report->priority,
                    Report::STATUS_LABELS[$report->status] ?? $report->status,
                    $report->user?->name ?? '-',
                    $report->photo_path ? 'Ada' : 'Tidak Ada',
                    $report->duplicate_of ? '#'.$report->duplicate_of : '-',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * @return array<string, ?string>
     */
    private function extractFilters(Request $request): array
    {
        return [
            'start_date' => $this->normalizeDate($request->query('start_date')),
            'end_date' => $this->normalizeDate($request->query('end_date')),
            'location_id' => $request->query('location_id'),
            'category' => $request->query('category'),
            'status' => $request->query('status'),
        ];
    }

    private function normalizeDate(mixed $value): ?string
    {
        if (! is_string($value) || trim($value) === '') {
            return null;
        }

        try {
            return Carbon::createFromFormat('Y-m-d', trim($value))->format('Y-m-d');
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * @param  array<string, ?string>  $filters
     */
    private function buildFilteredQuery(array $filters): Builder
    {
        return Report::query()
            ->when(
                $filters['start_date'] !== null,
                fn ($query) => $query->where('created_at', '>=', Carbon::parse($filters['start_date'])->startOfDay())
            )
            ->when(
                $filters['end_date'] !== null,
                fn ($query) => $query->where('created_at', '<=', Carbon::parse($filters['end_date'])->endOfDay())
            )
            ->when(
                filled($filters['location_id']) && ctype_digit((string) $filters['location_id']),
                fn ($query) => $query->where('location_id', (int) $filters['location_id'])
            )
            ->when(
                in_array($filters['category'], Report::CATEGORIES, true),
                fn ($query) => $query->where('category', $filters['category'])
            )
            ->when(
                in_array($filters['status'], Report::STATUSES, true),
                fn ($query) => $query->where('status', $filters['status'])
            );
    }
}
