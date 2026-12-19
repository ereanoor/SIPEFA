<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLocationRequest;
use App\Http\Requests\UpdateLocationRequest;
use App\Models\Location;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class LocationController extends Controller
{
    /**
     * Menampilkan daftar lokasi gedung dan ruangan (khusus petugas).
     */
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Location::class);

        $search = trim((string) $request->query('search', ''));

        $locations = Location::query()
            ->withCount('reports')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('building', 'like', "%{$search}%")
                        ->orWhere('room', 'like', "%{$search}%");
                });
            })
            ->orderBy('building')
            ->orderBy('room')
            ->paginate(10)
            ->withQueryString();

        return view('locations.index', compact('locations', 'search'));
    }

    /**
     * Form tambah lokasi baru.
     */
    public function create(): View
    {
        Gate::authorize('create', Location::class);

        return view('locations.create');
    }

    /**
     * Menyimpan lokasi baru.
     */
    public function store(StoreLocationRequest $request): RedirectResponse
    {
        Gate::authorize('create', Location::class);

        Location::create($request->validated());

        return redirect()
            ->route('locations.index')
            ->with('success', 'Data lokasi berhasil ditambahkan.');
    }

    /**
     * Form edit lokasi.
     */
    public function edit(Location $location): View
    {
        Gate::authorize('update', $location);

        return view('locations.edit', compact('location'));
    }

    /**
     * Memperbarui data lokasi.
     */
    public function update(UpdateLocationRequest $request, Location $location): RedirectResponse
    {
        Gate::authorize('update', $location);

        $location->update($request->validated());

        return redirect()
            ->route('locations.index')
            ->with('success', 'Data lokasi berhasil diperbarui.');
    }

    /**
     * Menghapus lokasi jika belum memiliki laporan terkait.
     */
    public function destroy(Location $location): RedirectResponse
    {
        Gate::authorize('delete', $location);

        if ($location->reports()->exists()) {
            return redirect()
                ->route('locations.index')
                ->with('error', 'Lokasi tidak dapat dihapus karena masih memiliki laporan terkait.');
        }

        $location->delete();

        return redirect()
            ->route('locations.index')
            ->with('success', 'Data lokasi berhasil dihapus.');
    }
}
