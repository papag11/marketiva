<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Support\AppHealth;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users' => User::count(),
            'products' => Product::count(),
            'orders' => Order::count(),
        ];

        $health = [
            [
                'label' => 'Midtrans',
                'ok' => AppHealth::midtransReady(),
                'message' => AppHealth::midtransReady()
                    ? 'Server key dan client key sudah terisi.'
                    : 'MIDTRANS_SERVER_KEY / MIDTRANS_CLIENT_KEY belum lengkap.',
            ],
            [
                'label' => 'RajaOngkir',
                'ok' => AppHealth::rajaOngkirReady(),
                'message' => AppHealth::rajaOngkirReady()
                    ? 'API ongkir aktif.'
                    : 'RAJAONGKIR_KEY belum diisi. Sistem akan fallback ke ongkir demo/manual.',
            ],
            [
                'label' => 'Agora Audience',
                'ok' => AppHealth::agoraAudienceReady(),
                'message' => AppHealth::agoraAudienceReady()
                    ? 'Viewer live bisa mencoba join.'
                    : 'AGORA_APP_ID belum diisi.',
            ],
            [
                'label' => 'Agora Host',
                'ok' => AppHealth::agoraHostReady(),
                'message' => AppHealth::agoraHostReady()
                    ? 'Host live siap publish kamera.'
                    : 'AGORA_APP_CERTIFICATE belum diisi. Seller belum bisa publish live secara aman.',
            ],
            [
                'label' => 'Scheduler Cancel Expired',
                'ok' => AppHealth::schedulerIsFresh('orders:cancel-expired', 10),
                'message' => AppHealth::schedulerIsFresh('orders:cancel-expired', 10)
                    ? 'Task auto cancel expired order berjalan.'
                    : 'Belum ada heartbeat scheduler terbaru untuk orders:cancel-expired.',
            ],
            [
                'label' => 'Scheduler Poll Tracking',
                'ok' => AppHealth::schedulerIsFresh('orders:poll-tracking', 40),
                'message' => AppHealth::schedulerIsFresh('orders:poll-tracking', 40)
                    ? 'Task poll tracking berjalan.'
                    : 'Belum ada heartbeat scheduler terbaru untuk orders:poll-tracking.',
            ],
        ];

        return view('admin.dashboard', compact('stats', 'health'));
    }
}