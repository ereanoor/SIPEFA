<?php

namespace App\Http\Controllers;

use App\Models\Location;
use App\Models\Report;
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
        $highPriorityActive = (clone $baseQuery)
            ->whereIn('status', Report::ACTIVE_STATUSES)
            ->where('priority', Report::PRIORITY_TINGGI)
            ->count();

        $recentReports = (clone $baseQuery)
            ->with(['user', 'location'])
            ->when(
                $user->isPetugas(),
                fn ($query) => $query->orderByRaw("CASE WHEN status = 'baru' THEN 0 WHEN status = 'diproses' THEN 1 ELSE 2 END")
            )
            ->latest('id')
            ->limit(5)
            ->get();

        $totalLocations = $user->isPetugas() ? Location::count() : null;

        return view('dashboard', compact(
            'statusCounts',
            'totalReports',
            'highPriorityActive',
            'recentReports',
            'totalLocations'
        ));
    }
}
