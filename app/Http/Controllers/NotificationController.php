<?php

namespace App\Http\Controllers;

use App\Notifications\ContactPetugasNotification;
use App\Notifications\NewReportSubmittedNotification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    /**
     * Menampilkan pusat notifikasi petugas (laporan baru, chat masuk, dan permintaan telepon).
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $filterKind = (string) $request->query('kind', '');
        $onlyUnread = $request->boolean('unread');

        $query = $user->notifications()->latest();

        if ($onlyUnread) {
            $query->whereNull('read_at');
        }

        if ($filterKind === 'laporan_baru') {
            $query->where('type', NewReportSubmittedNotification::class);
        } elseif ($filterKind === 'chat') {
            $query->where('type', ContactPetugasNotification::class)
                ->where('data', 'like', '%"channel":"chat"%');
        } elseif ($filterKind === 'telepon') {
            $query->where('type', ContactPetugasNotification::class)
                ->where('data', 'like', '%"channel":"telepon"%');
        }

        $notifications = $query->paginate(12)->withQueryString();
        $unreadCount = $user->unreadNotifications()->count();

        return view('notifications.index', compact('notifications', 'unreadCount', 'filterKind', 'onlyUnread'));
    }

    /**
     * Mengembalikan jumlah notifikasi yang belum dibaca serta 5 notifikasi terbaru (untuk dropdown lonceng).
     */
    public function unreadCount(Request $request): JsonResponse
    {
        $user = $request->user();

        $latest = $user->notifications()
            ->latest()
            ->limit(5)
            ->get()
            ->map(function ($notification): array {
                return [
                    'id' => $notification->id,
                    'kind' => $notification->data['kind'] ?? 'info',
                    'title' => $notification->data['title'] ?? 'Notifikasi',
                    'message' => $notification->data['message'] ?? '',
                    'read' => $notification->read_at !== null,
                    'created_at' => $notification->created_at?->diffForHumans() ?? '',
                    'action_url' => $notification->data['action_url'] ?? route('notifications.index'),
                ];
            });

        return response()->json([
            'unread_count' => $user->unreadNotifications()->count(),
            'items' => $latest,
        ]);
    }

    /**
     * Menandai satu notifikasi sebagai sudah dibaca.
     */
    public function markAsRead(Request $request, string $id): RedirectResponse
    {
        $notification = $request->user()->notifications()->where('id', $id)->firstOrFail();
        $notification->markAsRead();

        if ($request->boolean('redirect_to_target') && filled($notification->data['action_url'] ?? null)) {
            return redirect()->to((string) $notification->data['action_url']);
        }

        return redirect()
            ->route('notifications.index')
            ->with('success', 'Notifikasi ditandai sudah dibaca.');
    }

    /**
     * Menandai seluruh notifikasi petugas sebagai sudah dibaca.
     */
    public function markAllAsRead(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications->markAsRead();

        return redirect()
            ->route('notifications.index')
            ->with('success', 'Semua notifikasi telah ditandai sudah dibaca.');
    }
}
