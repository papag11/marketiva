<?php

namespace App\Http\Controllers;

use App\Support\AppHealth;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        if (! AppHealth::notificationsAvailable()) {
            return view('notifications.index', ['notifications' => collect()])
                ->with('warning', 'Tabel notifications belum tersedia. Jalankan migration terlebih dahulu.');
        }

        $notifications = $request->user()->notifications()->latest()->paginate(15);
        return view('notifications.index', compact('notifications'));
    }

    public function read(Request $request, string $id)
    {
        abort_unless(AppHealth::notificationsAvailable(), 404);

        $n = $request->user()->notifications()->where('id', $id)->firstOrFail();
        $n->markAsRead();

        $url = data_get($n->data, 'url');
        return $url ? redirect($url) : back();
    }

    public function readAll(Request $request)
    {
        if (! AppHealth::notificationsAvailable()) {
            return back()->with('warning', 'Tabel notifications belum tersedia.');
        }

        $request->user()->unreadNotifications->markAsRead();
        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
