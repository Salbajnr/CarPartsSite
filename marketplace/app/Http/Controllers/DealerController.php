<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Dealer;
use App\Models\Listing;

class DealerController extends Controller
{
    public function index()
    {
        $dealers = Dealer::with(['user'])
            ->orderByDesc('id')
            ->paginate(12);

        return view('dealer.index', compact('dealers'));
    }

    public function show(Dealer $dealer)
    {
        $dealer->load('user');

        $listingsQuery = Listing::active()
            ->where('user_id', $dealer->user_id)
            ->with(['images', 'category', 'user']);

        if ($cat = request('category')) {
            $listingsQuery->whereHas('category', fn ($q) => $q->where('slug', $cat));
        }

        $listings   = $listingsQuery->orderByDesc('is_featured')->orderByDesc('published_at')->paginate(24)->withQueryString();
        $categories = Category::whereNull('parent_id')
            ->whereHas('listings', fn ($q) => $q->where('user_id', $dealer->user_id)->active())
            ->get();

        return view('dealer.show', compact('dealer', 'listings', 'categories'));
    }
}
