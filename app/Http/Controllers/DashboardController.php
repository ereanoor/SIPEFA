<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\Report;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan ringkasan dashboard sesuai peran pengguna.
     */
    public function __invoke(Request $request): View
    {
        $user = $request->user();

        $baseQuery = Report::query()
            ->when(! $user->isPetugas(), fn ($query) => $query->where('user_id', $user->id));

        $rawCounts = (clone $baseQuery)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $statusCounts = [];
        foreach (Report::STATUSES as $status) {
            $statusCounts[$status] = (int) ($rawCounts[$status] ?? 0);
        }

        $totalReports = array_sum($statusCounts);
        $activeReportsCount = $statusCounts[Report::STATUS_BARU]
            + $statusCounts[Report::STATUS_DIVERIFIKASI]
            + $statusCounts[Report::STATUS_DIPROSES];
        $completionRate = $totalReports > 0
            ? (int) round(($statusCounts[Report::STATUS_SELESAI] / $totalReports) * 100)
            : 0;

        $highPriorityActive = (clone $baseQuery)
            ->whereIn('status', Report::ACTIVE_STATUSES)
            ->where('priority', Report::PRIORITY_TINGGI)
            ->count();

        $mergedDuplicatesCount = (clone $baseQuery)
            ->whereNotNull('duplicate_of')
            ->count();

        // Tren 7 hari terakhir (dihitung di PHP agar kompatibel penuh antara MySQL & SQLite)
        $startDay = Carbon::now()->subDays(6)->startOfDay();
        $recentWindow = (clone $baseQuery)
            ->where('created_at', '>=', $startDay)
            ->get(['id', 'created_at']);

        $countsByDate = [];
        foreach ($recentWindow as $item) {
            $dateKey = $item->created_at?->format('Y-m-d');
            if ($dateKey !== null) {
                $countsByDate[$dateKey] = ($countsByDate[$dateKey] ?? 0) + 1;
            }
        }

        $dayNames = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        $dailyTrend = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = Carbon::now()->subDays($i);
            $key = $day->format('Y-m-d');
            $dailyTrend[] = [
                'label' => $dayNames[$day->dayOfWeek],
                'full_date' => $day->format('d M'),
                'count' => $countsByDate[$key] ?? 0,
            ];
        }

        $maxDailyCount = max(1, ...array_column($dailyTrend, 'count'));
        foreach ($dailyTrend as &$entry) {
            $entry['percent'] = $entry['count'] > 0
                ? max(24, (int) round(($entry['count'] / $maxDailyCount) * 100))
                : 35;
        }
        unset($entry);

        // Distribusi kategori laporan
        $rawCategories = (clone $baseQuery)
            ->selectRaw('category, COUNT(*) as total')
            ->groupBy('category')
            ->orderByDesc('total')
            ->limit(5)
            ->pluck('total', 'category');

        $categoryBreakdown = [];
        foreach ($rawCategories as $category => $total) {
            $categoryBreakdown[] = [
                'key' => $category,
                'label' => Report::CATEGORY_LABELS[$category] ?? ucfirst((string) $category),
                'total' => (int) $total,
            ];
        }

        $recentReports = (clone $baseQuery)
            ->with(['user', 'location'])
            ->when(
                $user->isPetugas(),
                fn ($query) => $query->orderByRaw("CASE WHEN status = 'baru' THEN 0 WHEN status = 'diverifikasi' THEN 1 WHEN status = 'diproses' THEN 2 ELSE 3 END")
            )
            ->latest('id')
            ->limit(5)
            ->get();

        $totalLocations = Location::count();

        return view('dashboard', compact(
            'statusCounts',
            'totalReports',
            'activeReportsCount',
            'completionRate',
            'highPriorityActive',
            'mergedDuplicatesCount',
            'dailyTrend',
            'categoryBreakdown',
            'recentReports',
            'totalLocations'
        ));
    }
}
