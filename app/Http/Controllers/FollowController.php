<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use Illuminate\Http\Request;

class FollowController extends Controller
{
    public function toggle(Request $request, Shop $shop)
    {
        $shop->loadMissing('user');

        if (! $shop->isOperational()) {
            abort(404);
        }

        $user = $request->user();

        $exists = $shop->followers()->where('users.id', $user->id)->exists();
        if ($exists) {
            $shop->followers()->detach($user->id);
            return back()->with('success', 'Berhenti mengikuti toko.');
        }

        $shop->followers()->attach($user->id);
        return back()->with('success', 'Berhasil mengikuti toko.');
    }

    public function index(Request $request)
    {
        $shops = $request->user()->followedShops()
            ->where('shops.is_active', true)
            ->whereHas('user', fn ($q) => $q->where('users.is_active', true))
            ->latest()
            ->paginate(12);

        return view('account.following', compact('shops'));
    }
}