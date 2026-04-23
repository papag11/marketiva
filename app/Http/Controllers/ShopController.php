<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Shop;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function show(Request $request, string $slug)
    {
        $shop = Shop::with('user')
            ->publicVisible()
            ->where('slug', $slug)
            ->firstOrFail();

        $products = Product::query()
            ->publicVisible()
            ->where('shop_id', $shop->id)
            ->with(['images','category','shop.user'])
            ->orderByDesc('sold_count')
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $isFollowing = false;
        if ($request->user()) {
            $isFollowing = $shop->followers()->where('users.id', $request->user()->id)->exists();
        }

        $followersCount = $shop->followers()->count();

        return view('shops.show', compact('shop','products','isFollowing','followersCount'));
    }
}