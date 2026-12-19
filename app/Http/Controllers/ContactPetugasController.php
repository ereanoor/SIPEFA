<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactPetugasRequest;
use App\Models\Report;
use App\Models\User;
use App\Notifications\ContactPetugasNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;

class ContactPetugasController extends Controller
{
    /**
     * Menampilkan halaman Hubungi Petugas (pilihan Chat atau Permintaan Telepon).
     */
    public function create(Request $request): View
    {
        $user = $request->user();

        $myReports = Report::query()
            ->with('location')
            ->when(! $user->isPetugas(), fn ($query) => $query->where('user_id', $user->id))
            ->latest('id')
            ->limit(25)
            ->get();

        $selectedReportId = $request->query('report_id');

        return view('contact.create', compact('myReports', 'selectedReportId'));
    }

    /**
     * Mengirim pesan chat atau permintaan telepon ke notifikasi seluruh petugas.
     */
    public function store(ContactPetugasRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $sender = $request->user();
        $report = filled($validated['report_id'] ?? null)
            ? Report::find((int) $validated['report_id'])
            : null;

        $petugasUsers = User::where('role', User::ROLE_PETUGAS)->get();

        if ($petugasUsers->isEmpty()) {
            return back()
                ->withInput()
                ->with('error', 'Saat ini belum ada akun petugas yang aktif di sistem.');
        }

        Notification::send(
            $petugasUsers,
            new ContactPetugasNotification(
                sender: $sender,
                channel: $validated['channel'],
                subject: $validated['subject'],
                message: $validated['message'],
                phone: $validated['phone'] ?? null,
                report: $report,
            )
        );

        $channelLabel = $validated['channel'] === 'telepon'
            ? 'Permintaan panggilan telepon'
            : 'Pesan chat';

        return redirect()
            ->route('contact-petugas.create')
            ->with('success', "{$channelLabel} Anda berhasil dikirim ke notifikasi petugas.");
    }
}
